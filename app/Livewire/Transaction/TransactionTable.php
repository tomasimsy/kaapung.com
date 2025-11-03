<?php

namespace App\Livewire\Transaction;

use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Account;
use App\Models\Transaction;
use Livewire\Component;

class TransactionTable extends Component
{
    public function render()
    {
        $user = Auth::user();
        $categories = $user->categories;
        $accounts = $user->accounts()->whereNull('deleted_at')->get();
        $transactions = $user->transactions()->orderBy('id', 'desc')->get();
    
        return view('livewire.transaction.transaction', compact( 'accounts', 'transactions'));
    }
    
}
