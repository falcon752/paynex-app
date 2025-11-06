<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserManagementController extends Controller
{
    /**
     * Display a listing of users for admin management
     */
    public function index()
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin-login');
        }

        $users = User::with('kycVerification')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for editing a user
     */
    public function edit($id)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin-login');
        }

        $user = User::with('kycVerification')->findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update user status (approve/disapprove)
     */
    public function update(Request $request, $id)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin-login');
        }

        $request->validate([
            'status' => 'required|in:active,suspended',
            'admin_notes' => 'nullable|string|max:1000'
        ]);

        $user = User::findOrFail($id);
        
        $user->update([
            'status' => $request->status,
            'admin_notes' => $request->admin_notes,
            'updated_by' => Auth::guard('admin')->id(),
            'updated_at' => now()
        ]);

        $statusText = $request->status === 'active' ? 'approved' : 'suspended';
        
        return redirect()->route('admin.users.index')
            ->with('success', "User {$user->first_name} {$user->last_name} has been {$statusText} successfully.");
    }

    /**
     * Show user details
     */
    public function show($id)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin-login');
        }

        $user = User::with('kycVerification')->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    /**
     * Bulk action on users
     */
    public function bulkAction(Request $request)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin-login');
        }

        $request->validate([
            'action' => 'required|in:approve,suspend',
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id'
        ]);

        $action = $request->action;
        $userIds = $request->user_ids;
        $status = $action === 'approve' ? 'active' : 'suspended';

        User::whereIn('id', $userIds)->update([
            'status' => $status,
            'updated_by' => Auth::guard('admin')->id(),
            'updated_at' => now()
        ]);

        $count = count($userIds);
        $actionText = $action === 'approve' ? 'approved' : 'suspended';
        
        return redirect()->route('admin.users.index')
            ->with('success', "{$count} users have been {$actionText} successfully.");
    }
}
