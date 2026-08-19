<?php

namespace App\Http\Controllers;

use App\Services\PreviewEngineService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use setasign\Fpdi\Fpdi;
use League\Flysystem\Local\LocalFilesystemAdapter;

class BookPreviewController extends Controller
{
    protected PreviewEngineService $previewEngine;

    public function __construct(PreviewEngineService $previewEngine)
    {
        $this->previewEngine = $previewEngine;
    }

    private function safeDeleteTempFile(?string $path): void
    {
        if (!$path) {
            return;
        }

        clearstatcache(true, $path);

        if (is_file($path)) {
            @unlink($path);
        }
    }

    public function showPage(Request $request, string $token, int $page)
    {
//        dd("test 1");
        // Validate session
        $session = $this->previewEngine->validatePageAccess($token, $page);

        if (!$session) {
            abort(403, 'Invalid or expired preview session.');
        }

        $book = $session->book;
        $path = $book->pdf_storage_path;

        if (!Storage::disk('s3')->exists($path)) {
            abort(404, 'Original Book File Not Found.');
        }

        $disk = Storage::disk('s3');

        $isLocal = $disk->getAdapter() instanceof LocalFilesystemAdapter;

        $localPath = null;

        try {

            if ($isLocal) {

                $localPath = $disk->path($path);

                if (!file_exists($localPath)) {
                    abort(404, 'Local PDF file not found.');
                }

            }
            else {

                $tempFile = sys_get_temp_dir()
                    . DIRECTORY_SEPARATOR
                    . 'preview_' . uniqid() . '_' . basename($path);

                $sourceStream = $disk->readStream($path);

                if (!$sourceStream) {
                    abort(500, 'Unable to read PDF stream.');
                }

                $destStream = fopen($tempFile, 'w+b');

                if (!$destStream) {

                    if (is_resource($sourceStream)) {
                        fclose($sourceStream);
                    }

                    abort(500, 'Unable to create temporary PDF file.');
                }

                stream_copy_to_stream($sourceStream, $destStream);

                fclose($sourceStream);
                fclose($destStream);

                if (!file_exists($tempFile) || filesize($tempFile) === 0) {
                    abort(500, 'Temporary PDF file is empty or missing.');
                }

                $localPath = $tempFile;
            }
            $pdf = new Fpdi();


            try {
                $pageCount = $pdf->setSourceFile($localPath);
//                dd("test 1", $localPath);
            } catch (\Throwable $e) {
                Log::error('FPDI setSourceFile failed', [
                    'book_id' => $book->id ?? null,
                    's3_path' => $path,
                    'local_path' => $localPath,
                    'file_exists' => file_exists($localPath),
                    'file_size' => file_exists($localPath) ? filesize($localPath) : null,
                    'first_bytes' => file_exists($localPath) ? bin2hex(file_get_contents($localPath, false, null, 0, 10)) : null,
                    'error' => $e->getMessage(),
                ]);

                abort(500, 'Error reading PDF: ' . $e->getMessage());
            }

            if ($page < 1 || $page > $pageCount) {
                abort(404, 'Page not found in document.');
            }


            $pdf->AddPage();

            $tplId = $pdf->importPage($page);

            $pdf->useTemplate($tplId, 10, 10, 190);
            // Watermark
            $pdf->SetFont('Arial', 'B', 50);
            $pdf->SetTextColor(220, 220, 220);

            $pdf->SetXY(20, 100);
            $pdf->Write(10, 'PREVIEW ONLY');

            $pdf->SetXY(20, 200);
            $pdf->Write(10, 'PREVIEW ONLY');

            // Session info
            $pdf->SetFont('Arial', '', 12);
            $pdf->SetTextColor(150, 150, 150);

            $pdf->SetXY(10, 280);

            $pdf->Write(
                10,
                'Session: '
                . substr($token, 0, 10)
                . '... | User: '
                . optional($session->user)->username
            );

            $outputContent = $pdf->Output('S');

            return Response::make($outputContent, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="page_' . $page . '.pdf"',
                'Cache-Control' => 'no-store, no-cache, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => '0',
            ]);

        } finally {

            if (!$isLocal) {
                $this->safeDeleteTempFile($localPath);
            }

        }
    }
}
