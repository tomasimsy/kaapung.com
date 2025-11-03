<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Expense;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'account_id' => 'required|exists:accounts,id',
            // 'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:0',
            'option' => 'required|in:Tom,Khanh,Yeremy,Tong', //

        ]);

        DB::beginTransaction();

        try {
            $account = Account::findOrFail($request->account_id);
            $expense = $account->expenses()->create([
                'amount' => $request->amount,
                'category_id' => 1,
                'user_id' => Auth::id(),
            ]);

            // Create a corresponding transaction
            Transaction::create([
                'user_id' => Auth::id(),
                'account_id' => $account->id,
                'comment' => $request->comment,
                'type' => 'expense',
                'amount' => $request->amount,
                'created_by' => $request->option,

            ]);

            DB::commit();

            return redirect()->back()->with('success', 'Expense added successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
}
