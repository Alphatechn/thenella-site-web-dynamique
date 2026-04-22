<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin — THENELLA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
    *{margin:0;padding:0;box-sizing:border-box}
    body{font-family:'Poppins',sans-serif;background:linear-gradient(135deg,#2C1810 0%,#8B4513 50%,#DAA520 100%);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
    .login-card{background:#fff;border-radius:20px;padding:48px 44px;width:100%;max-width:420px;box-shadow:0 20px 60px rgba(0,0,0,.3)}
    .login-logo{text-align:center;margin-bottom:32px}
    .login-logo h1{font-family:'Playfair Display',serif;font-size:2rem;color:#8B4513}
    .login-logo h1 span{color:#DAA520}
    .login-logo p{font-size:.82rem;color:#999;margin-top:4px;letter-spacing:.5px;text-transform:uppercase}
    .form-group{margin-bottom:20px}
    .form-group label{display:block;margin-bottom:6px;font-size:.88rem;font-weight:500;color:#2C1810}
    .input-wrapper{position:relative}
    .input-wrapper i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#aaa;font-size:.9rem}
    .form-group input{width:100%;padding:12px 14px 12px 40px;border:1.5px solid #e0d0c0;border-radius:10px;font-family:'Poppins',sans-serif;font-size:.92rem;transition:.2s;background:#faf8f5}
    .form-group input:focus{outline:none;border-color:#8B4513;background:#fff;box-shadow:0 0 0 3px rgba(139,69,19,.12)}
    .remember{display:flex;align-items:center;gap:8px;font-size:.85rem;color:#666;margin-bottom:24px;cursor:pointer}
    .remember input{width:auto;padding:0}
    .error-list{background:#fef3f2;border:1px solid #f5c6cb;border-radius:8px;padding:12px 16px;margin-bottom:20px;color:#721c24;font-size:.85rem}
    .btn-login{width:100%;background:linear-gradient(135deg,#8B4513,#DAA520);color:#fff;border:none;padding:13px;border-radius:10px;font-family:'Poppins',sans-serif;font-size:1rem;font-weight:600;cursor:pointer;transition:.2s;letter-spacing:.3px}
    .btn-login:hover{opacity:.92;transform:translateY(-1px)}
    .back-link{text-align:center;margin-top:20px}
    .back-link a{color:#8B4513;text-decoration:none;font-size:.85rem}
    .back-link a:hover{text-decoration:underline}
    </style>
</head>
<body>
<div class="login-card">
    <div class="login-logo">
        <h1>THEN<span>ELLA</span></h1>
        <p>Administration</p>
    </div>

    @if($errors->any())
    <div class="error-list">
        <i class="fas fa-exclamation-circle"></i>
        @foreach($errors->all() as $error)
        <div>{{ $error }}</div>
        @endforeach
    </div>
    @endif

    <form action="{{ route('admin.login.post') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Adresse email</label>
            <div class="input-wrapper">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@thenella.com">
            </div>
        </div>
        <div class="form-group">
            <label>Mot de passe</label>
            <div class="input-wrapper">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" required placeholder="••••••••">
            </div>
        </div>
        <label class="remember">
            <input type="checkbox" name="remember"> Se souvenir de moi
        </label>
        <button type="submit" class="btn-login">Se connecter</button>
    </form>

    <div class="back-link">
        <a href="{{ route('home') }}"><i class="fas fa-arrow-left"></i> Retour au site</a>
    </div>
</div>
</body>
</html>
