@extends('cronsummarylayouts.app')

@section('title', 'Data Attendance')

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
        <h1>Pencarian Data Attendance</h1>
        <div class="form-group">
            <label for="attendance-customer-dropdown">Pilih Data Customer:</label>
            <select id="attendance-customer-dropdown" class="form-control">
                <option value="">Pilih...</option>
                @foreach ($customers as $customer)
                    <option value="{{ $customer->Cust_ID }}">{{ $customer->Cust_Name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="attendance-site-dropdown">Pilih Data Site:</label>
            <select id="attendance-site-dropdown" class="form-control" disabled>
                <option value="">Pilih Customer terlebih dahulu...</option>
            </select>
        </div>
        <div class="date-filters">
            <div class="form-group">
                <label for="attendance-start-date">Tanggal Mulai:</label>
                <input type="date" id="attendance-start-date" class="form-control">
            </div>
            <div class="form-group">
                <label for="attendance-end-date">Tanggal Akhir:</label>
                <input type="date" id="attendance-end-date" class="form-control">
            </div>
        </div>
        <button id="attendance-search-btn" class="btn btn-primary">Cari</button>
    </div>

    <div class="result-card" id="attendance-result-table" style="display: none;">
        <h2>Hasil Pencarian</h2>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Cust ID</th>
                        <th>Site ID</th>
                        <th>Officer ID</th>
                        <th>Attd Date</th>
                        <th>Officer Shift</th>
                    </tr>
                </thead>
                <tbody id="attendance-result-body">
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
        $('#attendance-search-btn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Mencari...');
    }

    function hideLoading() {
        isSearching = false;
        $('#attendance-search-btn').prop('disabled', false).text('Cari');
    }

    function updatePaginationControls() {
        $('#prev-page').prop('disabled', currentPage === 1);
        $('#next-page').prop('disabled', currentPage === lastPage);
        $('#page-info').text(`Page ${currentPage} of ${lastPage}`);
    }

    function searchAttendances(page = 1) {
        if (isSearching) return;

        var custId = $('#attendance-customer-dropdown').val();
        var siteId = $('#attendance-site-dropdown').val();
        var startDate = $('#attendance-start-date').val();
        var endDate = $('#attendance-end-date').val();

        if (!custId || !siteId) {
            alert('Mohon Lengkapi semua field di tab Attendance');
            return;
        }

        showLoading();

        $.ajax({
            url: '{{ route("data.searchAttendance") }}',
            type: 'POST',
            data: { 
                cust_id: custId, 
                site_id: siteId, 
                start_date: startDate, 
                end_date: endDate,
                page: page
            },
            success: function(data) {
                $('#attendance-result-body').empty();
                if (data.attendances.length > 0) {
                    $.each(data.attendances, function(index, attendance) {
                        $('#attendance-result-body').append(
                            '<tr>' +
                            '<td>' + attendance.Cust_ID + '</td>' + 
                            '<td>' + attendance.Site_ID + '</td>' + 
                            '<td>' + attendance.Officer_ID + '</td>' +
                            '<td>' + attendance.Attd_Date + '</td>' +
                            '<td>' + attendance.Officer_Shift + '</td>' +
                            '</tr>'
                        );
                    });
                    currentPage = data.pagination.current_page;
                    lastPage = data.pagination.last_page;
                    updatePaginationControls();
                } else {
                    $('#attendance-result-body').append('<tr><td colspan="5" class="text-center">' + data.message + '</td></tr>');
                }
                $('#attendance-result-table').fadeIn();
                $('#export-btn').fadeIn();
                hideLoading();
            },
            error: function(xhr, status, error) {
                console.error("AJAX error:", xhr.responseText);
                alert('Terjadi Kesalahan saat mencari data Attendance: '  + xhr.responseText);
                hideLoading();
            }
        });
    }

    $('#export-btn').click(function() {
        var custId = $('#attendance-customer-dropdown').val();
        var siteId = $('#attendance-site-dropdown').val();
        var startDate = $('#attendance-start-date').val();
        var endDate = $('#attendance-end-date').val();

        if (!custId || !siteId) {
            alert('Mohon Lengkapi semua field sebelum mengekspor');
            return;
        }

        var form = $('<form action="{{ route("data.exportAttendance") }}" method="post">' +
            '@csrf' +
            '<input type="hidden" name="cust_id" value="' + custId + '">' +
            '<input type="hidden" name="site_id" value="' + siteId + '">' +
            '<input type="hidden" name="start_date" value="' + startDate + '">' +
            '<input type="hidden" name="end_date" value="' + endDate + '">' +
            '</form>');
        $('body').append(form);
        form.submit();
    });

    $('#attendance-customer-dropdown').change(function() {
        var custId = $(this).val();
        if (custId && custId !== "") {
            $.ajax({
                url: '{{ route("data.obtainSites") }}',
                type: 'GET',
                data: { cust_id: custId },
                success: function(data) {
                    $('#attendance-site-dropdown').prop('disabled', false);
                    $('#attendance-site-dropdown').empty();
                    $('#attendance-site-dropdown').append('<option value="">Pilih Site...</option>');
                    $.each(data.sites, function(key, value) {
                        $('#attendance-site-dropdown').append('<option value="' + value.Site_ID + '">' + value.Site_Name + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    console.error("AJAX error:", status, error);
                }
            });
        } else {
            $('#attendance-site-dropdown').prop('disabled', true);
            $('#attendance-site-dropdown').empty();
            $('#attendance-site-dropdown').append('<option value="">Pilih Customer terlebih dahulu...</option>');
        }
    });

    $('#attendance-search-btn').click(function() {
        currentPage = 1;
        searchAttendances(currentPage);
    });

    $('#prev-page').click(function() {
        if (currentPage > 1) {
            currentPage--;
            searchAttendances(currentPage);
        }
    });

    $('#next-page').click(function() {
        if (currentPage < lastPage) {
            currentPage++;
            searchAttendances(currentPage);
        }
    });
});
</script>
@endsection