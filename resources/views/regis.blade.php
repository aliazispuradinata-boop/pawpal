<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru</title>
    <link rel="stylesheet" href="{{ asset('css/regis.css') }}"/>
</head>
<body>
    @if(session('success'))
        <script>
            alert("{{ session('success') }}");
        </script>
    @endif

    <?php
    if($errors->any())
      {
        echo '<script>';
        echo 'let errorMsg = "";';
        foreach($errors->all() as $error)
          {
            echo 'errorMsg += "'.$error.'\\n";';
          }
        echo 'alert(errorMsg);';
        echo '</script>';
      }
    ?>

    <div class="container">
        <div class="login-box">
            <h2>Daftar Akun baru</h2>
            <form action="{{ route('regis.submit') }}" method="POST">
                @csrf
                <input type="text" name="nama_lengkap" placeholder="Nama lengkap" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Register</button>
            </form>
            <div style="margin-top:18px; text-align:center;">Sudah punya akun? <a href="{{ route('login') }}" style="color:#334891; font-weight:bold;">Login</a></div>
        </div>
    </div>
</body>
</html>