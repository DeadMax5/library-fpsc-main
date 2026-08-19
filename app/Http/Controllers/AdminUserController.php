<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('roles');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->orWhere('username', 'like', "%$search%");
            });
        }

        $users = $query->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::where('name', '!=', 'User')->get();
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        \Illuminate\Support\Facades\Log::info('AdminUserController@store input:', $request->all());

        $request->validate([
            'full_name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role_id' => 'required|exists:roles,id',
            'status' => 'required|in:active,pending,blocked',
            'education_level' => 'nullable|string',
            'phone_number' => 'nullable|string|max:20',
            'age_group' => 'nullable|string',
        ]);

        $user = User::create([
            'full_name' => $request->full_name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'status' => $request->status,
            'is_admin' => $request->is_admin ? true : false,
        ]);

        // Explicitly save these fields to ensure they are stored
        $user->education_level = $request->education_level;
        $user->phone_number = $request->phone_number;
        $user->age_group = $request->age_group;
        $user->save();

        $user->roles()->attach($request->role_id);

        AuditLog::create([
            'user_id' => Auth::id(),
            'user_name' => Auth::user()->full_name ?? Auth::user()->username,
            'action' => 'CREATE_USER',
            'metadata_json' => [
                'username' => $user->username,
                'id' => $user->id,
                'status' => $user->status,
                'new' => $user->toArray()
            ]
        ]);

        return redirect()->route('admin.users.index')->with('success', __('messages.user_created_success'));
    }

    public function edit(User $user)
    {
        $user->load('roles');
        $roles = Role::where('name', '!=', 'User')->get();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        \Illuminate\Support\Facades\Log::info('AdminUserController@update input:', $request->all());
        $oldData = $user->toArray(); // Capture old state

        $request->validate([
            'full_name' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:50', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:6|confirmed',
            'role_id' => 'required|exists:roles,id',
            'status' => 'required|in:active,pending,blocked',
            'education_level' => 'nullable|string',
            'phone_number' => 'nullable|string|max:20',
            'age_group' => 'nullable|string',
        ]);

        $user->full_name = $request->full_name;
        $user->username = $request->username;
        $user->email = $request->email;
        $user->status = $request->status;
        $user->is_admin = $request->has('is_admin');
        $user->education_level = $request->education_level;
        $user->phone_number = $request->phone_number;
        $user->age_group = $request->age_group;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // Explicitly update profile fields
        $user->education_level = $request->education_level;
        $user->phone_number = $request->phone_number;
        $user->age_group = $request->age_group;

        $user->save();

        // Calculate Changes
        $changes = $user->getChanges();
        $oldValues = [];
        $newValues = [];

        foreach ($changes as $key => $value) {
            $oldValues[$key] = $oldData[$key] ?? null;
            $newValues[$key] = $value;
        }

        AuditLog::create([
            'user_id' => Auth::id(),
            'user_name' => Auth::user()->full_name ?? Auth::user()->username,
            'action' => 'UPDATE_USER',
            'metadata_json' => [
                'username' => $user->username,
                'id' => $user->id,
                'old' => $oldValues,
                'new' => $newValues
            ]
        ]);

        // Sync roles (assuming single role select for simplicity, or use checkbox array)
        $user->roles()->sync([$request->role_id]);

        return redirect()->route('admin.users.index')->with('success', __('messages.user_updated_success'));
    }

    public function destroy(User $user)
    {
        if ($user->id == 1 || $user->id == auth()->id()) {
            return back()->with('error', 'Cannot delete yourself or the Super Admin.');
        }

        // Check constraints


        try {
            // Log before delete
            AuditLog::create([
                'user_id' => Auth::id(),
                'user_name' => Auth::user()->full_name ?? Auth::user()->username,
                'action' => 'DELETE_USER',
                'metadata_json' => [
                    'username' => $user->username,
                    'id' => $user->id,
                    'old' => $user->toArray()
                ]
            ]);

            $user->roles()->detach();
            $user->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            // Check for Integrity Constraint Violation
            if ($e->getCode() == "23000") {
                return back()->with('error', 'لا يمكن حذف المستخدم لوجود سجلات مرتبطة به (مثل سجلات النظام أو بيانات أخرى).');
            }
            return back()->with('error', 'حدث خطأ أثناء الحذف: ' . $e->getMessage());
        }

        return redirect()->route('admin.users.index')->with('success', __('messages.user_deleted_success'));
    }
}
