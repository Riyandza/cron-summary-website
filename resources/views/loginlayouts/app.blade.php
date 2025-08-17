<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        body,
        html {
            height: 100%;
            margin: 0;
        }

        .login-container {
            display: flex;
            height: 100vh;
        }

        .login-form {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 2rem;
            background-color: #f8f9fa;
        }


        .login-image {
            width: 70%;
            height: 100%;
            background-size: cover;
            background-position: center;
        }

        .btn-primary {
            background-color: #2196F3;
            /* Warna biru yang lebih cerah dan mencolok */
            box-shadow: 1px 1px 1px rgba(128, 128, 128, 0.2);
            /* Box shadow abu-abu dengan opacity lebih rendah */
            padding: 7px 12px;
            /* Padding kecil agar tombol lebih pendek */
            font-weight: semibold;
            /* Menggunakan font-weight numerik untuk semi-bold */
            font-size: 0.875rem;
            /* Ukuran font lebih kecil */
            margin-top: 10px;
            width: 65px;
            /* Ukuran lebar tombol tetap */
            display: inline-block;
            /* Mencegah tombol melebar */
            border: none;
            /* Menghilangkan border */
            /* Efek transisi untuk hover */
        }

        .btn-primary:hover {
            background-color: #1565c0;
        }

        .form-container {
            max-width: 32rem;
            margin: 0 auto;
        }

        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -12px 24px;
        }

        .form-col {
            width: 100%;
            padding: 0 12px;
            margin-bottom: 24px;
        }

        .form-col:nth-child(2) {
            margin-bottom: 0;
        }

        @media (min-width: 768px) {
            .form-col {
                width: 50%;
            }
        }

        .form-full {
            width: 100%;
            padding: 0 12px;
        }

        .form-label {
            display: block;
            font-weight: 450;
            color: #4a5568;
            font-size: 0.90rem;
            margin-bottom: 13px;
        }

        .form-input {
            display: block;
            width: 300px;
            background-color: transparent;
            /* Menghilangkan background */
            color: #4a5568;
            border: none;
            /* Menghilangkan border */
            border-bottom: 2px solid #e2e8f0;
            /* Underline abu-abu sebelum hover */
            padding: 8px 0;
            line-height: 1.5;
            transition: border-color 0.2s;
        }

        .form-input:hover {
            border-bottom: 2px solid #a0aec0;
            /* Underline abu-abu lebih gelap saat di-hover */
        }

        .form-input:focus {
            border-bottom: 2px solid #007bff;
            /* Underline biru saat di-fokus */
            outline: none;
        }

        .error {
            border-bottom: 2px solid #f56565;
            /* Underline merah untuk error */
        }

        .error-text {
            color: #f56565;
            font-size: 0.75rem;
            font-style: italic;
            margin-top: 8px;
        }

        .helper-text {
            color: #718096;
            font-size: 0.75rem;
            font-style: italic;
            margin-top: 8px;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
</head>

<body>

    @yield('content')

</body>

</html>