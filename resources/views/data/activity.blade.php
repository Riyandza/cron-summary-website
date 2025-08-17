@extends('cronsummarylayouts.app')

@section('title', 'Data Activity')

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
        <h1>Pencarian Data Activity</h1>
        <div class="form-group">
            <label for="activity-customer-dropdown">Pilih Data Customer:</label>
            <select id="activity-customer-dropdown" class="form-control">
                <option value="">Pilih...</option>
                @foreach ($customers as $customer)
                    <option value="{{ $customer->Cust_ID }}">{{ $customer->Cust_Name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="activity-site-dropdown">Pilih Data Site:</label>
            <select id="activity-site-dropdown" class="form-control" disabled>
                <option value="">Pilih Customer terlebih dahulu...</option>
            </select>
        </div>
        <div class="date-filters">
            <div class="form-group">
                <label for="activity-start-date">Tanggal Mulai:</label>
                <input type="date" id="activity-start-date" class="form-control">
            </div>
            <div class="form-group">
                <label for="activity-end-date">Tanggal Akhir:</label>
                <input type="date" id="activity-end-date" class="form-control">
            </div>
        </div>
        <button id="activity-search-btn" class="btn btn-primary">Cari</button>
    </div>

    <div class="result-card" id="activity-result-table" style="display: none;">
        <h2>Hasil Pencarian</h2>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Cust ID</th>
                        <th>Site ID</th>
                        <th>Officer ID</th>
                        <th>Activity Date</th>
                        <th>Activity Time</th>
                    </tr>
                </thead>
                <tbody id="activity-result-body">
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
        $(document).ready(function() {
        let isSearching = false;
        let currentPage = 1;
        let lastPage = 1;

        function showLoading() {
            isSearching = true;
            $('#activity-search-btn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Mencari...');
        }

        function hideLoading() {
            isSearching = false;
            $('#activity-search-btn').prop('disabled', false).text('Cari');
        }

        function updatePaginationControls() {
            $('#prev-page').prop('disabled', currentPage === 1);
            $('#next-page').prop('disabled', currentPage === lastPage);
            $('#page-info').text(`Page ${currentPage} of ${lastPage}`);
        }

        function searchActivities(page = 1) {
            if (isSearching) return;

            var custId = $('#activity-customer-dropdown').val();
            var siteId = $('#activity-site-dropdown').val();
            var startDate = $('#activity-start-date').val();
            var endDate = $('#activity-end-date').val();

            if (!custId || !siteId) {
                alert('Mohon Lengkapi semua field di tab Activity');
                return;
            }

            showLoading();

            $.ajax({
                url: '{{ route("data.searchActivity") }}',
                type: 'POST',
                data: { 
                    cust_id: custId, 
                    site_id: siteId, 
                    start_date: startDate, 
                    end_date: endDate,
                    page: page
                },
                success: function(data) {
                    $('#activity-result-body').empty();
                    if (data.activities.length > 0) {
                        $.each(data.activities, function(index, activity) {
                            $('#activity-result-body').append(
                                '<tr>' +
                                '<td>' + activity.Cust_ID + '</td>' + 
                                '<td>' + activity.Site_ID + '</td>' + 
                                '<td>' + activity.Officer_ID + '</td>' +
                                '<td>' + activity.Activity_Date + '</td>' +
                                '<td>' + activity.Activity_Time + '</td>' +
                                '</tr>'
                            );
                        });
                        currentPage = data.pagination.current_page;
                        lastPage = data.pagination.last_page;
                        updatePaginationControls();
                    } else {
                        $('#activity-result-body').append('<tr><td colspan="5" class="text-center">' + data.message + '</td></tr>');
                    }
                    $('#activity-result-table').fadeIn();
                    $('#export-btn').fadeIn();
                    hideLoading();
                },
                error: function(xhr, status, error) {
                    console.error("AJAX error:", xhr.responseText);
                    alert('Terjadi Kesalahan saat mencari data Activity: '  + xhr.responseText);
                    hideLoading();
                }
            });
        }

        $('#export-btn').click(function() {
            var custId = $('#activity-customer-dropdown').val();
            var siteId = $('#activity-site-dropdown').val();
            var startDate = $('#activity-start-date').val();
            var endDate = $('#activity-end-date').val();

            if (!custId || !siteId) {
                alert('Mohon Lengkapi semua field sebelum mengekspor');
                return;
            }

            var form = $('<form action="{{ route("data.exportActivity") }}" method="post">' +
                '@csrf' +
                '<input type="hidden" name="cust_id" value="' + custId + '">' +
                '<input type="hidden" name="site_id" value="' + siteId + '">' +
                '<input type="hidden" name="start_date" value="' + startDate + '">' +
                '<input type="hidden" name="end_date" value="' + endDate + '">' +
                '</form>');
            $('body').append(form);
            form.submit();
        });
        
        $('#activity-customer-dropdown').change(function() {
            var custId = $(this).val();
            if (custId && custId !== "") {
                $.ajax({
                    url: '{{ route("data.obtainSites") }}',
                    type: 'GET',
                    data: { cust_id: custId },
                    success: function(data) {
                        $('#activity-site-dropdown').prop('disabled', false);
                        $('#activity-site-dropdown').empty();
                        $('#activity-site-dropdown').append('<option value="">Pilih Site...</option>');
                        $.each(data.sites, function(key, value) {
                            $('#activity-site-dropdown').append('<option value="' + value.Site_ID + '">' + value.Site_Name + '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX error:", status, error);
                    }
                });
            } else {
                $('#activity-site-dropdown').prop('disabled', true);
                $('#activity-site-dropdown').empty();
                $('#activity-site-dropdown').append('<option value="">Pilih Customer terlebih dahulu...</option>');
            }
        });

        $('#activity-search-btn').click(function() {
            currentPage = 1;
            searchActivities(currentPage);
        });

        $('#prev-page').click(function() {
            if (currentPage > 1) {
                currentPage--;
                searchActivities(currentPage);
            }
        });

        $('#next-page').click(function() {
            if (currentPage < lastPage) {
                currentPage++;
                searchActivities(currentPage);
            }
        });
    });
});
</script>
@endsection