<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Galeri Pegawai - PT BSP</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background-color: #f9f9f9;
    }

    /* === BANNER === */
    .inner-banner {
      background-image: url('img/bg 10.jpg'); /* ganti sesuai gambar banner */
      background-size: cover;
      background-position: center;
      padding: 60px 0;
      color: white;
      position: relative;
    }

    .inner-banner .overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.5); /* hitam transparan */
      z-index: 1;
    }

    .inner-banner .container {
      position: relative;
      z-index: 2;
      padding-left: 50px;
      text-align: left;
    }

    .inner-banner h2 {
      font-size: 40px;
      font-weight: bold;
    }

    .breadcrumb {
      list-style: none;
      background: transparent;
      padding-left: 0;
      margin-top: 10px;
    }

    .breadcrumb li {
      display: inline;
      color: #fff;
    }

    .breadcrumb a {
      color: #fff;
      text-decoration: underline;
    }

    .breadcrumb li + li::before {
      content: " > ";
      color: #fff;
      padding: 0 5px;
    }

    /* === GALERI === */
    .gallery-container {
      padding: 40px;
      max-width: 1200px;
      margin: auto;
    }

    .gallery-container h1 {
      text-align: center;
      margin-bottom: 30px;
      color: #333;
    }

    .gallery-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 20px;
    }

    .gallery-grid img {
      width: 100%;
      border-radius: 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      transition: transform 0.3s;
    }

    .gallery-grid img:hover {
      transform: scale(1.05);
    }
  </style>
</head>
<body>

<!-- BANNER -->
<div class="inner-banner">
  <div class="overlay"></div>
  <div class="container">
    <h2>Galeri Pegawai</h2>
    <ul class="breadcrumb">
      <li><a href="index.php">Home</a></li>
      <li>Galeri</li>
    </ul>
  </div>
</div>

<!-- GALERI -->
<div class="gallery-container">
  <h1>Galeri PT BUMI SAWINDO PERMAI</h1>
  <div class="gallery-grid">
    <img src="img/bg 1.jpg" >
    <img src="img/bg 2.jpg" >
    <img src="img/bg 3.jpg" >
    <img src="img/bg 4.jpg" >
    <img src="img/bg 5.jpg" >
    <img src="img/bg 6.jpg" >
    <img src="img/bg 7.jpg" >
    <img src="img/bg 8.jpg" >
    <img src="img/bg 9.jpg" >
    <img src="img/bg 10.jpg" >
    <img src="img/bg 11.jpg" >
    <img src="img/bg 12.jpg" >
    <img src="img/bg 13.jpg" >
    <img src="img/bg 14.jpg" >
    <img src="img/latar 2.jpg" >
    <img src="img/latar 3.jpg" >
  </div>
</div>

</body>
</html>
