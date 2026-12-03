<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- Font Roboto -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">


    <style>
        * {
            box-sizing: border-box;
            font-family: 'Roboto', sans-serif;
        }

        body {
            margin: 0;
            padding: 0;
            background: url('/image/bg-login.png') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            min-height: 100vh;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            display: flex;
            background: white;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            border-radius: 16px;
            overflow: hidden;
            max-width: 900px;
            width: 100%;
        }

        .illustration {
            flex: 1;
            background: none;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
            animation: float 3s ease-in-out infinite;
        }

        .illustration img {
            width: 100%;
            max-width: 400px;
            height: auto;
        }

        .form-section {
            flex: 1;
            padding: 40px 30px;
        }

        .form-section h4 {
            color: #4154f1;
            font-size: 24px;
            margin-bottom: 25px;
            font-weight: 700;
            text-align: center;
        }

        .login-title {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 25px;
        }

        .login-title .logo {
            height: 20px;
            width: auto;
        }


        .form-group {
            margin-bottom: 18px;
        }

        label {
            font-weight: 500;
            display: block;
            margin-bottom: 6px;
        }

        input,
        select {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        button {
            width: 100%;
            background-color: #4154f1;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background-color: #2e40c9;
        }

        .error-message {
            background-color: #ffd6d6;
            color: #a94442;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
            text-align: center;
            animation: shake 0.3s ease-in-out;
        }

        .fade-in {
            opacity: 0;
            animation: fadeIn 0.5s ease-in-out forwards;
        }

        .form-group.password-group {
            position: relative;
        }

        .form-group.password-group input {
            padding-right: 42px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 14px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #888;
            font-size: 1.1rem;
            transition: color 0.2s ease-in-out;
        }

        .toggle-password:hover {
            color: #4154f1;
            /* Warna primer saat hover */
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
            }
        }


        @keyframes shake {
            0% {
                transform: translateX(0);
            }

            20% {
                transform: translateX(-5px);
            }

            40% {
                transform: translateX(5px);
            }

            60% {
                transform: translateX(-5px);
            }

            80% {
                transform: translateX(5px);
            }

            100% {
                transform: translateX(0);
            }
        }

        @keyframes float {
            0% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }

            100% {
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
            }

            .illustration {
                display: none;
            }

            .form-section {
                padding: 30px 20px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container fade-in">

        <!-- KIRI: Ilustrasi -->
        <div class="illustration">
            <img src="/image/sign-in.svg" alt="Ilustrasi Login">
        </div>

        <!-- KANAN: Form Login -->
        <div class="form-section">

            <div class="login-title">
                <img src="{{ asset('image/logo.png') }}" alt="Logo" class="logo">
                <h4>Form Login</h4>
            </div>

            @if (session('msg'))
                <div class="error-message">
                    {{ session('msg') }}
                </div>
            @endif

            <form method="POST" action="{{ route('auth.verify') }}">
                @csrf
                <div class="form-group">
                    <input type="text" placeholder="Username" name="identifier" id="identifier" required>
                </div>

                <div class="form-group password-group">
                    <input type="password" placeholder="Password" name="password" id="password" class="form-control"
                        required>
                    <span class="toggle-password" onclick="togglePassword()">
                        <i class="bi bi-eye-slash" id="eyeIcon"></i>
                    </span>
                </div>

                <div class="form-group">
                    <select name="role" id="role" required>
                        <option value="" disabled selected>--pilih role--</option>
                        <option value="admin">Admin</option>
                        <option value="mahasiswa">Mahasiswa</option>
                        <option value="dospem">Dosen</option>
                        <option value="akademik">Akademik</option>
                        <option value="perpustakaan">Perpustakaan</option>
                    </select>
                </div>

                <button type="submit">Login</button>
            </form>
        </div>

    </div>
    <script>
        function togglePassword() {
            const input = document.getElementById("password");
            const icon = document.getElementById("eyeIcon");

            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("bi-eye-slash");
                icon.classList.add("bi-eye");
            } else {
                input.type = "password";
                icon.classList.remove("bi-eye");
                icon.classList.add("bi-eye-slash");
            }
        }
    </script>

</body>

</html>
