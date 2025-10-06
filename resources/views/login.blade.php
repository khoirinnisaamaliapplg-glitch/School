<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SMK YPC Tasikmalaya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: url('assets/image/banner.jpg') no-repeat center center fixed;
            background-size: cover;
        }

        .overlay {
            background: rgba(0,0,0,0.5);
            position: absolute;
            inset: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 400px;
            color: #fff;

            /* Animasi */
            opacity: 0;
            transform: translateY(30px);
            animation: fadeSlideUp 1s ease forwards;
        }

        @keyframes fadeSlideUp {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        .login-card img {
            width: 90px;
            height: auto;
            margin-bottom: 1rem;
            animation: fadeSlideUp 1s ease 0.3s forwards;
            opacity: 0;
        }

        .login-card button {
            background-color: rgba(29,53,150,0.85);
            color: #fff;
            border: none;
            transition: all 0.3s ease;
        }

        .login-card button:hover {
            background-color: rgba(29,53,150,1);
            transform: scale(1.03);
        }

        input {
            background: rgba(255,255,255,0.3);
            color: #fff;
            border: none;
            transition: all 0.3s ease;
        }

        input::placeholder {
            color: #f0f0f0;
        }

        input:focus {
            border-color: #1d3596;
            box-shadow: 0 0 0 0.2rem rgba(29,53,150,0.25);
            background: rgba(255,255,255,0.4);
            color: #fff;
        }

        label, .form-check-label {
            color: #fff;
        }

        /* Responsiveness */
        @media (max-width: 576px) {
            .login-card {
                padding: 20px;
                max-width: 90%;
            }
            .login-card img {
                width: 70px;
            }
            h4 { font-size: 1.2rem; }
            p { font-size: 0.9rem; }
        }
    </style>
</head>
<body>
    <div class="overlay">
        <div class="login-card text-center">
            <img src="assets/image/logo4.png" alt="Logo Sekolah">
            <h4 class="fw-bold mb-1">SMK YPC Tasikmalaya</h4>
            <p class="text-light mb-4">Masuk untuk melanjutkan</p>

            <!-- Form Login -->
            <form action="{{ route('login.process') }}" method="POST">
                @csrf
                <div class="mb-3 text-start">
                    <label for="username" class="form-label fw-semibold">Username</label>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan Username" required>
                </div>

                <div class="mb-3 text-start">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan Password" required>
                </div>

                <div class="mb-3 form-check text-start">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>

                <button type="submit" class="btn w-100 fw-semibold">
                    Masuk
                </button>
            </form>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
