<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class MemberApprovalController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    /**
     * Display a listing of pending members.
     */
    public function index()
    {
        // Check if user is admin
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        
        $pendingMembers = Member::where('status', 'pending')
            ->with('user')
            ->orderBy('created_at')
            ->paginate(10);
            
        return view('admin.members.pending', compact('pendingMembers'));
    }
    
    /**
     * Show a specific member's details for approval.
     */
    public function show(Member $member)
    {
        // Check if user is admin
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('admin.members.show', compact('member'));
    }
    
    /**
     * Approve a member.
     */
    public function approve(Member $member)
    {
        // Check if user is admin
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        
        $member->update(['status' => 'active']);
        
        return redirect()->route('admin.members.pending')
            ->with('success', 'Member has been approved successfully.');
    }
    
    /**
     * Reject a member.
     */
    public function reject(Member $member)
    {
        // Check if user is admin
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        
        $member->update(['status' => 'inactive']);
        
        return redirect()->route('admin.members.pending')
            ->with('success', 'Member has been rejected.');
    }
}
