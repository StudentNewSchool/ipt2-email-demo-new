<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $year = (int) $request->query('year', now()->year);
        $month = (int) $request->query('month', now()->month);
        $reportTransactions = collect();
        $totalAmount = 0;
        $start = Carbon::create($year, $month, 1)->startOfDay();
        $end = $start->copy()->endOfMonth()->endOfDay();

        if ($request->has('year') && $request->has('month')) {
            $reportTransactions = Transaction::with('account.customer')->whereBetween('transaction_date', [$start, $end])->orderBy('transaction_date')->get();
            $totalAmount = $reportTransactions->sum('amount');
        }

        $years = range(now()->year - 5, now()->year + 1);
        $months = [
            1 => 'January',2 => 'February',3 => 'March',4 => 'April',
            5 => 'May',6 => 'June',7 => 'July',8 => 'August',
            9 => 'September',10 => 'October',11 => 'November',12 => 'December'
        ];

        return view('reports.index', compact('year','month','years','months','reportTransactions','totalAmount'));
    }

    public function exportPdf(Request $request)
    {
        $request->validate([
            'year' => 'required|integer|min:2000',
            'month' => 'required|integer|min:1|max:12',
        ]);

        $year = (int) $request->query('year');
        $month = (int) $request->query('month');
        $start = Carbon::create($year, $month, 1)->startOfDay();
        $end = $start->copy()->endOfMonth()->endOfDay();

        $transactions = Transaction::with('account.customer')
            ->whereBetween('transaction_date', [$start, $end])
            ->orderBy('transaction_date')
            ->get();

        $totalAmount = $transactions->sum('amount');

        $pdf = Pdf::loadView('reports.pdf', compact('transactions','year','month','totalAmount','start','end'))
            ->setPaper('a4', 'portrait');

        $filename = "transactions_{$year}_{$month}.pdf";

        return $pdf->download($filename);
    }
}