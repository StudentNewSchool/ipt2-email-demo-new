<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Transactions {{ $year }}-{{ str_pad($month,2,'0',STR_PAD_LEFT) }}</title>
  <style>
    body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #222; }
    header { text-align: center; margin-bottom: 10px; }
    table { width:100%; border-collapse: collapse; }
    th, td { padding:6px 8px; border:1px solid #ddd; }
    th { background:#f6f6f6; }
    .text-right { text-align:right; }
    .total { font-weight:700; }
  </style>
</head>
<body>
  <header>
    <h3>{{ config('app.name') }} - Monthly Transactions</h3>
    <div>{{ \Carbon\Carbon::create($year, $month, 1)->format('F, Y') }}</div>
  </header>

  <table>
    <thead>
      <tr>
        <th>Date</th>
        <th>Transaction #</th>
        <th>Account #</th>
        <th>Customer</th>
        <th class="text-right">Amount</th>
      </tr>
    </thead>
    <tbody>
      @forelse($transactions as $t)
        <tr>
          <td>{{ \Carbon\Carbon::parse($t->transaction_date)->format('M d, Y') }}</td>
          <td>{{ $t->transaction_number ?? $t->id }}</td>
          <td>{{ optional($t->account)->account_number }}</td>
          <td>{{ optional(optional($t->account)->customer)->name }}</td>
          <td class="text-right">₱{{ number_format($t->amount,2) }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="5">No transactions found.</td>
        </tr>
      @endforelse
      <tr>
        <td colspan="4" class="text-right total">Total</td>
        <td class="text-right total">₱{{ number_format($totalAmount,2) }}</td>
      </tr>
    </tbody>
  </table>
</body>
</html>