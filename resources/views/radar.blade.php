@extends('cronsummarylayouts.app')

@section('title', 'Radar')

@section('content')
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">   
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" />
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2c3e50;
            --success-color: #2ecc71;
            --danger-color: #e74c3c;
            --background-color: #ecf0f1;
        }
        body {
            font-family: 'Arial', sans-serif;
            background-color: var(--background-color);
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-y: hidden;
        }
        .white-container {
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin: auto;
            padding: 15px;
            max-width: 1140px;
            width: 95%;
            box-sizing: border-box;
        }
        .radar-container {
            padding: 0;
            max-width: 100%;
        }
        .radar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .radar-title {
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--secondary-color);
            margin: 0;
        }
        .customer-info {
            display: flex;
            gap: 20px;
            font-size: 1rem;
        }
        .customer-stat {
            display: flex;
            align-items: center;
            background-color: #fff;
            padding: 10px 15px;
            border-radius: 25px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .customer-stat:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        .customer-stat i {
            margin-right: 8px;
        }
        #map {
            flex: 1;
            width: 100%;
            border-radius: 10px;
            min-height: 500px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            z-index: 1;
        }
        .custom-marker-icon {
            display: block;
            position: relative;
            width: 40px;
            height: 40px;
        }
        .marker-pin {
            width: 40px;
            height: 40px;
            border-radius: 50% 50% 50% 0;
            position: absolute;
            transform: rotate(-45deg);
            left: 50%;
            top: 50%;
            margin: -20px 0 0 -20px;
            transition: all 0.3s ease;
        }
        .marker-icon {
            width: 30px;
            height: 30px;
            position: absolute;
            background: white;
            border-radius: 50%;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(45deg);
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.2);
        }
        .marker-icon i {
            color: #333;
            font-size: 16px;
        }
        .custom-marker-icon.active .marker-pin {
            background: #2ecc71;
        }
        .custom-marker-icon.inactive .marker-pin {
            background: #95a5a6;
        }
        .custom-marker-icon:hover .marker-pin {
            transform: rotate(-45deg) scale(1.1);
        }
        .custom-popup {
            font-family: 'Arial', sans-serif;
            padding: 10px;
        }
        .custom-popup h3 {
            margin: 0 0 10px;
            color: var(--secondary-color);
        }
        .custom-popup p {
            margin: 5px 0;
            color: #555;
        }
        .view-details-btn {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 20px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-top: 10px;
            font-size: 14px;
        }
        .view-details-btn:hover {
            background-color: #2980b9;
        }
        .custom-popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }
        .custom-popup-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        .custom-popup-card {
            background-color: white;
            padding: 30px;
            border-radius: 15px;
            max-width: 500px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            transform: scale(0.8);
            opacity: 0;
            transition: transform 0.3s ease, opacity 0.3s ease;
            position: relative;
        }
        .custom-popup-overlay.active .custom-popup-card {
            transform: scale(1);
            opacity: 1;
        }
        .custom-popup-close {
            position: absolute;
            top: 15px;
            right: 20px;
            cursor: pointer;
            font-size: 1.5em;
            color: #777;
            transition: color 0.3s ease;
            background: none;
            border: none;
            padding: 0;
        }
        .custom-popup-close:hover {
            color: #333;
        }
        .custom-popup-content h2 {
            color: var(--secondary-color);
            margin-bottom: 20px;
            font-size: 1.8em;
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 10px;
        }

        .custom-popup-content p {
            margin: 10px 0;
            line-height: 1.6;
        }

        .custom-popup-content strong {
            color: var(--secondary-color);
            font-weight: 600;
        }

        .custom-popup-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 20px;
        }

        .custom-popup-grid p {
            margin: 0;
        }

        @media (max-width: 768px) {
            .radar-container {
                padding: 10px;
            }
            .radar-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .customer-info {
                margin-top: 15px;
                flex-wrap: wrap;
            }
            .radar-title {
                font-size: 1.5rem;
                margin-bottom: 10px;
            }
            #map {
                min-height: 300px;
            }
            .custom-marker-icon,
            .marker-pin {
                width: 30px;
                height: 30px;
            }
            .marker-icon {
                width: 22px;
                height: 22px;
            }
            .marker-icon i {
                font-size: 12px;
            }
            .custom-popup-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<div class="white-container">
    <div class="radar-container">
        <div class="radar-header">
            <h2 class="radar-title">Interactive Radar Map</h2>
            <div class="customer-info">
                <div class="customer-stat">
                    <i class="fas fa-user-check" style="color: var(--success-color);"></i>
                    <span>Active: <strong id="activeCustomers">0</strong></span>
                </div>
                <div class="customer-stat">
                    <i class="fas fa-user-times" style="color: var(--danger-color);"></i>
                    <span>Inactive: <strong id="inactiveCustomers">0</strong></span>
                </div>
            </div>
        </div>
        <div id="map"></div>
    </div>
</div>

<div id="customPopupOverlay" class="custom-popup-overlay">
    <div class="custom-popup-card">
        <span class="custom-popup-close">&times;</span>
        <div id="customPopupContent"></div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // important map core code
        var map = L.map('map').setView([-2.5489, 118.0149], 5);

        var OSM = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a target="_blank" href="http://osm.org/copyright">OpenStreetMap</a> contributors'
        });

        var Google = L.tileLayer('http://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
            maxZoom: 22,
            subdomains:['mt0','mt1','mt2','mt3'],
            attribution: '&copy; <a target="_blank" href="https://www.google.com/intl/en-GB_ALL/permissions/geoguidelines/"> Google</a>'
        });

        var baseMap = {
            "OpenStreetMap": OSM,
            "Google Satellite": Google
        };

        OSM.addTo(map);

        var layerControl = L.control.layers(baseMap, null, {position: 'topright'}).addTo(map);

        function createCustomIcon(isActive) {
            return L.divIcon({
                className: `custom-marker-icon ${isActive ? 'active' : 'inactive'}`,
                html: `
                    <div class="marker-pin">
                        <div class="marker-icon">
                            <i class="fas fa-user"></i>
                        </div>
                    </div>
                `,
                iconSize: [40, 40],
                iconAnchor: [20, 40],
                popupAnchor: [0, -40]
            });
        }

        var markers = L.markerClusterGroup();

        var customers = @json($customers);

        customers.forEach(function(customer) {
            var isActive = customer.Customer_Status === 'ACT';
            var marker = L.marker([parseFloat(customer.Lat), parseFloat(customer.Lng)], {
                icon: createCustomIcon(isActive)
            });
            
            var popupContent = `
                <div class="custom-popup">
                    <h3>${customer.cust_name}</h3>
                    <p><strong>Status:</strong> ${isActive ? 'Active' : 'Inactive'}</p>
                    <button class="view-details-btn" onclick="showCustomerDetails('${encodeURIComponent(JSON.stringify(customer))}')">View Details</button>
                </div>
            `;
            
            marker.bindPopup(popupContent);
            markers.addLayer(marker);
        });

        map.addLayer(markers);

        document.getElementById('activeCustomers').textContent = customers.filter(c => c.Customer_Status === 'ACT').length;
        document.getElementById('inactiveCustomers').textContent = customers.filter(c => c.Customer_Status !== 'ACT').length;
    });

    function showCustomerDetails(customerJSON) {
        var customer = JSON.parse(decodeURIComponent(customerJSON));
        var detailsContent = `
            <h2>${customer.cust_name}</h2>
            <div class="custom-popup-grid">
                <p><strong>Status:</strong> ${customer.Customer_Status === 'ACT' ? 'Active' : 'Inactive'}</p>
                <p><strong>Customer ID:</strong> ${customer.Cust_ID}</p>
                <p><strong>Total Sites:</strong> ${customer.total_sites}</p>
                <p><strong>Total Officers:</strong> ${customer.total_officers}</p>
            </div>
            <div class="custom-popup-content">
                <p><strong>Address:</strong> ${customer.address}</p>
                <p><strong>Latitude:</strong> ${customer.Lat}</p>
                <p><strong>Longitude:</strong> ${customer.Lng}</p>
            </div>
        `;
        
        document.getElementById('customPopupContent').innerHTML = detailsContent;
        document.getElementById('customPopupOverlay').classList.add('active');
    }

    document.querySelector('.custom-popup-close').addEventListener('click', function() {
        document.getElementById('customPopupOverlay').classList.remove('active');
    });

    document.getElementById('customPopupOverlay').addEventListener('click', function (e) {
        if (e.target === this) {
            this.classList.remove('active');
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && document.getElementById('customPopupOverlay').classList.contains('active')) {
            document.getElementById('customPopupOverlay').classList.remove('active');
        }
    });

    // Prevent scrolling on the map when popup is open
    document.getElementById('customPopupOverlay').addEventListener('wheel', function(e) {
        e.preventDefault();
    });

        // Add smooth scrolling to the popup content
        document.querySelector('.custom-popup-card').addEventListener('wheel', function(e) {
        e.preventDefault();
        var delta = e.deltaY;
        this.scrollTop += delta;
    });
</script>
@endsection