<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet"/>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Titillium+Web:ital,wght@0,200;0,300;0,400;0,600;0,700;0,900;1,200;1,300;1,400;1,600;1,700&display=swap');

        body {
            margin: 0;
            padding: 0;
            font-family: 'Titillium Web', sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #BE1E2D, #255188);
            animation: gradientMove 15s ease infinite;
            background-size: 400% 400%;
            background-position: 0% 50%;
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

        .login-container {
            display: flex;
            width: 800px;
            background-color: #255188;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .login-left {
            flex: 2;
            background-color: #255188;
            padding: 40px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            border-top-left-radius: 20px;
            border-bottom-left-radius: 20px;
        }

        .login-left h2 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 20px;
            margin-top: 20px;
        }

        .login-left p {
            font-size: 14px;
            margin-bottom: 40px;
        }

        .btn-google {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: white;
            color: black;
            font-weight: 600;
            border: none;
            border-radius: 50px;
            padding: 12px;
            margin-bottom: 25px;
            cursor: pointer;
            transition: 0.3s;
            text-decoration: none;
        }

        .btn-google:hover {
            background: #f0f0f0;
        }

        .login-right {
            flex: 1;
            background: rgba(255, 255, 255, 0.6);
            border-top-right-radius: 20px;
            border-bottom-right-radius: 20px;
            border-top-left-radius: 80px;
            border-bottom-left-radius: 80px;
        }

        .fa-google {
            background: conic-gradient(from -45deg, #ea4335 110deg, #4285f4 90deg 180deg, #34a853 180deg 270deg, #fbbc05 270deg) 73% 55%/150% 150% no-repeat;
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-left">
            <img src="{{ asset('images/2025-logo-white.webp') }}" alt="Logo" style="max-height: 29px; max-width: 150px; margin-bottom: 30px; margin-top: 10px;">
            <h2>Login</h2>
            <p>Silahkan login menggunakan email Fourtrezz sebelum melanjutkan.</p>

            <a href="{{ route('google.login') }}" class="btn-google">
                <i class="fa-brands fa-google"></i>
                Sign in with Google
            </a>

        </div>
        <div class="login-right"></div>
    </div>
    
    <script>
    function togglePassword() {
        const passwordField = document.getElementById("password");
        const toggleIcon = document.getElementById("toggleIcon");

        if (passwordField.type === "password") {
            passwordField.type = "text";
            toggleIcon.classList.remove("fa-eye");
            toggleIcon.classList.add("fa-eye-slash");
        } else {
            passwordField.type = "password";
            toggleIcon.classList.remove("fa-eye-slash");
            toggleIcon.classList.add("fa-eye");
        }
    }
    </script>
</body>
</html>