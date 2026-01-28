<?php

namespace App\Jobs;

use App\Mail\StatementOfAccountMail;
use App\Models\Account;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class StatementOfAccountJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The account instance.
     *
     * @var Account
     */
    public Account $account;

    /**
     * Create a new job instance.
     *
     * @param  Account  $account
     * @return void
     */
    public function __construct(Account $account)
    {
        $this->account = $account;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
   
        if (! $this->account->customer?->email) {
       
            \Log::warning("Account ID: {$this->account->id} does not have a valid customer email.");
            return;
        }

  
        Mail::to($this->account->customer->email)
            ->send(new StatementOfAccountMail($this->account));

      
        \Log::info("SOA sent for Account ID: {$this->account->id}, Account Number: {$this->account->account_number}");
    }
}
