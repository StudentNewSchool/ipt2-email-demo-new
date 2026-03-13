<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\TransactionCreated;
use App\Mail\StatementOfAccountMail;
use Barryvdh\DomPDF\Facade\Pdf;

class ManagementController extends Controller
{
    public function soaGeneration()
    {
        $accounts = $this->getAccountsForSOA();

        return view('soa.index',[
            'accounts' => $accounts
        ]);
    }

    /**
     * Generate SOA for a specific account and send email with PDF attachment.
     */
    public function generateSOA(Request $request, Account $account)
    {
        $customer = $account->customer;

        if (!$customer || empty($customer->email) || !filter_var($customer->email, FILTER_VALIDATE_EMAIL)) {
            Log::warning("Invalid or missing customer email for Account ID: {$account->id}");
            return redirect()->route('soa.index')->with('error', 'Invalid or missing customer email.');
        }

        try {
            // Generate PDF for SOA
            $pdf = Pdf::loadView('emails.soa', [
                'account' => $account->load('transactions', 'customer')
            ])->setPaper('a4', 'portrait');

            // Send email with PDF attachment
            Mail::to($customer->email)->send(new StatementOfAccountMail($account, $pdf));

            Log::info("SOA email sent successfully for Account ID: {$account->id}");

            return redirect()->route('soa.index')->with('status', 'SOA generated and email sent successfully!');
        } catch (\Throwable $e) {
            Log::error('Failed to send SOA email', [
                'account_id' => $account->id,
                'error' => $e->getMessage(),
            ]);
            return redirect()->route('soa.index')->with('error', 'Failed to send SOA email: ' . $e->getMessage());
        }
    }

    /**
     * Generate SOAs for all accounts and send emails with PDF attachments.
     */
    public function generateAllSOAs()
    {
        $accounts = $this->getAccountsForSOA();
        $sentCount = 0;
        $failedCount = 0;

        foreach ($accounts as $account) {
            Log::info("Preparing SOA for Account ID: {$account->id}, Account Number: {$account->account_number}");

            $customer = $account->customer;
            
            if (!$customer || empty($customer->email) || !filter_var($customer->email, FILTER_VALIDATE_EMAIL)) {
                Log::warning("Invalid or missing customer email for Account ID: {$account->id}");
                $failedCount++;
                continue;
            }

            try {
                // Generate PDF for SOA
                $pdf = Pdf::loadView('emails.soa', [
                    'account' => $account->load('transactions', 'customer')
                ])->setPaper('a4', 'portrait');

                // Send email with PDF attachment
                Mail::to($customer->email)->send(new StatementOfAccountMail($account, $pdf));
                
                Log::info("SOA email sent for Account ID: {$account->id}");
                $sentCount++;
            } catch (\Throwable $e) {
                Log::error('Failed to send SOA email', [
                    'account_id' => $account->id,
                    'error' => $e->getMessage(),
                ]);
                $failedCount++;
            }
        }

        return redirect()->route('soa.index')->with('status', "SOA emails sent: {$sentCount} successful, {$failedCount} failed.");
    }

    private function getAccountsForSOA()
    {
        // Return all accounts with valid customers for SOA generation
        return Account::with('customer', 'transactions')->get();
    }
    
}
// https://github.com/lentrix/ipt2-email-demo.git

// https://spatie.be/docs/laravel-pdf/v2/installation-setup

// 1. Add a Nav item "Reports"
// 2. Report open a new page.
//  - this page contains a card with a form with dropdowns for a year and month
// 3. Clicking the generate button will generate the monthly transaction report for the selected month.