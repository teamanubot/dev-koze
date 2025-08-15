<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>@yield('title', 'Koze Kost Management')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('front/assets/favicon.jpg') }}" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,100,300,700" rel="stylesheet" />
    <link href="{{ asset('front/css/styles.css') }}" rel="stylesheet" />
    <style>
        .platform-image {
            max-height: 200px;
            width: auto;
            object-fit: contain;
        }

        .platform-item {
            min-height: 100%;
        }

        .carousel .carousel-item img {
            width: 100%;
            height: 280px;
            object-fit: contain;
            /* Tampilkan seluruh gambar tanpa crop */
            background-color: #f8f8f8;
            /* agar tidak terlihat kosong jika ada ruang */
        }

        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            background-color: white;
            border-radius: 50%;
            padding: 10px;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.2);
            background-size: 50% 50%;
            background-repeat: no-repeat;
            background-position: center;
        }

        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: white;
            border-radius: 50%;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.25);
            font-size: 20px;
            color: black;
        }

        .carousel-control-prev,
        .carousel-control-next {
            width: 50px;
            height: 50px;
            top: 50%;
            transform: translateY(-50%);
            opacity: 1;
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
