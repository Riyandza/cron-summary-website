@extends('cronsummarylayouts.app')

@section('title', 'Data Patrol')

@section('content')
<style>
    .pagination-container {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 20px;
    }
    
    .pagination-controls {
        display: flex;
        gap: 10px;
    }
    
    .pagination-controls button {
        padding: 5px 10px;
        background-color: #f0f0f0;
        border: 1px solid #ddd;
        border-radius: 3px;
        cursor: pointer;
    }
    
    .pagination-controls button:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    
    #page-info {
        margin: 0 10px;
    }
</style>

<div class="search-container">
    <div class="search-card">
        <h1>Pencarian Data Patrol</h1>
        <div class="form-group">
            <label for="patrol-customer-dropdown">Pilih Data Customer:</label>
            <select id="patrol-customer-dropdown" class="form-control">
                <option value="">Pilih...</option>
                @foreach ($customers as $customer)
                    <option value="{{ $customer->Cust_ID }}">{{ $customer->Cust_Name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="patrol-site-dropdown">Pilih Data Site:</label>
            <select id="patrol-site-dropdown" class="form-control" disabled>
                <option value="">Pilih Customer terlebih dahulu...</option>
            </select>
        </div>
        <div class="date-filters">
            <div class="form-group">
                <label for="patrol-start-date">Tanggal Mulai:</label>
                <input type="date" id="patrol-start-date" class="form-control">
            </div>
            <div class="form-group">
                <label for="patrol-end-date">Tanggal Akhir:</label>
                <input type="date" id="patrol-end-date" class="form-control">
            </div>
        </div>
        <button id="patrol-search-btn" class="btn btn-primary">Cari</button>
    </div>

    <div class="result-card" id="patrol-result-table" style="display: none;">
        <h2>Hasil Pencarian</h2>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Cust ID</th>
                        <th>Site ID</th>
                        <th>Patrol ID</th>
                        <th>Patrol Loc DateTime</th>
                        <th>Patrol Loc ID</th>
                    </tr>
                </thead>
                <tbody id="patrol-result-body">
                </tbody>
            </table>
        </div>
        <div class="pagination-container">
            <div class="pagination-controls">
                <button class="btn btn-primary" id="prev-page">&laquo; Previous</button>
                <span id="page-info">Page 1 of 1</span>
                <button class="btn btn-primary" id="next-page">Next &raquo;</button>
            </div>
        </div>
        <button id="export-btn" class="btn btn-success" style="margin-top: 15px;">Export ke Excel</button>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    let isSearching = false;
    let currentPage = 1;
    let lastPage = 1;

    function showLoading() {
        isSearching = true;
        $('#patrol-search-btn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Mencari...');
    }

    function hideLoading() {
        isSearching = false;
        $('#patrol-search-btn').prop('disabled', false).text('Cari');
    }

    function updatePaginationControls() {
        $('#prev-page').prop('disabled', currentPage === 1);
        $('#next-page').prop('disabled', currentPage === lastPage);
        $('#page-info').text(`Page ${currentPage} of ${lastPage}`);
    }

    function searchPatrols(page = 1) {
        if (isSearching) return;

        var custId = $('#patrol-customer-dropdown').val();
        var siteId = $('#patrol-site-dropdown').val();
        var startDate = $('#patrol-start-date').val();
        var endDate = $('#patrol-end-date').val();

        if (!custId || !siteId) {
            alert('Mohon Lengkapi semua field di tab Patrol');
            return;
        }

        showLoading();

        $.ajax({
            url: '{{ route("data.searchPatrol") }}',
            type: 'POST',
            data: { 
                cust_id: custId, 
                site_id: siteId, 
                start_date: startDate, 
                end_date: endDate,
                page: page
            },
            success: function(data) {
                $('#patrol-result-body').empty();
                if (data.patrols.length > 0) {
                    $.each(data.patrols, function(index, patrol) {
                        $('#patrol-result-body').append(
                            '<tr>' +
                            '<td>' + patrol.Cust_ID + '</td>' + 
                            '<td>' + patrol.Site_ID + '</td>' + 
                            '<td>' + patrol.Patrol_ID + '</td>' +
                            '<td>' + patrol.Patrol_Loc_DateTime + '</td>' +
                            '<td>' + patrol.Patrol_Loc_ID + '</td>' +
                            '</tr>'
                        );
                    });
                    currentPage = data.pagination.current_page;
                    lastPage = data.pagination.last_page;
                    updatePaginationControls();
                } else {
                    $('#patrol-result-body').append('<tr><td colspan="5" class="text-center">' + data.message + '</td></tr>');
                }
                $('#patrol-result-table').fadeIn();
                $('#export-btn').fadeIn();
                hideLoading();
            },
            error: function(xhr, status, error) {
                console.error("AJAX error:", xhr.responseText);
                alert('Terjadi Kesalahan saat mencari data Patrol: '  + xhr.responseText);
                hideLoading();
            }
        });
    }

    $('#export-btn').click(function() {
        var custId = $('#patrol-customer-dropdown').val();
        var siteId = $('#patrol-site-dropdown').val();
        var startDate = $('#patrol-start-date').val();
        var endDate = $('#patrol-end-date').val();

        if (!custId || !siteId) {
            alert('Mohon Lengkapi semua field sebelum mengekspor');
            return;
        }

        var form = $('<form action="{{ route("data.exportPatrol") }}" method="post">' +
            '@csrf' +
            '<input type="hidden" name="cust_id" value="' + custId + '">' +
            '<input type="hidden" name="site_id" value="' + siteId + '">' +
            '<input type="hidden" name="start_date" value="' + startDate + '">' +
            '<input type="hidden" name="end_date" value="' + endDate + '">' +
            '</form>');
        $('body').append(form);
        form.submit();
    });

    $('#patrol-customer-dropdown').change(function() {
        var custId = $(this).val();
        if (custId && custId !== "") {
            $.ajax({
                url: '{{ route("data.obtainSites") }}',
                type: 'GET',
                data: { cust_id: custId },
                success: function(data) {
                    $('#patrol-site-dropdown').prop('disabled', false);
                    $('#patrol-site-dropdown').empty();
                    $('#patrol-site-dropdown').append('<option value="">Pilih Site...</option>');
                    $.each(data.sites, function(key, value) {
                        $('#patrol-site-dropdown').append('<option value="' + value.Site_ID + '">' + value.Site_Name + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    console.error("AJAX error:", status, error);
                }
            });
        } else {
            $('#patrol-site-dropdown').prop('disabled', true);
            $('#patrol-site-dropdown').empty();
            $('#patrol-site-dropdown').append('<option value="">Pilih Customer terlebih dahulu...</option>');
        }
    });

    $('#patrol-search-btn').click(function() {
        currentPage = 1;
        searchPatrols(currentPage);
    });

    $('#prev-page').click(function() {
        if (currentPage > 1) {
            currentPage--;
            searchPatrols(currentPage);
        }
    });

    $('#next-page').click(function() {
        if (currentPage < lastPage) {
            currentPage++;
            searchPatrols(currentPage);
        }
    });
});
</script>
@endsection