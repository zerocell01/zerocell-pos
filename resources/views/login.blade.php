<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login ZeroCell</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
height:100vh;
background: linear-gradient(135deg,#1e3a8a,#1e40af,#2563eb);
display:flex;
align-items:center;
justify-content:center;
font-family: 'Segoe UI', sans-serif;
}

.login-card{
width:380px;
background: rgba(255,255,255,0.12);
backdrop-filter: blur(15px);
border-radius:20px;
padding:35px;
color:white;
box-shadow:0 20px 40px rgba(0,0,0,0.25);
}

.logo{
font-size:26px;
font-weight:600;
text-align:center;
margin-bottom:8px;
}

.subtitle{
text-align:center;
margin-bottom:25px;
opacity:0.8;
font-size:14px;
}

.form-control{
background:rgba(255,255,255,0.15);
border:none;
color:white;
border-radius:10px;
padding:10px;
}

.form-control::placeholder{
color:#e5e7eb;
}

.form-control:focus{
background:rgba(255,255,255,0.2);
color:white;
box-shadow:none;
}

.btn-login{
background: linear-gradient(135deg,#3b82f6,#2563eb);
color:white;
font-weight:600;
border-radius:10px;
padding:10px;
border:none;
transition:0.3s;
}

.btn-login:hover{
opacity:0.9;
}

.footer{
text-align:center;
margin-top:15px;
font-size:13px;
opacity:0.8;
}

</style>

</head>

<body>

<div class="login-card">

<div class="logo">
ZeroCell POS
</div>

<div class="subtitle">
Sistem Kasir & Servis
</div>

<form method="POST" action="/login">
@csrf

<div class="mb-3">
<label>Username / Email</label>
<input type="text" 
name="login" 
class="form-control" 
placeholder="Masukkan username" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" 
name="password" 
class="form-control" 
placeholder="Masukkan password" required>
</div>

<button class="btn btn-login w-100">
Login
</button>

</form>

<div class="footer">
© ZeroCell System
</div>

</div>

</body>
</html>