
<!DOCTYPE html>
<html lang="id">
<head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login Penitipan</title>
        <link rel="stylesheet" href="{{ asset('css/login.css') }}">
        <style>
            .splashscreen {
                position: fixed;
                top: 0; left: 0; right: 0; bottom: 0;
                background: linear-gradient(135deg, #A855F7 0%, #F472B6 100%);
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                z-index: 9999;
                animation: fadeIn 1.2s;
            }
            .splash-logo {
                width: 120px;
                height: 120px;
                border-radius: 50%;
                background: #fff;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 8px 32px rgba(0,0,0,0.12);
                margin-bottom: 32px;
                animation: bounce 1.2s;
            }
            .splash-logo img {
                width: 90px;
                height: 90px;
                object-fit: contain;
            }
            .splash-title {
                font-size: 2.2rem;
                font-weight: bold;
                color: #fff;
                letter-spacing: 2px;
                margin-bottom: 12px;
                animation: fadeInText 1.5s;
            }
            .splash-loading {
                font-size: 1.1rem;
                color: #fff;
                opacity: 0.8;
                margin-top: 18px;
                animation: fadeInText 2s;
            }
            @keyframes fadeIn {
                from { opacity: 0; }
                to { opacity: 1; }
            }
            @keyframes fadeInText {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            @keyframes bounce {
                0%, 100% { transform: translateY(0); }
                50% { transform: translateY(-30px); }
            }
        </style>
</head>
<body>
            <div id="splashscreen" class="splashscreen">
                        <div class="splash-logo" style="position:relative;">
                            <img src="{{ asset('asset/logo.jpg') }}" alt="PawPal Logo">
                        </div>
                        <div class="splash-title">PawPal</div>
                <!-- splash-title dihilangkan, hanya animasi MEOWW! -->
                <div class="splash-loading">Memuat aplikasi...</div>
            </div>
            <div id="login-content" style="display:none;">
                @if(session('success'))
                        <script>
                                alert("{{ session('success') }}");
                        </script>
                @endif
                @if($errors->any())
                        <div style="color:red; text-align:center;">
                                {{ $errors->first() }}
                        </div>
                @endif
                <style>
                    body, html {
                        height: 100vh;
                        margin: 0;
                        padding: 0;
                    }
                    .login-bg {
                        position: fixed;
                        top: 0; left: 0; right: 0; bottom: 0;
                        width: 100vw; height: 100vh;
                        object-fit: cover;
                        z-index: 0;
                    }
                    .login-box {
                        position: relative;
                        z-index: 1;
                        background: rgba(255,255,255,0.7);
                        border-radius: 40px;
                        box-shadow: 0 8px 32px rgba(0,0,0,0.12);
                        padding: 40px 32px 32px 32px;
                        width: 400px;
                        max-width: 90vw;
                        margin: auto;
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                    }
                    .login-type {
                        display: flex;
                        justify-content: center;
                        gap: 20px;
                        margin-bottom: 20px;
                        width: 100%;
                    }
                    .login-type label {
                        display: flex;
                        align-items: center;
                        gap: 8px;
                        font-size: 1rem;
                        color: #333;
                        cursor: pointer;
                    }
                    .login-type input[type="radio"] {
                        margin: 0;
                    }
                    .login-title {
                        font-size: 2.2rem;
                        font-weight: bold;
                        color: #222;
                        margin-bottom: 28px;
                        text-align: center;
                    }
                    .login-input {
                        width: 100%;
                        padding: 14px 18px;
                        margin-bottom: 22px;
                        border-radius: 20px;
                        border: none;
                        font-size: 1.1rem;
                        background: #f3f3f3;
                        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
                    }
                    .login-btn {
                        width: 100%;
                        background: #334891;
                        color: white;
                        border: none;
                        border-radius: 20px;
                        padding: 16px;
                        font-weight: bold;
                        font-size: 1.1rem;
                        margin-bottom: 18px;
                        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
                        cursor: pointer;
                    }
                    .login-box a {
                        color: #334891;
                        font-weight: bold;
                        text-decoration: none;
                    }
                    .login-box a:hover {
                        text-decoration: underline;
                    }
                    .login-box .register-link {
                        margin-top: 8px;
                        font-size: 1.1rem;
                    }
                </style>
                    <div class="login-box">
                        <div class="login-title">Login Terlebih Dahulu</div>
                        <form action="{{ route('login') }}" method="POST" style="width:100%;">
                            @csrf
                            <input type="text" name="username" placeholder="Email/Username" required class="login-input">
                            <input type="password" name="password" placeholder="Password" required class="login-input">
                            <button type="submit" class="login-btn">Login</button>
                        </form>
                        <div class="register-link">Belum Punya Akun?<br><a href="{{ route('regis') }}">Register</a></div>
                    </div>
                </div>
            </div>
            <script>
                // Animasi MEOWW!
                                                        // Tidak ada animasi, tulisan MEOWW! diam di bawah logo
                // Splashscreen hilang dan login muncul
                setTimeout(function() {
                    document.getElementById('splashscreen').style.display = 'none';
                    document.getElementById('login-content').style.display = 'block';
                }, 2200);
            </script>
</body>
</html>
