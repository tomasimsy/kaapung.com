<div class="table-transaction-container">
    <h2>Account Summary</h2>
    <table class="table table-borderless text-capitalize">
        <thead class="fw-bolder">
            <tr>
                <th>Account Name</th>
                <th>Total Deposits</th>
                <th>Total Expenses</th>
                <th>Balance</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($accounts as $account)
                <tr>
                    <td>{{ $account->account_name }}</td>
                    <td>${{ number_format($account->totalDeposits, 2) }}</td>
                    <td>${{ number_format($account->totalExpenses, 2) }}</td>
                    <td style="color: {{ $account->balance < 0 ? 'red' : 'black' }};">
                        ${{ number_format($account->balance, 2) }}
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th>Total</th>
                <th>${{ number_format($sumTotalDeposits, 2) }}</th>
                <th>${{ number_format($sumTotalExpenses, 2) }}</th>
                <th style="color: {{ $sumBalance < 0 ? 'red' : 'black' }};">
                    ${{ number_format($sumBalance, 2) }}
                </th>
            </tr>
        </tfoot>
    </table>
</div>