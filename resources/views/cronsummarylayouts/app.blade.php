<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Website')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body>
    <div class="navbar">
        <div class="navbar-brand">Cron Summary Website</div>
        <div class="user-icon" id="userDropdown">
            <i class="fas fa-user"></i>
            <span id="userName"></span>
            <i class="fas fa-angle-down"></i>
            <div class="dropdowns"> 
                <a href="#" id="logoutButton">Logout</a>
            </div>
        </div>
    </div>

    <div class="sidebar">
        <ul>
            <li><a href="{{ route('dashboard') }}"><i class="sidebar-icon fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="{{ route('radar') }}"><i class="sidebar-icon fas fa-broadcast-tower"></i> Radar</a></li>
            <li><a href="{{ route('users.index') }}"><i class="sidebar-icon fas fa-user"></i> User</a></li>
            <li class="dropdowns">
                <a href="#" class="dropdown-toggle">
                    <i class="sidebar-icon fas fa-users"></i> Data
                    <i class="fas fa-chevron-right"></i>
                </a>
                <ul class="submenu">
                    <li><a href="{{ route('data.attendance') }}"><i class="sidebar-icon fas fa-clock"></i> Data Attendance</a></li>
                    <li><a href="{{ route('data.activity') }}"><i class="sidebar-icon fas fa-running"></i> Data Activity</a></li>
                    <li><a href="{{ route('data.patrol') }}"><i class="sidebar-icon fas fa-shield-alt"></i> Data Patrol</a></li>
                </ul>
            </li>
        </ul>
    </div>

    <div class="content">
        @yield('content')
    </div>
    <!-- Menambahkan data attributes pada elemen HTML -->
    <div id="notifications" data-login-success="{{ session('login_success') }}"></div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var notificationsElement = document.getElementById('notifications');
            var loginSuccess = notificationsElement.getAttribute('data-login-success');

            if (loginSuccess) {
                Swal.fire({
                    icon: 'success',
                    title: 'Selamat Datang!',
                    text: loginSuccess,
                });
            }
        });
    </script>


    <script>
        // Function to fetch user profile
        function fetchUserProfile() {
            const token = localStorage.getItem('token');
            console.log('Fetching profile with token:', token); // Untuk debugging

            if (!token) {
                console.log('No token found, redirecting to login');
                window.location.href = "{{ route('login') }}";
                return;
            }

            fetch('/api/profile', {
                    method: 'GET',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    console.log('Profile response status:', response.status);
                    if (response.status === 401) {
                        throw new Error('Unauthorized');
                    }
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Profile data:', data);
                    if (data && data.status === 'success') {
                        document.getElementById('userName').textContent = data.user.FullName;
                    } else {
                        throw new Error('Invalid response');
                    }
                })
                .catch(error => {
                    console.error('Error fetching profile:', error);
                    if (error.message === 'Unauthorized') {
                        console.log('Token expired, attempting to refresh');
                        return refreshToken().then(fetchUserProfile);
                    } else {
                        console.error('Unhandled error:', error);
                        alert('Terjadi kesalahan saat memuat data profil. Anda akan dialihkan ke halaman login.');
                        localStorage.removeItem('token');
                        window.location.href = "{{ route('login') }}";
                    }
                });
        }

        // Handle Refresh Token
        function refreshToken() {
            return fetch('/api/refresh', {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${localStorage.getItem('token')}`,
                        'Accept': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        localStorage.setItem('token', data.authorization.token); // Simpan token yang baru
                        return data.authorization.token;
                    } else {
                        throw new Error('Refresh failed');
                    }
                })
                .catch(error => {
                    console.error('Error refreshing token:', error);
                    alert('Anda akan diarahkan kembali ke login');
                    localStorage.removeItem('token');
                    window.location.href = "{{ route('login') }}";
                    throw error;
                });
        }

        // Handle dropdown toggle on click
        document.getElementById('userDropdown').addEventListener('click', function(event) {
            event.stopPropagation(); // Prevent event from propagating to the document
            this.classList.toggle('active');
        });

        // Handle Log Out
        document.addEventListener("DOMContentLoaded", function() {
            const logoutButton = document.getElementById("logoutButton");

            if (logoutButton) {
                logoutButton.addEventListener("click", function(event) {
                    event.preventDefault();

                    // Show confirmation before logout
                    // if (confirm("Apakah Anda yakin ingin logout?")) {
                    handleLogout();
                    // }
                });
            }
        });

        function handleLogout() {
            fetch('/api/logout', {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${localStorage.getItem('token')}`,
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        // alert(data.message);
                        localStorage.removeItem('token');   
                        window.location.href = "{{ route('login') }}";
                    }
                    // popup logout gagal
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }

        // Close dropdown if clicked outside
        document.addEventListener('click', function(event) {
            const dropdown = document.querySelector('.user-icon');
            if (!dropdown.contains(event.target)) {
                dropdown.classList.remove('active');
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const dropdownToggle = document.querySelector('.sidebar .dropdowns > a');
            dropdownToggle.addEventListener('click', function(e) {
                e.preventDefault();
                this.parentNode.classList.toggle('active');
            });
        });

        // Inactivity Timeout
        function inactivityTime() {
            let time;
            const maxInactivityTime = 20 * 60 * 1000; // 10 minutes in milliseconds

            function resetTimer() {
                clearTimeout(time);
                time = setTimeout(() => {
                    alert('Anda tidak aktif selama 20 menit, Anda akan di-logout.');
                    window.location.href = "{{ route('login') }}";
                }, maxInactivityTime);
            }

            window.onload = resetTimer;
            document.onmousemove = resetTimer;
            document.onscroll = resetTimer;
            document.onclick = resetTimer;
            document.onkeypress = resetTimer; // Additional activity tracking
        }

        inactivityTime();
        fetchUserProfile(); // Fetch user profile on page load
    </script>

</body>

</html>