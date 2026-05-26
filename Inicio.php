<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Hotel Review Analyzer IA - Panel de Usuario</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Segoe UI, sans-serif;
}

body{
background:#0b1220;
color:white;
}

/* SIDEBAR */
.sidebar{
position:fixed;
left:0;
top:0;
width:250px;
height:100%;
background:#0f1b33;
padding:20px;
}

.sidebar h2{
font-size:20px;
margin-bottom:30px;
color:#ffd700;
}

.menu a{
display:block;
padding:12px;
margin-bottom:10px;
color:white;
text-decoration:none;
border-radius:10px;
background:rgba(255,255,255,0.05);
}

.menu a:hover{
background:#1f3b73;
}

/* MAIN */
.main{
margin-left:270px;
padding:20px;
}

/* HEADER */
.header{
background:url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb') center/cover;
padding:60px;
border-radius:20px;
position:relative;
}

.header::before{
content:"";
position:absolute;
top:0;left:0;
width:100%;height:100%;
background:rgba(0,0,0,0.6);
border-radius:20px;
}

.header h1{
position:relative;
font-size:40px;
}

.header p{
position:relative;
opacity:0.8;
}

/* STATUS PANEL */
.status{
margin-top:20px;
background:linear-gradient(135deg,#1b2a4a,#243b6b);
padding:20px;
border-radius:15px;
border:1px solid rgba(255,255,255,0.1);
}

.status span{
color:lime;
font-weight:bold;
}

/* DOWNLOAD */
.download{
margin-top:20px;
background:#111b2e;
padding:20px;
border-radius:15px;
}

.download button{
margin-top:10px;
padding:12px;
border:none;
border-radius:10px;
background:#00c853;
color:white;
cursor:pointer;
font-size:16px;
}

/* COMPATIBLE */
.compatible{
margin-top:30px;
}

.grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(140px,1fr));
gap:15px;
}

.card{
background:rgba(255,255,255,0.06);
padding:20px;
border-radius:15px;
text-align:center;
border:1px solid rgba(255,255,255,0.1);
transition:0.3s;
cursor:pointer;
}

.card:hover{
transform:translateY(-5px);
background:rgba(255,255,255,0.12);
}

.card i{
font-size:28px;
margin-bottom:8px;
color:#4da3ff;
}

.card p{
font-size:14px;
opacity:0.9;
margin-top:5px;
}

</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
<h2>🏨 HOTEL AI</h2>

<div class="menu">

<a href="#"><i class="fa fa-chart-pie"></i> Booking.com</a>
<a href="#"><i class="fa fa-hotel"></i> Hotels.com</a>
<a href="#"><i class="fa fa-plane"></i> Expedia</a>
<a href="#"><i class="fa fa-circle"></i> Orbitz</a>
<a href="#"><i class="fa fa-suitcase"></i> Travelocity</a>
<a href="#"><i class="fa fa-tag"></i> Priceline</a>
<a href="#"><i class="fa fa-fire"></i> Hotwire</a>
<a href="#"><i class="fa fa-water"></i> Kayak</a>
<a href="#"><i class="fa fa-a"></i> Agoda</a>
<a href="#"><i class="fa fa-google"></i> Google Hotels</a>
<a href="#"><i class="fa-brands fa-tripadvisor"></i> TripAdvisor</a>

</div>
</div>

<!-- MAIN -->
<div class="main">

<!-- HEADER -->
<div class="header">
<h1>Bienvenido a tu Software</h1>
<p>Hotel Review Analyzer IA - Sistema empresarial activado</p>
</div>

<!-- STATUS -->
<div class="status">
✔ Estado de licencia: <span>ACTIVADA</span><br>
✔ Sistema de análisis de comentarios negativos activo<br>
✔ Conexión a plataformas hoteleras en tiempo real
</div>

<!-- DOWNLOAD -->
<div class="download">
<h2>📥 Descargar / Instalar Software</h2>
<p>Descarga la versión oficial del sistema para instalación en tu servidor o computadora.</p>

<button onclick="alert('Descarga iniciada del software Hotel AI Analyzer')">
⬇ Descargar Software
</button>
</div>

<!-- COMPATIBLE -->
<div class="compatible">
<h2 style="margin-top:30px;">🌐 Funciona en las siguientes plataformas</h2>

<div class="grid">

<div class="card" onclick="window.open('https://www.booking.com','_blank')">
<i class="fa fa-b"></i>
<p>Booking.com</p>
</div>

<div class="card" onclick="window.open('https://www.hotels.com','_blank')">
<i class="fa fa-hotel"></i>
<p>Hotels.com</p>
</div>

<div class="card" onclick="window.open('https://www.expedia.com','_blank')">
<i class="fa fa-plane"></i>
<p>Expedia</p>
</div>

<div class="card" onclick="window.open('https://www.orbitz.com','_blank')">
<i class="fa fa-circle"></i>
<p>Orbitz</p>
</div>

<div class="card" onclick="window.open('https://www.travelocity.com','_blank')">
<i class="fa fa-suitcase"></i>
<p>Travelocity</p>
</div>

<div class="card" onclick="window.open('https://www.priceline.com','_blank')">
<i class="fa fa-tag"></i>
<p>Priceline</p>
</div>

<div class="card" onclick="window.open('https://www.hotwire.com','_blank')">
<i class="fa fa-fire"></i>
<p>Hotwire</p>
</div>

<div class="card" onclick="window.open('https://www.kayak.com','_blank')">
<i class="fa fa-water"></i>
<p>Kayak</p>
</div>

<div class="card" onclick="window.open('https://www.agoda.com','_blank')">
<i class="fa fa-a"></i>
<p>Agoda</p>
</div>

<div class="card" onclick="window.open('https://www.google.com/travel/hotels','_blank')">
<i class="fa fa-google"></i>
<p>Google Hotels</p>
</div>

<div class="card" onclick="window.open('https://www.tripadvisor.com','_blank')">
<i class="fa-brands fa-tripadvisor"></i>
<p>TripAdvisor</p>
</div>

</div>
</div>

</div>

</body>
</html>