<?php

namespace App\Livewire\Calculation;

use Livewire\Component;

use App\Models\Account;
use App\Models\Deposit;
use App\Models\Expense;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class IncomeExpense extends Component
{
    public function render()
    {
        $user = Auth::user();
        $totalDeposits = Transaction::where('user_id', $user->id)->where('type', 'deposit')->sum('amount');
        $totalExpenses = Transaction::where('user_id', $user->id)->where('type','expense')->sum('amount');
        $balance = $totalDeposits - $totalExpenses;

        $formattedTotalDeposits = '' . number_format($totalDeposits, 2);
        $formattedTotalExpenses = '' . number_format($totalExpenses, 2);
        $formattedBalance = '' . number_format($balance, 2);

        // return view('summary.index', compact('totalDeposits', 'totalExpenses'));


        return view('livewire.Calculation.income-expense', compact('formattedTotalDeposits', 'formattedTotalExpenses','formattedBalance'));
    }

    
}
