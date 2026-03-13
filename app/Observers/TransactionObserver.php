<?php

namespace App\Observers;

use App\Models\Transaction;
use App\Models\Account;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\StatementOfAccountMail;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionObserver
{
    /**
     * Handle the Transaction "created" event.
     */
    public function created(Transaction $transaction): void
    {
        $account = $transaction->account;
        
        if (!$account) {
            Log::warning("No account found for transaction ID: {$transaction->id}");
            return;
        }

        $customer = $account->customer;
        
        if (!$customer || empty($customer->email) || !filter_var($customer->email, FILTER_VALIDATE_EMAIL)) {
            Log::warning("Invalid or missing customer email for Account ID: {$account->id}");
            return;
        }

        try {
            // Generate PDF for SOA
            $pdf = Pdf::loadView('emails.soa', [
                'account' => $account->load('transactions', 'customer')
            ])->setPaper('a4', 'portrait');

            // Send email with PDF attachment
            Mail::to($customer->email)->send(new StatementOfAccountMail($account, $pdf));

            Log::info("SOA email sent successfully for Account ID: {$account->id}, Transaction ID: {$transaction->id}");
        } catch (\Throwable $e) {
            Log::error('Failed to send SOA email', [
                'account_id' => $account->id,
                'transaction_id' => $transaction->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Handle the Transaction "updated" event.
     */
    public function updated(Transaction $transaction): void
    {
        //
    }

    /**
     * Handle the Transaction "deleted" event.
     */
    public function deleted(Transaction $transaction): void
    {
        //
    }

    /**
     * Handle the Transaction "restored" event.
     */
    public function restored(Transaction $transaction): void
    {
        //
    }

    /**
     * Handle the Transaction "force deleted" event.
     */
    public function forceDeleted(Transaction $transaction): void
    {
        //
    }
}
