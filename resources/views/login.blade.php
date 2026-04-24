<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login ZeroCell</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>

body {
    height: 100vh;
    margin: 0;
    font-family: 'Outfit', sans-serif;
    background: #0f172a;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    position: relative;
}

/* Background animated glowing orbs */
.orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    z-index: 0;
    opacity: 0.5;
    animation: float 10s infinite alternate ease-in-out;
}
.orb-1 {
    width: 400px;
    height: 400px;
    background: #3b82f6;
    top: -10%;
    left: -10%;
    animation-delay: 0s;
}
.orb-2 {
    width: 300px;
    height: 300px;
    background: #8b5cf6;
    bottom: -10%;
    right: -5%;
    animation-delay: -5s;
}

@keyframes float {
    0% { transform: translate(0, 0) scale(1); }
    100% { transform: translate(30px, 50px) scale(1.1); }
}

.login-wrapper {
    position: relative;
    z-index: 10;
    width: 100%;
    max-width: 420px;
    padding: 20px;
}

.login-card {
    background: rgba(30, 41, 59, 0.7);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 24px;
    padding: 45px 40px;
    color: white;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
}

.logo-icon {
    width: 65px;
    height: 65px;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
    margin: 0 auto 20px auto;
    box-shadow: 0 10px 20px rgba(59, 130, 246, 0.3);
}

.logo-text {
    font-size: 28px;
    font-weight: 700;
    text-align: center;
    margin-bottom: 5px;
    letter-spacing: -0.5px;
}

.subtitle {
    text-align: center;
    margin-bottom: 35px;
    color: #94a3b8;
    font-size: 15px;
    font-weight: 300;
}

.input-group-custom {
    position: relative;
    margin-bottom: 25px;
}

.input-group-custom i {
    position: absolute;
    left: 18px;
    top: 50%;
    transform: translateY(-50%);
    color: #64748b;
    font-size: 18px;
    transition: 0.3s;
}

.form-control {
    background: rgba(15, 23, 42, 0.6);
    border: 1px solid rgba(255, 255, 255, 0.05);
    color: white;
    border-radius: 12px;
    padding: 15px 15px 15px 50px;
    font-size: 15px;
    transition: 0.3s;
}

.form-control::placeholder {
    color: #64748b;
}

.form-control:focus {
    background: rgba(15, 23, 42, 0.8);
    color: white;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
    border-color: #3b82f6;
}

.input-group-custom:focus-within i {
    color: #3b82f6;
}

.btn-login {
    background: linear-gradient(135deg, #3b82f6, #6366f1);
    color: white;
    font-weight: 600;
    font-size: 16px;
    border-radius: 12px;
    padding: 15px;
    border: none;
    transition: 0.3s;
    letter-spacing: 0.5px;
    margin-top: 10px;
    box-shadow: 0 10px 20px -5px rgba(59, 130, 246, 0.4);
}

.btn-login:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 25px -5px rgba(59, 130, 246, 0.5);
    color: white;
}

.btn-login:active {
    transform: translateY(1px);
}

.footer {
    text-align: center;
    margin-top: 30px;
    font-size: 13px;
    color: #64748b;
}

</style>

</head>

<body>

<div class="orb orb-1"></div>
<div class="orb orb-2"></div>

<div class="login-wrapper">
    <div class="login-card">
        
        <div class="logo-icon">
            <i class="bi bi-phone-vibrate text-white"></i>
        </div>
        
        <div class="logo-text">ZeroCell POS</div>
        <div class="subtitle">Sistem Kasir & Servis Modern</div>
        
        <form method="POST" action="/login">
            @csrf
            
            <div class="input-group-custom">
                <i class="bi bi-person"></i>
                <input type="text" name="login" class="form-control" placeholder="Username / Email" required>
            </div>
            
            <div class="input-group-custom">
                <i class="bi bi-shield-lock"></i>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            
            <button class="btn btn-login w-100">
                Sign In
            </button>
            
        </form>
        
        <div class="footer">
            © 2026 ZeroCell System
        </div>
        
    </div>
</div>

</body>
</html>