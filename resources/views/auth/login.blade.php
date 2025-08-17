@extends('loginlayouts.app')

@section('title', 'Login')

@section('content')
<div class="login-container d-flex">
    <div class="login-form w-50 p-5">
        <h2 class="text-center mb-4">Login</h2>

        <form id="loginForm">
            @csrf
            <div class="form-container">
                <div class="form-row">
                    <div class="form-full">
                        <label class="form-label" for="username">Username</label>
                        <input class="form-input" id="username" type="text" name="username" writingsuggestions="true">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-full">
                        <label class="form-label" for="password">Password</label>
                        <input class="form-input" id="password" type="password" name="password"  writingsuggestions="true">
                    </div>
                </div>

                <div class="d-grid">
                    <button type="button" class="btn btn-primary" onclick="handleLogin()">Login</button>
                </div>
            </div>
        </form>
    </div>
    <div class="login-image w-50" style="background-image: url('https://images.pexels.com/photos/1563256/pexels-photo-1563256.jpeg?cs=srgb&dl=pexels-rickyrecap-1563256.jpg&fm=jpg');"></div>
</div>

<script>
    function handleLogin() {
        const form = document.getElementById('loginForm');
        const formData = new FormData(form);

        fetch("{{ route('login.post') }}", {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    localStorage.setItem('token', data.authorization.token);
                    console.log('Token saved:', data.authorization.token); // Untuk debugging

                    // Redirect ke dashboard
                    window.location.href = "{{ route('dashboard') }}";
                } else {
                    // Menampilkan notifikasi SweetAlert saat login gagal
                    Swal.fire({
                        icon: 'error',
                        title: 'Login Gagal',
                        text: data.message || 'Terjadi kesalahan saat login.',
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                // Menampilkan notifikasi SweetAlert saat terjadi error
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan',
                    text: 'Terjadi kesalahan saat melakukan login.',
                });
            });
    }
</script>

@endsection