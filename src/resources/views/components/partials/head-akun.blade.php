<head>
    <meta charset="utf-8">
    <title>Koze Kost Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <meta name="description" content="Koze Kost Management">
    <meta name="author" content="Koze Management">
    <link rel="shortcut icon" href="{{ asset('front/assets/favicon.jpg') }}" type="image/x-icon">
    <link rel="icon" href="{{ asset('front/assets/favicon.jpg') }}" type="image/x-icon">

    <!-- # Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- # CSS Plugins -->
    <link rel="stylesheet" href="{{ asset('front/plugins/slick/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('front/plugins/font-awesome/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('front/plugins/font-awesome/brands.css') }}">
    <link rel="stylesheet" href="{{ asset('front/plugins/font-awesome/solid.css') }}">

    <!-- # Main Style Sheet -->
    <link rel="stylesheet" href="{{ asset('front/css/style.css') }}">
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>

    <style>
        /* Supaya tombol login/daftar terlihat */
        header.navigation .btn-outline-light {
            color: #3e9a32 !important;
            /* teks hitam */
            border-color: #3e9a32 !important;
            /* border hitam */
        }

        header.navigation .btn-outline-light:hover {
            background-color: #3e9a32 !important;
            /* hover background hitam */
            color: #fff !important;
            /* teks putih saat hover */
        }

        .nav-akun span {
            background: linear-gradient(270deg, #ff0000, #eda9a9, #fcfcfc);
            background-size: 400% 400%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
            font-size: 1rem;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.4);
            letter-spacing: 0.5px;
            font-family: 'Rubik', sans-serif;
            animation: gradientMove 5s ease infinite;
        }

        .halo-text {
            display: inline-block;
            background: linear-gradient(270deg, #ff0000, #eda9a9, #ffffff);
            background-size: 400% 400%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 800;
            font-size: 1rem;
            font-family: 'Rubik', sans-serif;
            animation: gradientMove 4s ease infinite;
            text-shadow: 0 0 8px rgba(0, 0, 0, 0.6);
        }

        @keyframes gradientMove {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }
    </style>
</head>
