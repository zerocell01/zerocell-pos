<!DOCTYPE html>
<html>
<head>
<title>ZeroCell POS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<script>
if(localStorage.getItem("theme") === "dark"){
document.documentElement.classList.add("dark-mode");
}
</script>

<style>

/* SweetAlert Backup Dark Mode */

.dark-mode .swal2-title{
color:#000 !important;
}

.dark-mode .swal2-html-container{
color:#000 !important;
}

body{
background:#f5f6fa;
transition:0.3s;
}

/* ================= DARK MODE ================= */

.dark-mode body{
background:#1e293b;
}

/* Card lebih terlihat */

/* ================= DARK MODE CARD ================= */

/* hanya shadow, jangan ubah background */


.dark-mode .card,
.dark-mode .card-modern{

border:1px solid rgba(255,255,255,0.05);

box-shadow:
0 10px 25px rgba(0,0,0,0.35),
0 2px 6px rgba(0,0,0,0.25),
0 0 0 1px rgba(255,255,255,0.05);

}

/* Hover lebih hidup */

.dark-mode .card:hover,
.dark-mode .card-modern:hover{

transform:translateY(-2px);

box-shadow:
0 15px 30px rgba(0,0,0,0.45),
0 5px 15px rgba(0,0,0,0.35),
0 0 0 1px rgba(255,255,255,0.08);

transition:0.2s;

}

/* Topbar */

.dark-mode .topbar{
background:#334155;
color:white;
border-bottom:1px solid rgba(255,255,255,0.05);
}

/* Input */

.dark-mode input,
.dark-mode select,
.dark-mode textarea{

background:#1e293b;
color:white;
border:1px solid #475569;

}

/* Sidebar */

.dark-mode .sidebar{
background:#1e293b;
border-right:1px solid rgba(255,255,255,0.05);
}

.dark-mode .sidebar a:hover{
background:#475569;
}

/* Button */

.dark-mode .btn-light{
background:#475569;
border:none;
color:white;
}

/* Dropdown */

.dark-mode .dropdown-menu{
background:#334155;
color:white;
border:1px solid rgba(255,255,255,0.05);
}

/* Table */

.dark-mode table{
color:white;
}

.dark-mode .page-title{
color:white;
}

/* Sidebar */

.sidebar{
width:240px;
height:100vh;
position:fixed;
background:#111827;
padding-top:20px;
color:white;
transition:0.3s;
}

.sidebar.collapsed{
width:70px;
}

.sidebar.collapsed h4{
display:none;
}

.sidebar.collapsed a span{
display:none;
}

.sidebar h4{
text-align:center;
margin-bottom:30px;
}

.sidebar a{
color:white;
text-decoration:none;
display:flex;
align-items:center;
gap:10px;
padding:12px 20px;
border-radius:10px;
margin:5px 10px;
transition:0.3s;
}

.sidebar a:hover{
background:#1f2937;
}

.sidebar a.active{
background:#2563eb;
}

/* Content */

.content{
margin-left:240px;
transition:0.3s;
}

.content.expanded{
margin-left:70px;
}

/* Topbar */

.topbar{
background:white;
padding:15px 20px;
box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

/* Card */

.card{
border:none;
border-radius:15px;
box-shadow:0 4px 15px rgba(0,0,0,0.05);
}

/* Breadcrumb */

.breadcrumb-modern{
background:white;
padding:12px 18px;
border-radius:12px;
box-shadow:0 3px 15px rgba(0,0,0,0.05);
}

.page-title{
font-weight:600;
color:#111827;
}

.dark-mode .page-title{
color:white;
}

/* ================= TABLE ROUNDED ================= */

.table-rounded{
border-radius:12px;
overflow:hidden;
background:white;
}

.dark-mode .table-rounded{
background:#334155;
}

/* Header table */

.table-rounded thead{
background:#f8fafc;
}

.dark-mode .table-rounded thead{
background:#475569;
}

/* Table shadow */

.table-rounded{
box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

.dark-mode .table-rounded{
box-shadow:
0 10px 25px rgba(0,0,0,0.35),
0 0 0 1px rgba(255,255,255,0.05);
}

/* ================= DASHBOARD GRADIENT ================= */

.card-gradient-blue{
background:linear-gradient(135deg,#3b82f6,#2563eb);
color:white;
}

.card-gradient-green{
background:linear-gradient(135deg,#10b981,#059669);
color:white;
}

.card-gradient-orange{
background:linear-gradient(135deg,#f59e0b,#d97706);
color:white;
}

.card-gradient-red{
background:linear-gradient(135deg,#ef4444,#dc2626);
color:white;
}

.card-gradient-purple{
background:linear-gradient(135deg,#8b5cf6,#7c3aed);
color:white;
}

/* Hover effect */

.card-gradient-blue:hover,
.card-gradient-green:hover,
.card-gradient-orange:hover,
.card-gradient-red:hover,
.card-gradient-purple:hover{

transform:translateY(-3px);
transition:0.2s;

box-shadow:0 15px 30px rgba(0,0,0,0.25);

}

/* Dark mode gradient lebih soft */

.dark-mode .card-gradient-blue{
background:linear-gradient(135deg,#2563eb,#1d4ed8);
}

.dark-mode .card-gradient-green{
background:linear-gradient(135deg,#059669,#047857);
}

.dark-mode .card-gradient-orange{
background:linear-gradient(135deg,#d97706,#b45309);
}

.dark-mode .card-gradient-red{
background:linear-gradient(135deg,#dc2626,#b91c1c);
}

.dark-mode .card-gradient-purple{
background:linear-gradient(135deg,#7c3aed,#6d28d9);
}
/* ================= CHART MODERN ================= */

.chart-card{
border-radius:16px;
padding:20px;
background:white;
box-shadow:0 10px 25px rgba(0,0,0,0.05);
}

.dark-mode .chart-card{
background:#334155;
box-shadow:
0 10px 25px rgba(0,0,0,0.35),
0 0 0 1px rgba(255,255,255,0.05);
}

/* ================= DARK MODE TEXT FIX ================= */

.dark-mode h1,
.dark-mode h2,
.dark-mode h3,
.dark-mode h4,
.dark-mode h5,
.dark-mode h6{
color:#f1f5f9 !important;
}

.dark-mode .text-muted{
color:#cbd5e1 !important;
}

.dark-mode .card-title{
color:#f1f5f9 !important;
}

.dark-mode .chart-title{
color:#f1f5f9;
font-weight:600;
}

/* ================= FORM DARK MODE ================= */

.dark-mode label{
color:#e5e7eb !important;
}

.dark-mode .form-label{
color:#e5e7eb !important;
}

.dark-mode input{
background:#1e293b !important;
color:#ffffff !important;
border:1px solid #475569 !important;
}

.dark-mode textarea{
background:#1e293b !important;
color:#ffffff !important;
border:1px solid #475569 !important;
}

.dark-mode select{
background:#1e293b !important;
color:#ffffff !important;
border:1px solid #475569 !important;
}

/* placeholder */

.dark-mode input::placeholder,
.dark-mode textarea::placeholder{
color:#94a3b8 !important;
}

/* focus */

.dark-mode input:focus,
.dark-mode textarea:focus,
.dark-mode select:focus{

background:#1e293b !important;
color:white !important;
border-color:#3b82f6 !important;

box-shadow:0 0 0 0.2rem rgba(59,130,246,0.2);

}

/* ================= TEXT DARK MODE ================= */

.dark-mode .text-muted{
color:#cbd5e1 !important;
}

.dark-mode small{
color:#cbd5e1 !important;
}

.dark-mode .small{
color:#cbd5e1 !important;
}

/* khusus kasir card */

.dark-mode .stok-barang{
color:#cbd5e1 !important;
}

.dark-mode .card small{
color:#cbd5e1 !important;
}

.dark-mode .card{
color:#f1f5f9;
}

/* ================= SERVIS GRADIENT ================= */

.card-gradient-servis{

background:linear-gradient(135deg,#3b82f6,#1d4ed8);
color:white;

}

.card-gradient-servis-success{

background:linear-gradient(135deg,#10b981,#059669);
color:white;

}

.card-gradient-servis-warning{

background:linear-gradient(135deg,#f59e0b,#d97706);
color:white;

}

.card-gradient-servis-danger{

background:linear-gradient(135deg,#ef4444,#dc2626);
color:white;

}

/* ================= FIX CARD SERVIS DARK MODE ================= */

.dark-mode .card-stat.card-blue{
background:linear-gradient(135deg,#3b82f6,#2563eb) !important;
color:white !important;
}

.dark-mode .card-stat.card-green{
background:linear-gradient(135deg,#10b981,#059669) !important;
color:white !important;
}

.dark-mode .card-stat.card-orange{
background:linear-gradient(135deg,#f59e0b,#d97706) !important;
color:white !important;
}

.dark-mode .card-stat.card-purple{
background:linear-gradient(135deg,#8b5cf6,#6d28d9) !important;
color:white !important;
}

.dark-mode .card-stat.card-red{
background:linear-gradient(135deg,#ef4444,#dc2626) !important;
color:white !important;
}

.dark-mode .card-stat.card-cyan{
background:linear-gradient(135deg,#06b6d4,#0891b2) !important;
color:white !important;
}

/* ================= CASH / KASIR DARK MODE ================= */

/* Card kasir */

/* ================= CASH DARK MODE FIX ================= */

/* jangan timpa gradient */

.dark-mode .cash-card,
.dark-mode .kasir-card{

background:#334155;
color:#f1f5f9;

}

/* hanya shadow untuk card-modern */

.dark-mode .card-modern{

border:1px solid rgba(255,255,255,0.05);

box-shadow:
0 10px 25px rgba(0,0,0,0.35),
0 0 0 1px rgba(255,255,255,0.05);

}

/* Table kasir */

.dark-mode table{
background:#334155;
color:#f1f5f9;
}

.dark-mode table thead{
background:#475569;
color:white;
}

.dark-mode table tbody tr{
border-color:#475569;
}

.dark-mode table tbody tr:hover{
background:#475569;
}

/* Table rounded */

.dark-mode .table-rounded{
background:#334155;
border-radius:12px;
overflow:hidden;
}

/* Input kasir */

.dark-mode .cash-input,
.dark-mode .kasir-input,
.dark-mode input{

background:#1e293b;
color:white;
border:1px solid #475569;

}

/* Button kasir */

.dark-mode .btn-success{
background:#10b981;
border:none;
}

.dark-mode .btn-danger{
background:#ef4444;
border:none;
}

.dark-mode .btn-warning{
background:#f59e0b;
border:none;
}

/* Badge kas */

.dark-mode .badge{
color:white;
}

/* Header kas */

.dark-mode .cash-header,
.dark-mode .kasir-header{
color:#f1f5f9;
}

/* ================= FIX CASH DARK MODE ================= */

/* Jangan timpa card gradient uang */

.dark-mode .card-2000,
.dark-mode .card-5000,
.dark-mode .card-10000,
.dark-mode .card-20000,
.dark-mode .card-50000,
.dark-mode .card-100000,
.dark-mode .card-atm,
.dark-mode .card-hutang,
.dark-mode .gradient-success{

color:white !important;
border:none !important;

}

/* Tambah shadow agar terlihat */

.dark-mode .card-2000,
.dark-mode .card-5000,
.dark-mode .card-10000,
.dark-mode .card-20000,
.dark-mode .card-50000,
.dark-mode .card-100000,
.dark-mode .card-atm,
.dark-mode .card-hutang{

box-shadow:
0 10px 25px rgba(0,0,0,0.35),
0 0 0 1px rgba(255,255,255,0.05);

}

/* ================= FINAL FIX GRADIENT ================= */

.dark-mode .card-gradient-blue,
.dark-mode .card-gradient-green,
.dark-mode .card-gradient-orange,
.dark-mode .card-gradient-red,
.dark-mode .card-gradient-purple,

.dark-mode .card-2000,
.dark-mode .card-5000,
.dark-mode .card-10000,
.dark-mode .card-20000,
.dark-mode .card-50000,
.dark-mode .card-100000,
.dark-mode .card-atm,
.dark-mode .card-hutang{

color:white !important;
border:none !important;

}

.dark-mode .card-gradient-blue{
background:linear-gradient(135deg,#2563eb,#1d4ed8) !important;
}

.dark-mode .card-gradient-green{
background:linear-gradient(135deg,#059669,#047857) !important;
}

.dark-mode .card-gradient-orange{
background:linear-gradient(135deg,#d97706,#b45309) !important;
}

.dark-mode .card-gradient-red{
background:linear-gradient(135deg,#dc2626,#b91c1c) !important;
}

.dark-mode .card-gradient-purple{
background:linear-gradient(135deg,#7c3aed,#6d28d9) !important;
}

/* ================= FIX CONTAINER CARD DARK ================= */

.dark-mode .card:not(
.card-2000,
.card-5000,
.card-10000,
.card-20000,
.card-50000,
.card-100000,
.card-atm,
.card-hutang,
.card-gradient-blue,
.card-gradient-green,
.card-gradient-orange,
.card-gradient-red,
.card-gradient-purple,
.card-blue,
.card-green,
.card-orange,
.card-purple,
.card-red,
.card-cyan,
.gradient-success
){

background:#334155 !important;
color:#f1f5f9 !important;

border:1px solid rgba(255,255,255,0.05);

box-shadow:
0 10px 25px rgba(0,0,0,0.35),
0 0 0 1px rgba(255,255,255,0.05);

}



</style>

</head>

<body>

<!-- Sidebar -->

<div class="sidebar" id="sidebar">

<h4>ZeroCell</h4>

<a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">
<i class="bi bi-grid"></i> <span>Dashboard</span>
</a>

<a href="/kasir-pos" class="{{ request()->is('kasir-pos*') ? 'active' : '' }}">
<i class="bi bi-cart"></i> <span>Kasir</span>
</a>

<a href="/barang" class="{{ request()->is('barang*') ? 'active' : '' }}">
<i class="bi bi-box"></i> <span>Stok Barang</span>
</a>

<a href="/pemasukan" class="{{ request()->is('pemasukan*') ? 'active' : '' }}">
<i class="bi bi-arrow-down-right-square"></i> <span>Pemasukan</span>
</a>

<a href="/pengeluaran" class="{{ request()->is('pengeluaran*') ? 'active' : '' }}">
<i class="bi bi-credit-card"></i> <span>Pengeluaran</span>
</a>

<a href="/servis" class="{{ request()->is('servis*') ? 'active' : '' }}">
<i class="bi bi-tools"></i> <span>Data Servis</span>
</a>

<a href="/kasir" class="{{ request()->is('kasir') ? 'active' : '' }}">
<i class="bi bi-cash"></i> <span>Cash</span>
</a>

<a href="/laporan" class="{{ request()->is('laporan*') ? 'active' : '' }}">
<i class="bi bi-graph-up"></i> <span>Laporan</span>
</a>

<hr class="text-secondary">

<a href="/logout">
<i class="bi bi-box-arrow-left"></i> <span>Logout</span>
</a>

</div>

<!-- Content -->

<div class="content" id="content">

<!-- Topbar -->

<div class="topbar d-flex justify-content-between align-items-center">

<div>
<button class="btn btn-light" onclick="toggleSidebar()">
<i class="bi bi-list"></i>
</button>
</div>

<div class="d-flex gap-2">
<button onclick="backupDB()" 
class="btn btn-sm btn-success">
<i class="bi bi-database"></i> Backup
</button>


<!-- Dark Mode -->

<button onclick="toggleDarkMode()" 
class="btn btn-sm btn-outline-secondary">
🌙 / ☀️
</button>

<!-- User -->

<div class="dropdown">

<a class="btn btn-light dropdown-toggle" 
href="#" data-bs-toggle="dropdown">

<i class="bi bi-person-circle"></i> Admin

</a>

<ul class="dropdown-menu dropdown-menu-end">

<li>
<a class="dropdown-item" href="/logout">
Logout
</a>
</li>

</ul>

</div>

</div>

</div>

<div class="p-4">

@yield('content')

</div>

</div>

<footer class="text-center mt-4 mb-3">
<small>ZeroCell POS © {{ date('Y') }}</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>

function toggleSidebar(){
document.getElementById("sidebar").classList.toggle("collapsed");
document.getElementById("content").classList.toggle("expanded");
}

function toggleDarkMode(){

document.documentElement.classList.toggle("dark-mode");

if(document.documentElement.classList.contains("dark-mode")){
localStorage.setItem("theme","dark");
}else{
localStorage.setItem("theme","light");
}

}


</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

function backupDB(){

Swal.fire({
title: 'Backup Database?',
text: "Download backup database sekarang?",
icon: 'question',
showCancelButton: true,
confirmButtonColor: '#10b981',
cancelButtonColor: '#6c757d',
confirmButtonText: 'Ya, Backup',
cancelButtonText: 'Batal'
}).then((result) => {

if(result.isConfirmed){
window.location.href = "/backup";
}

});

}

</script>
</body>
</html>