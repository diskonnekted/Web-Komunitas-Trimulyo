<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Community;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->isSuperAdmin()) {
            // Super Admin sees all users, or maybe just 'user' role?
            // Let's show all users but maybe filter/indicate role
            $members = User::with('community')->latest()->paginate(10);
        } else {
            // Community Admin sees only users in their community
            // And typically only 'user' role, or maybe other admins too?
            // Let's restrict to users in the same community.
            $members = User::where('community_id', $user->community_id)
                ->latest()
                ->paginate(10);
        }

        return view('admin.members.index', compact('members'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $communities = [];
        if (auth()->user()->isSuperAdmin()) {
            $communities = Community::all();
        }

        return view('admin.members.create', compact('communities'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'string', 'in:user,community_admin,super_admin'],
            'community_id' => $user->isSuperAdmin() ? 'nullable|exists:communities,id' : 'nullable',
        ]);

        $data = $request->all();
        $data['password'] = Hash::make($request->password);

        // Assign community_id
        if (!$user->isSuperAdmin()) {
            $data['community_id'] = $user->community_id;
            // Community Admin can only create 'user' or 'community_admin' (maybe just 'user'?)
            // Let's allow them to create 'user' by default, or maybe 'community_admin' if they want to add help?
            // For safety, let's restrict Community Admin to creating 'user' role only if we want strict hierarchy.
            // But requirement said "manage members". Usually means 'user'.
            if ($data['role'] === 'super_admin') {
                $data['role'] = 'user'; // Demote if they try to create super_admin
            }
        }

        User::create($data);

        return redirect()->route('admin.members.index')->with('success', 'Member created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $member)
    {
        $user = auth()->user();

        // Check permission
        if (!$user->isSuperAdmin()) {
            if ($user->community_id !== $member->community_id) {
                abort(403, 'Unauthorized action.');
            }
            // Prevent Community Admin from editing Super Admin
            if ($member->isSuperAdmin()) {
                abort(403, 'Cannot edit Super Admin.');
            }
        }

        $communities = [];
        if ($user->isSuperAdmin()) {
            $communities = Community::all();
        }

        return view('admin.members.edit', compact('member', 'communities'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $member)
    {
        $user = auth()->user();

        if (!$user->isSuperAdmin()) {
            if ($user->community_id !== $member->community_id) {
                abort(403, 'Unauthorized action.');
            }
            if ($member->isSuperAdmin()) {
                abort(403, 'Cannot edit Super Admin.');
            }
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,'.$member->id],
            'role' => ['required', 'string', 'in:user,community_admin,super_admin'],
            'community_id' => $user->isSuperAdmin() ? 'nullable|exists:communities,id' : 'nullable',
        ]);

        $data = $request->except(['password', 'password_confirmation']);

        if ($request->filled('password')) {
            $request->validate([
                'password' => ['confirmed', Rules\Password::defaults()],
            ]);
            $data['password'] = Hash::make($request->password);
        }

        if (!$user->isSuperAdmin()) {
            unset($data['community_id']); // Cannot change community
            if ($data['role'] === 'super_admin') {
                $data['role'] = $member->role; // Cannot promote to super_admin
            }
        }

        $member->update($data);

        return redirect()->route('admin.members.index')->with('success', 'Member updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $member)
    {
        $user = auth()->user();

        if (!$user->isSuperAdmin()) {
            if ($user->community_id !== $member->community_id) {
                abort(403, 'Unauthorized action.');
            }
            if ($member->isSuperAdmin()) {
                abort(403, 'Cannot delete Super Admin.');
            }
        }

        // Prevent self-deletion
        if ($user->id === $member->id) {
            return redirect()->back()->with('error', 'You cannot delete yourself.');
        }

        $member->delete();

        return redirect()->route('admin.members.index')->with('success', 'Member deleted successfully.');
    }
}
