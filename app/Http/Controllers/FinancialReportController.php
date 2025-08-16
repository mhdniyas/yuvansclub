<?php

namespace App\Http\Controllers;

use App\Models\FinancialReport;
use App\Models\MembershipFee;
use App\Models\User;
use App\Mail\MonthlyReportMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Gate;

class FinancialReportController extends Controller
{
    public function index()
    {
        Gate::authorize('financial-access');
        
        $reports = FinancialReport::with('creator')
            ->latest()
            ->paginate(10);

        return view('financial-reports.index', compact('reports'));
    }

    public function create()
    {
        Gate::authorize('financial-access');
        return view('financial-reports.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('financial-access');
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|min:2020',
            'total_income' => 'required|numeric|min:0',
            'total_expenses' => 'required|numeric|min:0',
            'income_breakdown' => 'nullable|array',
            'expense_breakdown' => 'nullable|array',
            'notes' => 'nullable|string',
            'status' => 'required|in:draft,published'
        ]);

        $report = FinancialReport::create([
            ...$validated,
            'created_by' => auth()->id()
        ]);

        if ($report->status === 'published') {
            $this->sendReportEmails($report);
        }

        return redirect()->route('financial-reports.index')
            ->with('success', 'Financial report created successfully.');
    }

    public function show(FinancialReport $report)
    {
        Gate::authorize('financial-access');
        return view('financial-reports.show', compact('report'));
    }

    public function edit(FinancialReport $report)
    {
        Gate::authorize('financial-access');
        return view('financial-reports.edit', compact('report'));
    }

    public function update(Request $request, FinancialReport $report)
    {
        Gate::authorize('financial-access');
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|min:2020',
            'total_income' => 'required|numeric|min:0',
            'total_expenses' => 'required|numeric|min:0',
            'income_breakdown' => 'nullable|array',
            'expense_breakdown' => 'nullable|array',
            'notes' => 'nullable|string',
            'status' => 'required|in:draft,published'
        ]);

        $wasPublished = $report->status === 'published';
        $report->update($validated);

        if (!$wasPublished && $report->status === 'published') {
            $this->sendReportEmails($report);
        }

        return redirect()->route('financial-reports.index')
            ->with('success', 'Financial report updated successfully.');
    }

    public function destroy(FinancialReport $report)
    {
        Gate::authorize('financial-access');
        $report->delete();
        
        return redirect()->route('financial-reports.index')
            ->with('success', 'Financial report deleted successfully.');
    }

    public function generateMonthlyReport(Request $request)
    {
        Gate::authorize('financial-access');
        
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        // Calculate income from membership fees
        $membershipIncome = MembershipFee::where('month', $month)
            ->where('year', $year)
            ->where('status', 'paid')
            ->sum('amount');

        $incomeBreakdown = [
            'membership_fees' => $membershipIncome,
            'events' => 0, // Can be extended
            'donations' => 0 // Can be extended
        ];

        $totalIncome = array_sum($incomeBreakdown);

        return response()->json([
            'total_income' => $totalIncome,
            'income_breakdown' => $incomeBreakdown,
            'month' => $month,
            'year' => $year
        ]);
    }

    private function sendReportEmails(FinancialReport $report)
    {
        $users = User::whereHas('roles', function ($query) {
            $query->where('is_admin', true);
        })->get();

        foreach ($users as $user) {
            Mail::to($user->email)->queue(new MonthlyReportMail($report));
        }
    }
}