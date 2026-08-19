@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-4">إدارة طلبات الكتب</h3>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>المستخدم</th>
                        <th>الكتاب</th>
                        <th>النوع</th>
                        <th>تاريخ الطلب</th>
                        <th>الحالة</th>
                        <th>ملاحظات الطالب</th>
                        <th class="text-end">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $req)
                    <tr>
                        <td class="align-middle">
                            <div class="fw-bold">{{ $req->user->full_name }}</div>
                            <small class="text-muted">{{ $req->user->email }}</small>
                        </td>
                        <td class="align-middle text-truncate" style="max-width: 200px;">
                            {{ $req->book->title }}
                        </td>
                        <td class="align-middle">
                            <span class="badge bg-secondary">{{ $req->type }}</span>
                        </td>
                        <td class="align-middle">
                            {{ $req->created_at->diffForHumans() }}
                        </td>
                        <td class="align-middle">
                            @if($req->status == 'PENDING')
                                <span class="badge bg-warning text-dark">قيد الانتظار</span>
                            @elseif($req->status == 'APPROVED')
                                <span class="badge bg-success">تمت الموافقة</span>
                            @else
                                <span class="badge bg-danger">مرفوض</span>
                            @endif
                        </td>
                        <td class="align-middle text-truncate" style="max-width: 200px;">
                            {{ $req->user_note ?? '-' }}
                        </td>
                        <td class="text-end align-middle">
                            <a href="{{ route('admin.requests.show', $req->id) }}" class="btn btn-sm btn-info text-white">
                                <i class="fas fa-comments"></i> التفاصيل والمحادثة
                            </a>
                        </td>
                    </tr>

                    <!-- Approve Modal -->
                    <div class="modal fade" id="approveModal{{ $req->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <form action="{{ route('admin.requests.update', $req->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="APPROVED">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">الموافقة على الطلب</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>هل أنت متأكد من الموافقة على طلب <strong>{{ $req->user->full_name }}</strong>؟</p>
                                        <div class="mb-3">
                                            <label class="form-label">إضافة ملاحظة (اختياري)</label>
                                            <textarea name="admin_note" class="form-control" placeholder="أرفق رابط التحميل أو تعليمات الطباعة هنا..."></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                                        <button type="submit" class="btn btn-success">تأكيد الموافقة</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Reject Modal -->
                    <div class="modal fade" id="rejectModal{{ $req->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <form action="{{ route('admin.requests.update', $req->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="REJECTED">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">رفض الطلب</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>هل أنت متأكد من رفض الطلب؟</p>
                                        <div class="mb-3">
                                            <label class="form-label">سبب الرفض (مطلوب)</label>
                                            <textarea name="admin_note" class="form-control" required placeholder="وضح سبب الرفض للطالب..."></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                                        <button type="submit" class="btn btn-danger">تأكيد الرفض</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">لا توجد طلبات جديدة</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">
            {{ $requests->links() }}
        </div>
    </div>
</div>
@endsection
