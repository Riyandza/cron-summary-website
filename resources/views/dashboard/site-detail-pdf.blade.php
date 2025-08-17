<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Detail Report</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            font-size: 7px;
            margin: 10px;
        }
        h1 { font-size: 14px; margin-bottom: 5px; }
        h2 { font-size: 12px; margin-top: 10px; margin-bottom: 5px; }
        .info-container {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .info-table {
            width: 48%;
            border-collapse: collapse;
        }
        .info-table th, .info-table td {
            border: 0.5px solid #ddd;
            padding: 2px;
            text-align: left;
        }
        .info-table th {
            background-color: #f2f2f2;
            font-weight: bold;
            width: 40%;
        }
        .main-table {
            width: 100%;
            border-collapse: collapse;
        }
        .main-table th, .main-table td {
            border: 0.5px solid #ddd;
            padding: 2px;
            text-align: left;
            word-wrap: break-word;
        }
        .main-table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
    </style>
</head>
<body>
<h1>Site Details</h1>

<div class="info-container">
    <table class="info-table">
        <tr>
            <th>Site ID</th>
            <td>{{ $site->Site_ID }}</td>
        </tr>
        <tr>
            <th>Site Name</th>
            <td>{{ $site->Site_Name }}</td>
        </tr>
    </table>
    <table class="info-table">
        <tr>
            <th>Customer ID</th>
            <td>{{ $customer->Cust_ID }}</td>
        </tr>
        <tr>
            <th>Customer Name</th>
            <td>{{ $customer->Cust_Name }}</td>
        </tr>
    </table>
</div>

<h2>{{ ucfirst($dataType) }} Data for {{ ucfirst($period) }} Period</h2>
<p>
    @if($period != 'yearly')
        Data from: {{ $startDate->format('M d, Y') }} to {{ $endDate->format('M d, Y') }}
    @else
        Data for the year 2024
    @endif
</p>

@foreach($chunkedDetails as $pageIndex => $pageDetails)
    @if($pageIndex > 0)
        <div style="page-break-before: always;"></div>
    @endif

    <table class="main-table">
        <thead>
            <tr>
                @foreach($columnNames as $columnName)
                <th>{{ $columnName }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($pageDetails as $detail)
            <tr>
                @foreach($detail as $value)
                <td>{{ $value }}</td>
                @endforeach
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="text-align: right; margin-top: 5px;">Page {{ $pageIndex + 1 }} of {{ $chunkedDetails->count() }}</div>
@endforeach
</body>
</html>