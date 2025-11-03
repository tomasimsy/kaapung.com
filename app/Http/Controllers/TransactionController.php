<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Image;
use App\Models\Category;
use App\Models\Account;
use App\Models\Transaction;
use Carbon\Carbon;

class TransactionController extends Controller
{
    //


    public function __construct() {

        $this->middleware('auth');
    }

    public function index() {
        $user = Auth::user();
        $categories = $user->categories;
        $accounts = Account::all();
        $transactions = $user->transactions()->orderBy('id', 'desc')->get();
            
        return view('transaction.transaction', compact('accounts','transactions','categories') ); 
    }
    
}
