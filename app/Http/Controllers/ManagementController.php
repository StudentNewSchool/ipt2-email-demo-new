<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\TransactionCreated;

class ManagementController extends Controller
{
    public function soaGeneration()
    {
        $accounts = $this->getAccountsForSOA();

        return view('soa.index',[
            'accounts' => $accounts
        ]);
    }

    
    public function generateAllSOAs()
    {
        $accounts = $this->getAccountsForSOA();

        foreach ($accounts as $account) {
            Log::info("Preparing receipt for Account ID: {$account->id}, Account Number: {$account->account_number}");

            
            $transaction = $account->transactions()->latest()->first();

            if (! $transaction) {
                Log::info("No transactions found for Account ID: {$account->id}, skipping.");
                continue;
            }

            $customer = $account->customer;
            if (! $customer || empty($customer->email) || ! filter_var($customer->email, FILTER_VALIDATE_EMAIL)) {
                Log::warning("Invalid or missing customer email for Account ID: {$account->id}");
                continue;
            }

            try {
                
                Mail::to($customer->email)->queue(new TransactionCreated($transaction, $customer));
                Log::info("Queued receipt email for Account ID: {$account->id}, Transaction ID: {$transaction->id}");
            } catch (\Throwable $e) {
                Log::error('Failed to queue receipt email', [
                    'account_id' => $account->id,
                    'transaction_id' => $transaction->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return redirect()->route('soa.index')->with('status', 'All receipts have been queued (check logs for details).');
    }

    private function getAccountsForSOA()
    {
        
        return Account::whereDay('start_date', \Carbon\Carbon::now()->addDays(17)->day)->get();
    }
    
}
// https://github.com/lentrix/ipt2-email-demo.git

// https://spatie.be/docs/laravel-pdf/v2/installation-setup

// 1. Add a Nav item "Reports"
// 2. Report open a new page.
//  - this page contains a card with a form with dropdowns for a year and month
// 3. Clicking the generate button will generate the monthly transaction report for the selected month.