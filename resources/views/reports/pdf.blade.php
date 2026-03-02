
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Monthly Transaction Report {{ $year }}-{{ str_pad($month,2,'0',STR_PAD_LEFT) }}</title>
  <style>
    body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #222; }
    header { text-align: center; margin-bottom: 15px; }
    h3 { margin: 0; }
    table { width:100%; border-collapse: collapse; margin-top:10px; }
    th, td { padding:6px 8px; border:1px solid #ddd; }
    th { background:#f6f6f6; }
    .text-right { text-align:right; }
    .total { font-weight:700; background:#f9f9f9; }
  </style>
</head>
<body>

<header>
  <h3>Monthly Transaction Report</h3>
  <div>{{ \Carbon\Carbon::create($year, $month, 1)->format('F Y') }}</div>
</header>

<table>
  <thead>
    <tr>
      <th>Client Name</th>
      <th>Account No</th>
      <th class="text-right">Disbursement</th>
      <th class="text-right">Payments</th>
    </tr>
  </thead>
  <tbody>
    @php
      $groups = $transactions->groupBy(function($t){ return $t->account_id ?? optional($t->account)->id; });
      $totalDisbursement = 0;
      $totalPayments = 0;
    @endphp

    @forelse($groups as $group)
      @php
        $first = $group->first();
        $account = $first->account;
        $clientName = optional(optional($account)->customer)->name ?? '—';
        $accountNo = optional($account)->account_number ?? '—';
        $disbursement = $group->where('type','disbursement')->sum('amount');
        $payment = $group->where('type','payment')->sum('amount');
        $totalDisbursement += $disbursement;
        $totalPayments += $payment;
      @endphp

      <tr>
        <td>{{ $clientName }}</td>
        <td>{{ $accountNo }}</td>
        <td class="text-right">₱{{ number_format($disbursement,2) }}</td>
        <td class="text-right">₱{{ number_format($payment,2) }}</td>
      </tr>

    @empty
      <tr>
        <td colspan="4">No transactions found.</td>
      </tr>
    @endforelse

    <tr class="total">
      <td colspan="2" class="text-right">Total</td>
      <td class="text-right">₱{{ number_format($totalDisbursement,2) }}</td>
      <td class="text-right">₱{{ number_format($totalPayments,2) }}</td>
    </tr>

  </tbody>
</table>

//composer require barryvdh/laravel-dompdf