<?php

namespace App\Livewire\Calculation;

use Livewire\Component;
use App\Models\Account;
use App\Models\Deposit;
use App\Models\Expense;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class AccountSummary extends Component
{

    
    public function render()
{
    $user = Auth::user();
    $accounts = Account::where('user_id', $user->id)->get();
    $sumTotalDeposits = 0;
    $sumTotalExpenses = 0;
    $sumBalance = 0;

    foreach ($accounts as $account) {
        $totalDeposits = Transaction::where('account_id', $account->id)->where('type', 'deposit')->sum('amount');
        $totalExpenses = Transaction::where('account_id', $account->id)->where('type', 'expense')->sum('amount');
        $balance = $totalDeposits - $totalExpenses;

        $account->totalDeposits = $totalDeposits;
        $account->totalExpenses = $totalExpenses;
        $account->balance = $balance;

        // Sum by columns only if type is expense or deposit
        if ($totalDeposits > 0) {
            $sumTotalDeposits += $totalDeposits;
        }
        if ($totalExpenses > 0) {
            $sumTotalExpenses += $totalExpenses;
        }
        $sumBalance += $balance;
    }

 
    
            return view('livewire.calculation.account-summary', compact('accounts','sumTotalDeposits','sumTotalExpenses','sumBalance'));
        }    
}
