<div class="container-fluid main-container">
    <h4 class="mb-4">Site Details</h4>

    <div class="row">
        <div class="col-md-5">
            <table class="table table-bordered table-sm">
                <tr>
                    <th>Site ID</th>
                    <td>{{ $site->Site_ID }}</td>
                </tr>
                <tr>
                    <th>Site Name</th>
                    <td>{{ $site->Site_Name }}</td>
                </tr>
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
    </div>

    <div class="row align-items-center mb-3">
        <div class="col">
            <h4 class="mb-0">{{ ucfirst($dataType) }} Data for {{ ucfirst($period) }} Period</h4>
            @if($period != 'yearly')
                <p class="mb-0">Data from: {{ $startDate->format('M d, Y') }} to {{ $endDate->format('M d, Y') }}</p>
            @else
                <p class="mb-0">Data for the year 2024</p>
            @endif
        </div>
        <div class="col-auto">
            <a href="{{ route('dashboard.exportSiteDetail', ['siteId' => $site->Site_ID, 'period' => $period, 'dataType' => $dataType, 'startDate' => $startDate->toDateString(), 'endDate' => $endDate->toDateString()]) }}" class="btn btn-success mr-2">
                <i class="fas fa-file-excel"></i> Export to Excel
            </a>
            <a href="{{ route('dashboard.printSiteDetail', ['siteId' => $site->Site_ID, 'period' => $period, 'dataType' => $dataType, 'startDate' => $startDate->toDateString(), 'endDate' => $endDate->toDateString()]) }}" class="btn btn-primary" target="_blank">
                <i class="fas fa-print"></i> Print PDF
            </a>
        </div>
    </div>

    <div class="data-container">
        <div class="table-wrapper">
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        @foreach($details[0] as $key => $value)
                        <th>{{ $key }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($details as $detail)
                    <tr>
                        @foreach($detail as $value)
                        <td>{{ $value }}</td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

    <style>
        .modal-dialog {
            max-width: 75%;
            width: fit-content;
        }

        .main-container {
            height: calc(100vh - 70px);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .data-container {
            flex-grow: 1;
            overflow: auto; /* Ubah dari overflow-x: auto; overflow-y: hidden; */
        }

        .table-wrapper {
            width: max-content;
            min-width: 100%;
        }

        .table th,
        .table td {
            white-space: nowrap;
            padding: 0.3rem 1rem;
        }

        .table-sm th,
        .table-sm td {
            padding: 0.2rem 1rem;
        }

        .table th,
        .table td {
            border-right: 1px solid #dee2e6;
        }

        .table td:last-child,
        .table th:last-child {
            border-right: none;
        }
    </style>