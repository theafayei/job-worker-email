<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;
use Illuminate\Support\Facades\Log;
use App\Jobs\StatementOfAccountJob; 

class ManagementController extends Controller
{
    /**
     * Show the SOA generation page.
     */
    public function soaGeneration()
    {
        $accounts = $this->getAccountsForSOA();

        return view('soa.index', [
            'accounts' => $accounts
            
        ]);
    }

    /**
     * Generate and queue all SOAs.
     */
    public function generateAllSOAs()
    {
       
        $accounts = $this->getAccountsForSOA();

        $delaySeconds = 0;

        foreach ($accounts as $account) {

         
            Log::info("Queueing SOA for Account ID: {$account->id}, Account Number: {$account->account_number}");

           
            StatementOfAccountJob::dispatch($account)
                ->delay(now()->addSeconds($delaySeconds));

 
            $delaySeconds += 5;
        }

      
        return redirect()->route('soa.index')->with('status', 'All SOAs have been queued successfully.');
    }


    private function getAccountsForSOA()
    {
        // $specificDate = \Carbon\Carbon::create(2024, 2, 15);
        // $datePlus10Days = $specificDate->addDays(10);
        // return Account::whereDay('start_date', $datePlus10Days->day)->get();
        return Account::whereDay('start_date', \Carbon\Carbon::now()->addDays(10)->day)->get();

    }
}
