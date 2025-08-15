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
