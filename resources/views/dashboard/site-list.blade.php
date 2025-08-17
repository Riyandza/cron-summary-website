<h4>Site List for {{ ucfirst($dataType) }} ({{ ucfirst($period) }})</h4>
@if($period != 'yearly')
    <p>Data from: {{ $startDate->format('M d, Y') }} to {{ $endDate->format('M d, Y') }}</p>
@else
    <p>Data for the year 2024</p>
@endif

<table class="table table-hover">
    <thead>
        <tr>
            <th>Site ID</th>
            <th>Site Name</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($sites as $site)
            <tr>
                <td>{{ $site->Site_ID }}</td>
                <td>{{ $site->Site_Name }}</td>
                <td>
                    <button class="btn btn-sm btn-primary" onclick="showSiteDetail('{{ $site->Site_ID }}', '{{ $period }}', '{{ $dataType }}', '{{ $startDate->toDateString() }}', '{{ $endDate->toDateString() }}')">
                        View Details
                    </button>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>