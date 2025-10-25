{{-- resources/views/analytics/pdf.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laundry Analytics Report</title>
    <style>
        @page {
            margin: 80px 50px 50px 50px;
            header: page-header;
            footer: page-footer;
        }
        body {
            font-family: 'Arial', sans-serif;
            font-size: 11pt;
            color: #333333;
            line-height: 1.4;
            background-color: #f5f6f5;
        }
        .page-header {
            position: fixed;
            top: -60px;
            left: 0;
            right: 0;
            height: 60px;
            background-color: #4a90e2;
            color: #ffffff;
            text-align: center;
            padding: 10px 0;
            border-bottom: 2px solid #2a6bc1;
        }
        .page-header img {
            position: absolute;
            left: 20px;
            top: 10px;
            height: 40px;
        }
        .page-header h1 {
            font-size: 14pt;
            margin: 0;
            line-height: 40px;
        }
        .page-footer {
            position: fixed;
            bottom: -40px;
            left: 0;
            right: 0;
            height: 40px;
            background-color: #f8f9fa;
            border-top: 1px solid #dee2e6;
            text-align: center;
            font-size: 9pt;
            color: #666666;
            line-height: 40px;
        }
        .page-footer::after {
            content: 'Page ' counter(page) ' of ' counter(pages);
        }
        h1 {
            font-size: 20pt;
            color: #4a90e2;
            text-align: center;
            margin: 20px 0;
            border-bottom: 2px solid #4a90e2;
            padding-bottom: 10px;
        }
        h2 {
            font-size: 14pt;
            color: #2a6bc1;
            margin: 20px 0 10px;
            padding: 8px 15px;
            background-color: #e9f1fb;
            border-left: 5px solid #4a90e2;
            border-radius: 4px;
        }
        .summary {
            background-color: #ffffff;
            padding: 15px;
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .summary p {
            margin: 5px 0;
            font-size: 10pt;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            background-color: #ffffff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #dee2e6;
            padding: 10px;
            text-align: left;
            font-size: 10pt;
        }
        th {
            background-color: #4a90e2;
            color: #ffffff;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        tr:hover {
            background-color: #e9f1fb;
        }
        .suggestions {
            margin-top: 10px;
            padding: 10px 15px;
            background-color: #ffffff;
            border-radius: 4px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .suggestions strong {
            color: #2a6bc1;
            font-size: 11pt;
        }
        .suggestions li {
            margin-bottom: 8px;
            font-size: 10pt;
        }
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <htmlpageheader name="page-header">
        <div class="page-header">
            <img src="{{ public_path('images/logo.png') }}" alt="Logo" />
            <h1>Laundry Analytics Report</h1>
        </div>
    </htmlpageheader>

    <htmlpagefooter name="page-footer">
        <div class="page-footer">
            Generated on {{ now()->format('Y-m-d H:i:s') }} by {{ $user->name }}
        </div>
    </htmlpagefooter>

    <h1>Laundry Analytics Report</h1>
    <div class="summary">
        <p><strong>Period:</strong> {{ $startDate->format('Y-m-d') }} to {{ $endDate->format('Y-m-d') }}</p>
        <p><strong>Branch:</strong> {{ $branchId ? \App\Models\Branch::find($branchId)->name : (in_array($user->role, ['admin', 'admin_assistant']) ? 'All Branches' : \App\Models\Branch::find($user->branch_id)->name) }}</p>
        <p><strong>Granularity:</strong> {{ ucfirst($granularity) }}</p>
        <p><strong>Generated:</strong> {{ now()->format('Y-m-d H:i:s') }}</p>
        <p><strong>User:</strong> {{ $user->name }} ({{ $user->role }})</p>
    </div>

    <h2>{{ ucfirst($granularity) }} Revenue Trends</h2>
    @if ($revenueTrends->isNotEmpty())
        <table>
            <thead>
                <tr>
                    <th>{{ ucfirst($granularity) }} Period</th>
                    <th>Total Orders</th>
                    <th>Total Sales (₱)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($revenueTrends as $sale)
                    <tr>
                        <td>{{ $sale[$granularity] }}</td>
                        <td>{{ $sale['total_orders'] }}</td>
                        <td>{{ number_format($sale['total_sales'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="suggestions">
            <strong>Suggestions:</strong>
            <ul>
                @foreach ($suggestions['revenueTrends'] as $suggestion)
                    <li>{{ $suggestion }}</li>
                @endforeach
            </ul>
        </div>
    @else
        <p>No revenue data available for the selected period.</p>
    @endif

    <h2>Top Service Types</h2>
    @if ($serviceStats->isNotEmpty())
        <table>
            <thead>
                <tr>
                    <th>Service Type (Branch)</th>
                    <th>Transaction Count</th>
                    <th>Total Revenue (₱)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($serviceStats as $stat)
                    <tr>
                        <td>{{ $stat['serviceType']->name }}</td>
                        <td>{{ $stat['transaction_count'] }}</td>
                        <td>{{ number_format($stat['total_revenue'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="suggestions">
            <strong>Suggestions:</strong>
            <ul>
                @foreach ($suggestions['serviceStats'] as $suggestion)
                    <li>{{ $suggestion }}</li>
                @endforeach
            </ul>
        </div>
    @else
        <p>No service type data available for the selected period.</p>
    @endif

    <div class="page-break"></div>

    <h2>Branch Revenue Comparison</h2>
    @if ($branchStats->isNotEmpty())
        <table>
            <thead>
                <tr>
                    <th>Branch</th>
                    <th>Current Month Revenue (₱)</th>
                    <th>Previous Month Revenue (₱)</th>
                    <th>Change (%)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($branchStats as $stat)
                    <tr>
                        <td>{{ $stat['branch']->name }}</td>
                        <td>{{ number_format($stat['total_revenue'], 2) }}</td>
                        <td>{{ number_format($stat['previous_revenue'], 2) }}</td>
                        <td>{{ number_format($stat['revenue_change'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="suggestions">
            <strong>Suggestions:</strong>
            <ul>
                @foreach ($suggestions['branchStats'] as $suggestion)
                    <li>{{ $suggestion }}</li>
                @endforeach
            </ul>
        </div>
    @else
        <p>No branch revenue data available for the selected period.</p>
    @endif

    <h2>Transaction Status Distribution</h2>
    @if ($statusStats->isNotEmpty())
        <table>
            <thead>
                <tr>
                    <th>Status</th>
                    <th>Count</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($statusStats as $stat)
                    <tr>
                        <td>{{ $stat['status'] }}</td>
                        <td>{{ $stat['count'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="suggestions">
            <strong>Suggestions:</strong>
            <ul>
                @foreach ($suggestions['statusStats'] as $suggestion)
                    <li>{{ $suggestion }}</li>
                @endforeach
            </ul>
        </div>
    @else
        <p>No transaction status data available for the selected period.</p>
    @endif

    <h2>Customer Retention Rate</h2>
    @if ($customerRetention['total_customers'] > 0)
        <table>
            <thead>
                <tr>
                    <th>Total Customers</th>
                    <th>Repeat Customers</th>
                    <th>Retention Rate (%)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $customerRetention['total_customers'] }}</td>
                    <td>{{ $customerRetention['repeat_customers'] }}</td>
                    <td>{{ number_format($customerRetention['retention_rate'], 2) }}</td>
                </tr>
            </tbody>
        </table>
        <div class="suggestions">
            <strong>Suggestions:</strong>
            <ul>
                @foreach ($suggestions['customerRetention'] as $suggestion)
                    <li>{{ $suggestion }}</li>
                @endforeach
            </ul>
        </div>
    @else
        <p>No customer data available for the selected period.</p>
    @endif

    <div class="page-break"></div>

    <h2>Top Inventory Items Used</h2>
    @if ($mostUsedItems->isNotEmpty())
        <table>
            <thead>
                <tr>
                    <th>Item Name (Branch)</th>
                    <th>Total Quantity Used</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($mostUsedItems as $item)
                    <tr>
                        <td>{{ $item['label'] }}</td>
                        <td>{{ number_format($item['total_quantity'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="suggestions">
            <strong>Suggestions:</strong>
            <ul>
                @foreach ($suggestions['mostUsedItems'] as $suggestion)
                    <li>{{ $suggestion }}</li>
                @endforeach
            </ul>
        </div>
    @else
        <p>No inventory usage data available for the selected period.</p>
    @endif


    <h2>Revenue per Customer</h2>
    @if ($revenuePerCustomer->isNotEmpty())
        <table>
            <thead>
                <tr>
                    <th>Branch</th>
                    <th>Unique Customers</th>
                    <th>Total Revenue (₱)</th>
                    <th>Revenue per Customer (₱)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($revenuePerCustomer as $item)
                    <tr>
                        <td>{{ $item['branch_name'] }}</td>
                        <td>{{ $item['unique_customers'] }}</td>
                        <td>{{ number_format($item['total_revenue'], 2) }}</td>
                        <td>{{ number_format($item['revenue_per_customer'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="suggestions">
            <strong>Suggestions:</strong>
            <ul>
                @foreach ($suggestions['revenuePerCustomer'] as $suggestion)
                    <li>{{ $suggestion }}</li>
                @endforeach
            </ul>
        </div>
    @else
        <p>No revenue per customer data available for the selected period.</p>
    @endif

    <h2>Canceled Transactions</h2>
    @if ($canceledTransactions->isNotEmpty())
        <table>
            <thead>
                <tr>
                    <th>Branch</th>
                    <th>Transaction Count</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($canceledTransactions as $transaction)
                    <tr>
                        <td>{{ $transaction['branch_name'] }}</td>
                        <td>{{ $transaction['transaction_count'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="suggestions">
            <strong>Suggestions:</strong>
            <ul>
                @foreach ($suggestions['canceledTransactions'] as $suggestion)
                    <li>{{ $suggestion }}</li>
                @endforeach
            </ul>
        </div>
    @else
        <p>No canceled transactions found for the selected period.</p>
    @endif

    <div class="page-break"></div>

    <h2>Top Repeat Customers</h2>
    @if ($repeatCustomers->isNotEmpty())
        <table>
            <thead>
                <tr>
                    <th>Customer Name</th>
                    <th>Phone</th>
                    <th>Branches</th>
                    <th>Transactions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($repeatCustomers as $customer)
                    <tr>
                        <td>{{ $customer['customer_name'] ?: 'Unknown Customer' }}</td>
                        <td>{{ $customer['customer']->phone ?: 'N/A' }}</td>
                        <td>{{ $customer['branch_names'] ?: 'Unknown Branch' }}</td>
                        <td>{{ $customer['transaction_count'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="suggestions">
            <strong>Suggestions:</strong>
            <ul>
                @foreach ($suggestions['repeatCustomers'] as $suggestion)
                    <li>{{ $suggestion }}</li>
                @endforeach
            </ul>
        </div>
    @else
        <p>No repeat customers found for the selected period.</p>
    @endif

    <div class="page-break"></div>

    <h2>Top Customers by Loyalty Points</h2>
    @if ($loyaltyPointsStats->isNotEmpty())
        <table>
            <thead>
                <tr>
                    <th>Customer Name (Phone)</th>
                    <th>Loyalty Points</th>
                    <th>Transaction Count</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($loyaltyPointsStats as $customer)
                    <tr>
                        <td>{{ $customer['label'] }}</td>
                        <td>{{ $customer['loyalty_points'] }}</td>
                        <td>{{ $customer['transaction_count'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="suggestions">
            <strong>Suggestions:</strong>
            <ul>
                @foreach ($suggestions['loyaltyPointsStats'] as $suggestion)
                    <li>{{ $suggestion }}</li>
                @endforeach
            </ul>
        </div>
    @else
        <p>No loyalty points data available for the selected period.</p>
    @endif
</body>
</html>