<div>
    {{-- Do your work, then step back. --}}
    <div class="card" style="background-color: #ff871919; font-weight: 600;">
        <div class="card-body align-right text-primary " style="font-size: 12px;"  >
            <h6 class="card-title nowrap">Total Deposit: ${{ $formattedTotalDeposits }}</h6>
            <h6 class="card-title ">Total Expenses: ${{ $formattedTotalExpenses }}</h6>
            <hr>
            <h6 class="card-title fw-bolder" style="color: {{ $formattedBalance < 0 ? 'red' : 'black' }};  ">Balance: ${{ $formattedBalance }}</h6>
        </div>
    </div>
</div>
