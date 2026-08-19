<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit', [
            'user' => auth()->user()
        ]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'profile_photo' => ['nullable', 'image', 'max:2048'], // 2MB Max
            'bio' => ['nullable', 'string', 'max:1000'],
        ]);

        $data = $request->except(['profile_photo', 'password', 'password_confirmation']);

        // Handle Profile Photo Upload
        if ($request->hasFile('profile_photo')) {
            // Delete old photo if exists
            if ($user->profile_photo_path) {
                \Illuminate\Support\Facades\Storage::disk('s3')->delete($user->profile_photo_path);
            }
            $path = $request->file('profile_photo')->store('profile-photos', 's3');
            $data['profile_photo_path'] = $path;
        }

        $user->update($data);

        return back()->with('success', __('messages.profile_updated_success'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', __('messages.password_updated_success'));
    }

    // Experience CRUD
    public function storeExperience(Request $request) {
        $data = $request->validate([
            'institution' => 'required|string|max:255',
            'position' => 'nullable|string|max:255',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);
        
        if ($request->hasFile('attachment')) {
            $data['attachment_path'] = $request->file('attachment')->store('profile-attachments', 's3');
        }

        auth()->user()->experiences()->create($data);
        return back()->with('success', __('messages.added_successfully'));
    }

    public function updateExperience(Request $request, \App\Models\UserExperience $experience) {
        if ($experience->user_id !== auth()->id()) abort(403);
        $data = $request->validate([
            'institution' => 'required|string|max:255',
            'position' => 'nullable|string|max:255',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);
        
        if ($request->hasFile('attachment')) {
            if ($experience->attachment_path) {
                \Illuminate\Support\Facades\Storage::disk('s3')->delete($experience->attachment_path);
            }
            $data['attachment_path'] = $request->file('attachment')->store('profile-attachments', 's3');
        }

        $experience->update($data);
        return back()->with('success', __('messages.updated_successfully'));
    }

    public function destroyExperience(\App\Models\UserExperience $experience) {
        if ($experience->user_id !== auth()->id()) abort(403);
        if ($experience->attachment_path) {
            \Illuminate\Support\Facades\Storage::disk('s3')->delete($experience->attachment_path);
        }
        $experience->delete();
        return back()->with('success', __('messages.deleted_successfully'));
    }

    // Education CRUD
    public function storeEducation(Request $request) {
        $data = $request->validate([
            'university' => 'required|string|max:255',
            'degree_level' => 'required|string|max:255',
            'college' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('attachment')) {
            $data['attachment_path'] = $request->file('attachment')->store('profile-attachments', 's3');
        }

        auth()->user()->educations()->create($data);
        return back()->with('success', __('messages.added_successfully'));
    }

    public function updateEducation(Request $request, \App\Models\UserEducation $education) {
        if ($education->user_id !== auth()->id()) abort(403);
        $data = $request->validate([
            'university' => 'required|string|max:255',
            'degree_level' => 'required|string|max:255',
            'college' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('attachment')) {
            if ($education->attachment_path) {
                \Illuminate\Support\Facades\Storage::disk('s3')->delete($education->attachment_path);
            }
            $data['attachment_path'] = $request->file('attachment')->store('profile-attachments', 's3');
        }

        $education->update($data);
        return back()->with('success', __('messages.updated_successfully'));
    }

    public function destroyEducation(\App\Models\UserEducation $education) {
        if ($education->user_id !== auth()->id()) abort(403);
        if ($education->attachment_path) {
            \Illuminate\Support\Facades\Storage::disk('s3')->delete($education->attachment_path);
        }
        $education->delete();
        return back()->with('success', __('messages.deleted_successfully'));
    }

    // Skill CRUD
    public function storeSkill(Request $request) {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);
        
        if ($request->hasFile('attachment')) {
            $data['attachment_path'] = $request->file('attachment')->store('profile-attachments', 's3');
        }

        auth()->user()->skills()->create($data);
        return back()->with('success', __('messages.added_successfully'));
    }

    public function updateSkill(Request $request, \App\Models\UserSkill $skill) {
        if ($skill->user_id !== auth()->id()) abort(403);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);
        
        if ($request->hasFile('attachment')) {
            if ($skill->attachment_path) {
                \Illuminate\Support\Facades\Storage::disk('s3')->delete($skill->attachment_path);
            }
            $data['attachment_path'] = $request->file('attachment')->store('profile-attachments', 's3');
        }

        $skill->update($data);
        return back()->with('success', __('messages.updated_successfully'));
    }

    public function destroySkill(\App\Models\UserSkill $skill) {
        if ($skill->user_id !== auth()->id()) abort(403);
        if ($skill->attachment_path) {
            \Illuminate\Support\Facades\Storage::disk('s3')->delete($skill->attachment_path);
        }
        $skill->delete();
        return back()->with('success', __('messages.deleted_successfully'));
    }

    // Certificate (Courses) CRUD
    public function storeCertificate(Request $request) {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'country' => 'nullable|string|max:255',
            'center_name' => 'nullable|string|max:255',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);
        
        if ($request->hasFile('attachment')) {
            $data['attachment_path'] = $request->file('attachment')->store('profile-attachments', 's3');
        }

        auth()->user()->certificates()->create($data);
        return back()->with('success', __('messages.added_successfully'));
    }

    public function updateCertificate(Request $request, \App\Models\UserCertificate $certificate) {
        if ($certificate->user_id !== auth()->id()) abort(403);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'country' => 'nullable|string|max:255',
            'center_name' => 'nullable|string|max:255',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);
        
        if ($request->hasFile('attachment')) {
            if ($certificate->attachment_path) {
                \Illuminate\Support\Facades\Storage::disk('s3')->delete($certificate->attachment_path);
            }
            $data['attachment_path'] = $request->file('attachment')->store('profile-attachments', 's3');
        }

        $certificate->update($data);
        return back()->with('success', __('messages.updated_successfully'));
    }

    public function destroyCertificate(\App\Models\UserCertificate $certificate) {
        if ($certificate->user_id !== auth()->id()) abort(403);
        if ($certificate->attachment_path) {
            \Illuminate\Support\Facades\Storage::disk('s3')->delete($certificate->attachment_path);
        }
        $certificate->delete();
        return back()->with('success', __('messages.deleted_successfully'));
    }
}
