<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Financial Report</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .header {
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .title {
            font-size: 20px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0 0 5px 0;
        }
        .meta {
            font-size: 11px;
            color: #666;
        }
        .summary-box {
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            padding: 12px;
            margin-bottom: 20px;
        }
        .summary-box table {
            width: 100%;
        }
        .summary-box td {
            font-size: 12px;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            border-bottom: 1px solid #ddd;
            margin: 20px 0 10px 0;
            padding-bottom: 3px;
            text-transform: uppercase;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table.data-table th, table.data-table td {
            padding: 6px 8px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        table.data-table th {
            background-color: #f5f5f5;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 9px;
            color: #555;
        }
        .text-right {
            text-align: right;
        }
        .amount-green {
            color: #2e7d32;
            font-weight: bold;
        }
        .amount-red {
            color: #c62828;
            font-weight: bold;
        }
        .total-row {
            font-weight: bold;
            background-color: #fafafa;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1 class="title">School ERP - Financial Report</h1>
        <div class="meta">
            <strong>Date Range:</strong> {{ $startDateStr }} to {{ $endDateStr }} | 
            <strong>Generated:</strong> {{ now()->format('F d, Y H:i A') }}
        </div>
    </div>

    <!-- Summary Box -->
    <div class="summary-box">
        <table>
            <tr>
                <td><strong>Total Collections:</strong> <span class="amount-green">Rs. {{ number_format($totalCollections, 2) }}</span></td>
                <td><strong>Total Expenses:</strong> <span class="amount-red">Rs. {{ number_format($totalExpenses, 2) }}</span></td>
                <td><strong>Net Cash Flow:</strong> <strong>Rs. {{ number_format($totalCollections - $totalExpenses, 2) }}</strong></td>
            </tr>
        </table>
    </div>

    <!-- Collections Table -->
    <div class="section-title">Fee Collections</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Student</th>
                <th>Admission No</th>
                <th>Class</th>
                <th>Fee Type</th>
                <th>Method</th>
                <th class="text-right">Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $pay)
                <tr>
                    <td>{{ $pay->payment_date->format('Y-m-d') }}</td>
                    <td><strong>{{ $pay->invoice->student->name }}</strong></td>
                    <td>{{ $pay->invoice->student->admission_number }}</td>
                    <td>{{ $pay->invoice->class }}</td>
                    <td>{{ $pay->invoice->fee_type }}</td>
                    <td style="text-transform: uppercase;">{{ $pay->payment_method }}</td>
                    <td class="text-right amount-green">Rs. {{ number_format($pay->amount, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: #666; font-style: italic;">No fee collections in this date range.</td>
                </tr>
            @endforelse
            <tr class="total-row">
                <td colspan="6" class="text-right">Total Collections:</td>
                <td class="text-right amount-green">Rs. {{ number_format($totalCollections, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Expenses Table -->
    <div class="section-title">Expenses</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Category</th>
                <th>Title / Item</th>
                <th>Description</th>
                <th class="text-right">Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse($expenses as $exp)
                <tr>
                    <td>{{ $exp->expense_date->format('Y-m-d') }}</td>
                    <td style="text-transform: capitalize;">{{ $exp->category }}</td>
                    <td><strong>{{ $exp->title }}</strong></td>
                    <td>{{ $exp->description ?? '-' }}</td>
                    <td class="text-right amount-red">Rs. {{ number_format($exp->amount, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: #666; font-style: italic;">No expenses in this date range.</td>
                </tr>
            @endforelse
            <tr class="total-row">
                <td colspan="4" class="text-right">Total Expenses:</td>
                <td class="text-right amount-red">Rs. {{ number_format($totalExpenses, 2) }}</td>
            </tr>
        </tbody>
    </table>

</body>
</html>
