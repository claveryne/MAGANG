<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Titillium+Web:ital,wght@0,200;0,300;0,400;0,600;0,700;0,900;1,200;1,300;1,400;1,600;1,700&display=swap');

        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            font-family: 'Titillium Web', sans-serif;
        }

        .bg-video {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            z-index: -1;
        }

        .navbar {
            background: transparent;
            box-shadow: none;
            z-index: 10;
        }

        .navbar-brand img {
            height: 50px;
            padding: 10px;
            padding: 15px;
        }

        .content {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            z-index: 5;
        }

        .content h1 {
            font-size: 200px;
            font-weight: 800;
            margin: 0;
        }

        .content p {
            font-size: 24px;
            font-weight: 400;
            margin-top: 10px;
        }

        .btn {
            margin-top: 30px;
            padding: 10px 20px;
            border: 2px solid white;
            border-radius: 20px;
            background: transparent;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover {
            background: white;
            color: black;
        }
    </style>
</head>
<body>
    <video autoplay muted loop class="bg-video">
        <source src="{{ asset('images/home.mp4') }}" type="video/mp4">
        Your browser does not support the video tag.
    </video>

    <header>
        <nav class="navbar fixed-top navbar-expand-lg">
            <div class="container-fluid">
                <a class="navbar-brand">
                    <img src="{{ asset('images/2025-logo-white.webp') }}" alt="Logo">
                </a>
            </div>
        </nav>
    </header>

    <main class="content">
        <h1 style="font-weight: bold;">Halo!</h1>
        <p>Selamat datang di Sistem Informasi</p>
        <h4>Aset dan Karyawan</h4>
        <a href="{{ route('login') }}" class="btn">KLIK UNTUK MELANJUTKAN</a>
    </main>

</body>
</html>
