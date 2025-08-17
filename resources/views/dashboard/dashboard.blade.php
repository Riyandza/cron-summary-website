@extends('cronsummarylayouts.app')

@section('title', 'Dashboard')

@section('content')

<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<style>
    body {
        background-color: #f4f4f4;
    }

    .dashboard-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
        font-family: 'Arial', sans-serif;
    }

    .dashboard-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .dashboard-header h1 {
        color: #333;
        font-size: 2.5em;
        margin-bottom: 10px;
    }

    .welcome-text {
        font-weight: 600;
    }

    .current-date {
        color: #666;
        font-size: 1.2em;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
    }

    .data-summary, .chart-section {
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        padding: 20px;
    }

    .data-summary h2, .chart-section h2 {
        color: #333;
        font-size: 1.5em;
        margin-bottom: 20px;
    }

    .summary-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 15px;
    }

    .summary-card {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 15px;
        transition: all 0.3s ease;
        border: 1px solid transparent;
        transition: all 0.3s ease;
    }

    .summary-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        border-color: #007bff;
    }

    .summary-card h3 {
        color: #007bff;
        font-size: 1.2em;
        margin-bottom: 10px;
    }

    .summary-data {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }

    .data-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px;
        border-radius: 4px;
        transition: all 0.2s ease;
    }

    .data-item:hover {
        background-color: rgba(0, 123, 255, 0.1);
    }

    .data-label {
        color: #495057;
        font-weight: 500;
        transition: all 0.2s ease;
    }

    .data-value {
        font-weight: bold;
        color: #28a745;
        transition: all 0.3s ease;
    }

    .data-item:hover .data-value {
        transform: scale(1.1);
    }

    .chart-container {
        height: 300px;
        transition: all 0.3s ease;
    }

    .clickable {
        cursor: pointer;
        position: relative;
        display: inline-block;
    }

    .clickable::after {
        content: '';
        position: absolute;
        width: 100%;
        height: 2px;
        bottom: -2px;
        left: 0;
        background-color: #007bff;
        visibility: hidden;
        transform: scaleX(0);
        transition: all 0.2s ease-in-out;
    }

    .clickable:hover::after {
        visibility: visible;
        transform: scaleX(1);
    }

    .clickable:hover {
        color: #0056b3;
    }

    .loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(255, 255, 255, 0.8);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
    visibility: hidden;
    opacity: 0;
    transition: visibility 0s, opacity 0.3s linear;
    }

    .loading-overlay.active {
        visibility: visible;
        opacity: 1;
    }

    .spinner {
    width: 50px;
    height: 50px;
    border: 5px solid #f3f3f3;
    border-top: 5px solid #3498db;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    @media (max-width: 768px) {
        .dashboard-grid {
            grid-template-columns: 1fr;
        }

        .summary-cards {
            grid-template-columns: 1fr;
        }
    }

        /* Animasi untuk modal */
        .modal.fade .modal-dialog {
        transition: transform 0.3s ease-out;
        transform: scale(0.8);
    }

    .modal.show .modal-dialog {
        transform: scale(1);
    }

    /* Gaya untuk tombol close pada modal */
    .modal .close {
        position: absolute;
        right: 10px;
        top: 10px;
        transition: all 0.2s ease;
    }

    .modal .close:hover {
        transform: rotate(90deg);
    }
</style>

<div class="dashboard-container">
    <div id="loadingOverlay" class="loading-overlay">
        <div class="spinner"></div>
    </div>
    <header class="dashboard-header">
        <h2 class="welcome-text fade-in">
            Hey {{ session('username') }}, Welcome to Your Dashboard!
            <span class="emoji">👋</span>
        </h2>
    </header>

    <div class="dashboard-grid">
        <section class="data-summary">
            <h2>Data Summary</h2>
            <div class="summary-cards">
                @foreach(['weekly', 'monthly', 'yearly'] as $period)
                    <div class="summary-card">
                        <h3>{{ ucfirst($period) }}</h3>
                        <div class="summary-data">
                            @foreach(['attendance', 'activity', 'patrol', 'officer' ] as $type)
                                <div class="data-item">
                                    <span class="data-label clickable" onclick="showSiteList('{{ $period }}', '{{ $type }}', '{{ ${$period . 'Data'}[$type]['start_date']->toDateString() }}', '{{ ${$period . 'Data'}[$type]['end_date']->toDateString() }}')">
                                        {{ ucfirst($type) }}
                                    </span>
                                    <span class="data-value">{{ ${$period . 'Data'}[$type]['count'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="chart-section">
            <div class="chart-container">
                <h2>Monthly Overview</h2>
                <canvas id="monthlyChart"></canvas>
            </div>
        </section>

        <section class="chart-section">
            <div class="chart-container">
                <h2>Yearly Distribution</h2>
                <canvas id="yearlyChart"></canvas>
            </div>
        </section>
    </div>
</div>

<!-- Site List Modal -->
<div class="modal fade" id="siteListModal" tabindex="-1" role="dialog" aria-labelledby="siteListModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="siteListModalLabel">Site List</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="siteListBody">
                <!-- Site list will be populated here -->
            </div>
        </div>
    </div>
</div>

<!-- Site Detail Modal -->
<div class="modal fade" id="siteDetailModal" tabindex="-1" role="dialog" aria-labelledby="siteDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="siteDetailModalLabel">Site Detail</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="siteDetailBody">
                <!-- Site detail will be populated here -->
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
    function showSiteList(period, dataType, startDate, endDate) {
        const loadingOverlay = document.getElementById('loadingOverlay');
        loadingOverlay.classList.add('active');

        $.ajax({
            url: '/dashboard/site-list',
            method: 'GET',
            data: {
                period: period,
                dataType: dataType,
                startDate: startDate,
                endDate: endDate
            },
            success: function(response) {
                $('#siteListBody').html(response);
                $('#siteListModal').modal('show');
                loadingOverlay.classList.remove('active');
            },
            error: function(xhr, status, error) {
                console.error("An error occurred: " + error);
                alert("Failed to load site list. Please try again.");
                loadingOverlay.classList.remove('active');
            }
        });
    }

    function showSiteDetail(siteId, period, dataType, startDate, endDate) {
        $.ajax({
            url: '/dashboard/site-detail',
            method: 'GET',
            data: {
                siteId: siteId,
                period: period,
                dataType: dataType,
                startDate: startDate,
                endDate: endDate
            },
            success: function(response) {
                $('#siteDetailBody').html(response);
                $('#siteListModal').modal('hide');
                $('#siteDetailModal').modal('show');
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        if (loginSuccessMessage)
            Swal.fire({
                icon: 'success',
                title: 'Login Successful',
                text: loginSuccessMessage,
                showConfirmButton: false,
                timer: 3000, // Adjust the timer as needed
                toast: false,
                position: 'center',
                background: '#f5f5f5',
                color: '#333',
                customClass: {
                    popup: 'custom-popup',
                    title: 'custom-title',
                    text: 'custom-text'
                },
                html: `
                <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; margin: 0;">
                    <div style="font-size: 24px; color: #333;"></div>
                </div>
            `
            });
    });

    document.addEventListener('DOMContentLoaded', function() {
        // Monthly Chart
        var monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
        new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: ['Attendance', 'Activity', 'Patrol', 'Officer'],
                datasets: [{
                    label: 'Monthly Data',
                    data: [
                        {{ $monthlyData['attendance']['count'] }},
                        {{ $monthlyData['activity']['count'] }},
                        {{ $monthlyData['patrol']['count'] }},
                        {{ $monthlyData['officer']['count'] }}
                    ],
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.7)',
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(255, 206, 86, 0.7)',
                        'rgba(75, 192, 192, 0.7)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(75, 192, 192, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Yearly Chart
        var yearlyCtx = document.getElementById('yearlyChart').getContext('2d');
        new Chart(yearlyCtx, {
            type: 'doughnut',
            data: {
                labels: ['Attendance', 'Activity', 'Patrol', 'Officer'],
                datasets: [{
                    data: [
                        {{ $yearlyData['attendance']['count'] }},
                        {{ $yearlyData['activity']['count'] }},
                        {{ $yearlyData['patrol']['count'] }},
                        {{ $yearlyData['officer']['count'] }}
                    ],
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.7)',
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(255, 206, 86, 0.7)',
                        'rgba(75, 192, 192, 0.7)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(75, 192, 192, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            padding: 10
                        }
                    }
                }
            }
        });

        // Tambahkan efek ripple pada item yang dapat diklik
        const clickables = document.querySelectorAll('.clickable');
        clickables.forEach(item => {
            item.addEventListener('mousedown', function(e) {
                const ripple = document.createElement('div');
                ripple.classList.add('ripple');
                this.appendChild(ripple);
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                ripple.style.width = ripple.style.height = `${size}px`;
                ripple.style.left = `${e.clientX - rect.left - size / 2}px`;
                ripple.style.top = `${e.clientY - rect.top - size / 2}px`;
                ripple.classList.add('active');
                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });
    });
</script>
<style>
    .ripple {
        position: absolute;
        border-radius: 50%;
        background: rgba(0, 123, 255, 0.3);
        transform: scale(0);
        animation: ripple 0.6s linear;
        pointer-events: none;
    }

    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
</style>
@endsection