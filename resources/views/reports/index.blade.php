<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Reports') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <!-- FILTER FORM -->
                    <form method="get" action="{{ route('reports.index') }}" class="mb-6 flex gap-4 items-end">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Year</label>
                            <select name="year" class="mt-1 block w-40 rounded-md border-gray-300 shadow-sm">
                                @foreach($years as $y)
                                    <option value="{{ $y }}" @if($y == $year) selected @endif>{{ $y }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Month</label>
                            <select name="month" class="mt-1 block w-48 rounded-md border-gray-300 shadow-sm">
                                @foreach($months as $m => $label)
                                    <option value="{{ $m }}" @if($m == $month) selected @endif>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-white hover:bg-indigo-700">
                                Generate
                            </button>
                        </div>

                        @if(request()->has('year') && request()->has('month'))
                        <div>
                            <a href="{{ route('reports.exportPdf', ['year' => $year, 'month' => $month]) }}"
                               class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-white hover:bg-green-700">
                                Export PDF
                            </a>
                        </div>
                        @endif
                    </form>


                    <!-- REPORT TITLE -->
                    @if(request()->has('year') && request()->has('month'))
                        <div class="mb-6 text-center">
                            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
                                Monthly Transaction Report
                            </h2>
                            <p class="text-lg text-gray-600 dark:text-gray-300 mt-1">
                                {{ \Carbon\Carbon::createFromDate($year, $month, 1)->format('F Y') }}
                            </p>
                        </div>
                    @endif


                    <!-- REPORT TABLE -->
                    @if($reportTransactions->isNotEmpty())
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-900">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Client Name
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Account No
                                        </th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                                            Disbursement
                                        </th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                                            Payments
                                        </th>
                                    </tr>
                                </thead>

                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">

                                    @php
                                        $totalDisbursement = 0;
                                        $totalPayments = 0;
                                    @endphp

                                    @foreach($reportTransactions as $t)
                                        @php
                                            $disbursement = ($t->type ?? '') === 'disbursement' ? $t->amount : 0;
                                            $payment = ($t->type ?? '') === 'payment' ? $t->amount : 0;

                                            $totalDisbursement += $disbursement;
                                            $totalPayments += $payment;
                                        @endphp

                                        <tr>
                                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">
                                                {{ optional(optional($t->account)->customer)->name }}
                                            </td>

                                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">
                                                {{ optional($t->account)->account_number }}
                                            </td>

                                            <td class="px-6 py-4 text-sm text-right text-gray-900 dark:text-gray-100">
                                                ₱{{ number_format($disbursement, 2) }}
                                            </td>

                                            <td class="px-6 py-4 text-sm text-right text-gray-900 dark:text-gray-100">
                                                ₱{{ number_format($payment, 2) }}
                                            </td>
                                        </tr>
                                    @endforeach


                                    <!-- TOTAL ROW -->
                                    <tr class="bg-gray-100 dark:bg-gray-900 border-t-2 border-gray-300 dark:border-gray-600">
                                        <td class="px-6 py-4 font-bold text-left text-gray-900 dark:text-gray-100">
                                            Total
                                        </td>

                                        <td class="px-6 py-4"></td>

                                        <td class="px-6 py-4 text-right font-bold text-gray-900 dark:text-gray-100">
                                            ₱{{ number_format($totalDisbursement, 2) }}
                                        </td>

                                        <td class="px-6 py-4 text-right font-bold text-gray-900 dark:text-gray-100">
                                            ₱{{ number_format($totalPayments, 2) }}
                                        </td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>

                    @elseif(request()->has('year') && request()->has('month'))
                        <div class="text-sm text-gray-600 dark:text-gray-300">
                            No transactions found for the selected month.
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>