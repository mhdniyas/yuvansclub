<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMemberRequest;
use App\Http\Requests\UpdateMemberRequest;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $members = Member::with('user')->paginate(10);
        return view('members.index', compact('members'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('members.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMemberRequest $request)
    {
        $data = $request->validated();
        
        // Handle photo upload
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('member-photos', 'public');
        }
        
        // Associate with the current user
        $data['user_id'] = auth()->id();
        
        $member = Member::create($data);
        
        return redirect()->route('members.show', $member)
            ->with('success', 'Member profile created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Member $member)
    {
        // Load related fees
        $member->load(['membershipFees' => function($query) {
            $query->orderBy('year', 'desc')->orderBy('month', 'desc');
        }]);
        
        return view('members.show', compact('member'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Member $member)
    {
        // Check if user is authorized to edit this member
        if (auth()->id() !== $member->user_id && !auth()->user()->isAdmin()) {
            return redirect()->route('members.index')
                ->with('error', 'You are not authorized to edit this member.');
        }
        
        return view('members.edit', compact('member'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMemberRequest $request, Member $member)
    {
        // Check if user is authorized to update this member
        if (auth()->id() !== $member->user_id && !auth()->user()->isAdmin()) {
            return redirect()->route('members.index')
                ->with('error', 'You are not authorized to update this member.');
        }
        
        $data = $request->validated();
        
        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($member->photo) {
                Storage::disk('public')->delete($member->photo);
            }
            
            $data['photo'] = $request->file('photo')->store('member-photos', 'public');
        }
        
        $member->update($data);
        
        return redirect()->route('members.show', $member)
            ->with('success', 'Member profile updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Member $member)
    {
        // Only admin can delete members
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('members.index')
                ->with('error', 'You are not authorized to delete members.');
        }
        
        // Delete photo if exists
        if ($member->photo) {
            Storage::disk('public')->delete($member->photo);
        }
        
        $member->delete();
        
        return redirect()->route('members.index')
            ->with('success', 'Member deleted successfully!');
    }
}
