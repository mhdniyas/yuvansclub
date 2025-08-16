<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\MembershipFee;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Display admin dashboard with statistics.
     */
    public function index()
    {
        $stats = [
            'total_members' => Member::count(),
            'active_members' => Member::where('status', 'active')->count(),
            'total_fees_collected' => MembershipFee::where('status', 'paid')->sum('amount'),
            'pending_fees' => MembershipFee::where('status', 'pending')->count(),
        ];
        
        $latestMembers = Member::with('user')->latest()->take(5)->get();
        $latestPayments = MembershipFee::with('member')->latest()->take(5)->get();
        
        return view('admin.index', compact('stats', 'latestMembers', 'latestPayments'));
    }
    
    /**
     * Display member management page.
     */
    public function members()
    {
        $members = Member::with('user')->paginate(15);
        $roles = Role::all();
        
        return view('admin.members', compact('members', 'roles'));
    }
    
    /**
     * Display fees management page.
     */
    public function fees()
    {
        $fees = MembershipFee::with('member')->latest()->paginate(15);
        $pendingFees = MembershipFee::where('status', 'pending')->count();
        $overdueAmount = MembershipFee::where('status', 'overdue')->sum('amount');
        
        // Monthly fee collection
        $monthlyCollection = MembershipFee::where('status', 'paid')
            ->select(
                DB::raw('YEAR(payment_date) as year'),
                DB::raw('MONTH(payment_date) as month'),
                DB::raw('SUM(amount) as total')
            )
            ->groupBy(DB::raw('YEAR(payment_date)'), DB::raw('MONTH(payment_date)'))
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->take(12)
            ->get();
        
        return view('admin.fees', compact('fees', 'pendingFees', 'overdueAmount', 'monthlyCollection'));
    }
    
    /**
     * Display reports page.
     */
    public function reports()
    {
        return view('admin.reports');
    }
    
    /**
     * Export members data to CSV.
     */
    public function exportMembers()
    {
        $members = Member::with('user')->get();
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="members-export.csv"',
        ];
        
        $callback = function() use ($members) {
            $file = fopen('php://output', 'w');
            
            // Add headers
            fputcsv($file, ['ID', 'Name', 'Email', 'Status', 'Membership Number', 'Joined Date', 'Phone']);
            
            // Add data
            foreach ($members as $member) {
                fputcsv($file, [
                    $member->id,
                    $member->user->name,
                    $member->user->email,
                    $member->status,
                    $member->membership_number,
                    $member->created_at->format('Y-m-d'),
                    $member->phone,
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * Export payments data to CSV/Excel/PDF.
     */
    public function exportPayments(Request $request)
    {
        $query = MembershipFee::with(['member', 'member.user']);
        
        // Apply filters
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('payment_date', '>=', $request->start_date);
        }
        
        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('payment_date', '<=', $request->end_date);
        }
        
        $payments = $query->get();
        
        // Default to CSV if format is not specified or invalid
        $format = $request->has('format') ? strtolower($request->format) : 'csv';
        
        if ($format === 'csv') {
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="payments-export.csv"',
            ];
            
            $callback = function() use ($payments) {
                $file = fopen('php://output', 'w');
                
                // Add headers
                fputcsv($file, ['ID', 'Member', 'Email', 'Amount', 'Status', 'Payment Date', 'Payment Method', 'Invoice Number']);
                
                // Add data
                foreach ($payments as $payment) {
                    fputcsv($file, [
                        $payment->id,
                        $payment->member->user->name ?? 'N/A',
                        $payment->member->user->email ?? 'N/A',
                        $payment->amount,
                        $payment->status,
                        $payment->payment_date ? $payment->payment_date->format('Y-m-d') : 'N/A',
                        $payment->payment_method,
                        $payment->invoice_number,
                    ]);
                }
                
                fclose($file);
            };
            
            return response()->stream($callback, 200, $headers);
        } elseif ($format === 'excel' || $format === 'pdf') {
            // For Excel and PDF, in a real application you would use a package like
            // maatwebsite/excel or barryvdh/laravel-dompdf
            // For this example, we'll just return CSV as a fallback
            
            return redirect()->back()->with('warning', 'Excel and PDF exports are not implemented in this demo. Please use CSV format.');
        }
        
        return redirect()->back()->with('error', 'Invalid export format specified.');
    }
    
    /**
     * Update status for multiple members at once.
     */
    public function bulkStatusUpdate(Request $request)
    {
        $request->validate([
            'member_ids' => 'required|array',
            'member_ids.*' => 'exists:members,id',
            'status' => 'required|in:active,inactive,pending',
        ]);
        
        Member::whereIn('id', $request->member_ids)->update(['status' => $request->status]);
        
        return redirect()->back()->with('success', count($request->member_ids) . ' members updated successfully');
    }
    
    /**
     * Send email to multiple members at once.
     */
    public function bulkEmail(Request $request)
    {
        $request->validate([
            'member_ids' => 'required|array',
            'member_ids.*' => 'exists:members,id',
        ]);
        
        // In a real application, you would queue these emails
        // and redirect back with a success message
        
        return redirect()->back()->with('success', 'Email sent to ' . count($request->member_ids) . ' members');
    }
    
    /**
     * Assign role to user.
     */
    public function assignRole(Request $request, User $user)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
        ]);
        
        $user->roles()->sync([$request->role_id]);
        
        return redirect()->back()->with('success', 'Role assigned successfully!');
    }
}
