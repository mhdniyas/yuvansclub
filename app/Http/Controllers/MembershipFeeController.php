<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMembershipFeeRequest;
use App\Http\Requests\UpdateMembershipFeeRequest;
use App\Models\Member;
use App\Models\MembershipFee;
use Illuminate\Http\Request;

class MembershipFeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Only admins can see all fees, regular users see their own
        if (auth()->user()->isAdmin()) {
            $fees = MembershipFee::with('member')->latest()->paginate(15);
        } else {
            $fees = MembershipFee::whereHas('member', function($query) {
                $query->where('user_id', auth()->id());
            })->latest()->paginate(15);
        }
        
        return view('membership-fees.index', compact('fees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Get list of members for dropdown
        if (auth()->user()->isAdmin()) {
            $members = Member::all();
        } else {
            // Regular users can only pay for themselves
            $members = Member::where('user_id', auth()->id())->get();
        }
        
        return view('membership-fees.create', compact('members'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMembershipFeeRequest $request)
    {
        $data = $request->validated();
        
        // Add payment date
        $data['payment_date'] = now();
        
        // Set status to paid
        $data['status'] = 'paid';
        
        // Create the fee
        $fee = MembershipFee::create($data);
        
        return redirect()->route('membership-fees.show', $fee)
            ->with('success', 'Membership fee payment recorded successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(MembershipFee $membershipFee)
    {
        // Check if user is authorized to view this fee
        if (!$this->authorizeAccess($membershipFee)) {
            return redirect()->route('membership-fees.index')
                ->with('error', 'You are not authorized to view this payment.');
        }
        
        return view('membership-fees.show', ['fee' => $membershipFee]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MembershipFee $membershipFee)
    {
        // Only admins can edit fees
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('membership-fees.index')
                ->with('error', 'Only administrators can edit payments.');
        }
        
        // Get list of members for dropdown
        $members = Member::all();
        
        return view('membership-fees.edit', [
            'fee' => $membershipFee,
            'members' => $members
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMembershipFeeRequest $request, MembershipFee $membershipFee)
    {
        // Only admins can update fees
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('membership-fees.index')
                ->with('error', 'Only administrators can update payments.');
        }
        
        $data = $request->validated();
        
        $membershipFee->update($data);
        
        return redirect()->route('membership-fees.show', $membershipFee)
            ->with('success', 'Membership fee payment updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MembershipFee $membershipFee)
    {
        // Only admins can delete fees
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('membership-fees.index')
                ->with('error', 'Only administrators can delete payments.');
        }
        
        $membershipFee->delete();
        
        return redirect()->route('membership-fees.index')
            ->with('success', 'Membership fee payment deleted successfully!');
    }
    
    /**
     * Determine if the user can access this fee.
     */
    private function authorizeAccess(MembershipFee $fee): bool
    {
        // Admins can access all fees
        if (auth()->user()->isAdmin()) {
            return true;
        }
        
        // Regular users can only access their own fees
        return $fee->member->user_id === auth()->id();
    }
}
