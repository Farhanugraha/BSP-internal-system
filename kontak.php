<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kontak Kami - PT. Bumi Sawindo Permai</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary-color: #1f2744;
      --primary-light: #2c3760;
      --secondary-color: #28a745;
      --secondary-hover: #218838;
      --accent-color: #fdb913;
      --light-color: #f8f9fa;
      --dark-color: #343a40;
      --text-light: #f8f9fa;
      --text-dark: #212529;
      --gray-color: #6c757d;
      --body-font: 'Poppins', sans-serif;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body,
    html {
      font-family: var(--body-font);
      color: var(--text-dark);
      background-color: #f8f9fa;
      overflow-x: hidden;
      scroll-behavior: smooth;
    }

    /* Navbar Styles */
    .navbar {
      background-color: rgba(31, 39, 68, 0.9) !important;
      padding: 1rem 2rem;
      transition: all 0.3s ease;
      width: 100%;
      position: fixed;
      top: 0;
      left: 0;
      z-index: 1000;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .navbar.scrolled {
      background-color: rgba(31, 39, 68, 1) !important;
      padding: 0.7rem 2rem;
    }

    .navbar-brand {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .navbar-brand img {
      height: 40px;
      transition: all 0.3s ease;
    }

    .navbar-brand span {
      font-weight: 600;
      color: var(--text-light);
      font-size: 1.2rem;
      line-height: 1.2;
    }

    .navbar-nav .nav-item {
      margin-left: 1rem;
    }

    .navbar-nav .nav-link {
      color: var(--text-light) !important;
      font-weight: 500;
      padding: 0.5rem 1rem;
      border-radius: 4px;
      transition: all 0.3s ease;
    }

    .navbar-nav .nav-link:hover,
    .navbar-nav .nav-link.active {
      color: var(--secondary-color) !important;
      background-color: rgba(255, 255, 255, 0.1);
    }

    .navbar-toggler {
      border: none;
      color: var(--text-light);
    }

    .navbar-toggler:focus {
      box-shadow: none;
    }

    /* Header Hero */
    .page-header {
      background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('img/latar 2.jpg') no-repeat center center;
      background-size: cover;
      height: 350px;
      display: flex;
      align-items: flex-end;
      padding-bottom: 2rem;
      margin-top: 76px;
      position: relative;
    }

    .page-title {
      font-size: 2.5rem;
      font-weight: 700;
      color: var(--text-light);
      margin-bottom: 0.5rem;
      position: relative;
      padding-left: 15px;
    }

    .page-title::before {
      content: '';
      position: absolute;
      left: 0;
      top: 15%;
      height: 70%;
      width: 5px;
      background-color: var(--secondary-color);
      border-radius: 5px;
    }

    .breadcrumb {
      background: transparent;
      padding: 0;
      margin: 0;
    }

    .breadcrumb-item,
    .breadcrumb-item a {
      color: var(--text-light);
      font-weight: 400;
      font-size: 0.9rem;
    }

    .breadcrumb-item a {
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .breadcrumb-item a:hover {
      color: var(--secondary-color);
    }

    .breadcrumb-item.active {
      color: var(--secondary-color);
    }

    .breadcrumb-item+.breadcrumb-item::before {
      color: var(--text-light);
    }

    /* Contact Section */
    .contact-section {
      padding: 5rem 0;
      background-color: var(--light-color);
    }

    .contact-title {
      font-size: 2rem;
      font-weight: 700;
      color: var(--primary-color);
      margin-bottom: 1rem;
      text-align: center;
    }

    .contact-subtitle {
      font-size: 1.1rem;
      color: var(--gray-color);
      margin-bottom: 3rem;
      text-align: center;
      max-width: 700px;
      margin-left: auto;
      margin-right: auto;
    }

    .contact-card {
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
      padding: 2.5rem;
      height: 100%;
      transition: all 0.3s ease;
    }

    .contact-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
    }

    .contact-icon {
      width: 80px;
      height: 80px;
      background-color: rgba(40, 167, 69, 0.1);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 1.5rem;
    }

    .contact-icon i {
      font-size: 2rem;
      color: var(--secondary-color);
    }

    .contact-info-title {
      font-size: 1.3rem;
      font-weight: 700;
      color: var(--primary-color);
      margin-bottom: 1rem;
      text-align: center;
    }

    .contact-info {
      text-align: center;
      margin-bottom: 1.5rem;
    }

    .contact-info p {
      margin-bottom: 0.5rem;
      color: var(--gray-color);
    }

    .contact-info a {
      color: var(--secondary-color);
      text-decoration: none;
      transition: all 0.3s ease;
      font-weight: 500;
    }

    .contact-info a:hover {
      color: var(--secondary-hover);
    }

    .btn-outline-primary {
      border: 2px solid var(--secondary-color);
      color: var(--secondary-color);
      font-weight: 600;
      padding: 0.75rem 1.5rem;
      border-radius: 50px;
      transition: all 0.3s ease;
      display: inline-block;
      text-decoration: none;
    }

    .btn-outline-primary:hover {
      background-color: var(--secondary-color);
      color: white;
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
    }

    .contact-form-wrapper {
      background-color: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .contact-form {
      padding: 2.5rem;
    }

    .contact-form-title {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--primary-color);
      margin-bottom: 1.5rem;
    }

    .form-group {
      margin-bottom: 1.5rem;
    }

    .form-label {
      font-weight: 500;
      margin-bottom: 0.5rem;
      color: var(--text-dark);
    }

    .form-control {
      height: 50px;
      border: 1px solid #e1e1e1;
      border-radius: 8px;
      padding: 0.75rem 1rem;
      font-size: 0.95rem;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      border-color: var(--secondary-color);
      box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
    }

    textarea.form-control {
      height: 150px;
      resize: none;
    }

    .btn-primary {
      background-color: var(--secondary-color);
      border: none;
      color: white;
      font-weight: 600;
      padding: 0.75rem 2rem;
      border-radius: 50px;
      transition: all 0.3s ease;
    }

    .btn-primary:hover {
      background-color: var(--secondary-hover);
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
    }

    /* Map Section */
    .map-section {
      padding: 0;
      position: relative;
      height: 450px;
      overflow: hidden;
    }

    .map-overlay {
      padding: 2rem;
      position: absolute;
      top: 3rem;
      left: 3rem;
      max-width: 400px;
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      z-index: 10;
    }

    .map-overlay-title {
      font-size: 1.3rem;
      font-weight: 700;
      color: var(--primary-color);
      margin-bottom: 1rem;
    }

    .map-overlay p {
      color: var(--gray-color);
      margin-bottom: 0.5rem;
    }

    .map-iframe {
      width: 100%;
      height: 450px;
      border: none;
    }

    /* Footer Styles */
    .footer {
      background-color: var(--primary-color);
      color: var(--text-light);
      padding: 4rem 0 2rem;
    }

    /* Login Modal Styles */
    .modal-content {
      border: none;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 0 30px rgba(0, 0, 0, 0.2);
    }

    .modal-header {
      background-color: var(--primary-color);
      color: var(--text-light);
      border-bottom: none;
      padding: 1.5rem;
      position: relative;
      text-align: center;
    }

    .modal-title {
      font-weight: 700;
      margin: 0 auto;
    }

    .modal-body {
      padding: 2rem;
    }

    .modal-footer {
      border-top: none;
      padding: 1.5rem 2rem;
    }

    .form-group {
      margin-bottom: 1.5rem;
      position: relative;
    }

    .form-control {
      padding: 0.75rem 1rem 0.75rem 3rem;
      border-radius: 50px;
      border: 1px solid #ddd;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      border-color: var(--secondary-color);
      box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
    }

    .form-icon {
      position: absolute;
      left: 1rem;
      top: 50%;
      transform: translateY(-50%);
      color: var(--primary-color);
    }

    .btn-block {
      display: block;
      width: 100%;
    }


    /* Responsive Styles */
    @media (max-width: 992px) {
      .page-header {
        height: 250px;
      }

      .page-title {
        font-size: 2rem;
      }

      .map-overlay {
        left: 2rem;
        max-width: 350px;
      }

      .navbar-collapse {
        background-color: var(--primary-color);
        padding: 1rem;
        border-radius: 10px;
        margin-top: 1rem;
      }

      .navbar-nav .nav-item {
        margin-left: 0;
        margin-bottom: 0.5rem;
      }
    }

    @media (max-width: 768px) {
      .map-overlay {
        position: relative;
        top: 0;
        left: 0;
        max-width: 100%;
        margin: 0 auto;
        border-radius: 0;
      }

      .map-section {
        height: auto;
      }

      .map-iframe {
        height: 350px;
      }

      .contact-section {
        padding: 3rem 0;
      }

      .contact-card {
        margin-bottom: 2rem;
      }
    }

    @media (max-width: 576px) {
      .page-header {
        height: 200px;
        margin-top: 66px;
      }

      .page-title {
        font-size: 1.75rem;
      }

      .contact-title {
        font-size: 1.75rem;
      }

      .contact-subtitle {
        font-size: 1rem;
      }

      .contact-form {
        padding: 1.5rem;
      }

      .map-overlay {
        padding: 1.5rem;
      }
    }
  </style>
</head>

<body>

  <!-- Navbar -->
  <?php include "includes/navbar/navbar_guest.php"; ?>

  <!-- Header -->
  <header class="page-header">
    <div class="container">
      <h1 class="page-title">Kontak Kami</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php"><i class="fas fa-home me-1"></i>Beranda</a></li>
          <li class="breadcrumb-item active" aria-current="page">Kontak Kami</li>
        </ol>
      </nav>
    </div>
  </header>

  <!-- Contact Info Section -->
  <section class="contact-section">
    <div class="container">
      <h2 class="contact-title">Hubungi Kami</h2>
      <p class="contact-subtitle">Jangan ragu untuk menghubungi kami jika Anda memiliki pertanyaan atau membutuhkan informasi lebih lanjut tentang layanan kami.</p>

      <div class="row">
        <div class="col-lg-4 mb-4">
          <div class="contact-card">
            <div class="contact-icon">
              <i class="fas fa-map-marker-alt"></i>
            </div>
            <h3 class="contact-info-title">Lokasi Kami</h3>
            <div class="contact-info">
              <p>Jalan Lintas Sumatera, Desa Penandingan,</p>
              <p>Tanjung Agung, Sumatera Selatan</p>
              <p>Indonesia</p>
            </div>
            <div class="text-center">
              <a href="https://www.google.com/maps/place/PT+BUMI+SAWINDO+PERMAI+MILL/@-3.8495882,103.803666,17z/data=!3m1!4b1!4m6!3m5!1s0x2e39ee96e8fe485d:0xdc6efb5ebd2e75f5!8m2!3d-3.8495936!4d103.8062409!16s%2Fg%2F11c59_dl_b?entry=ttu&g_ep=EgoyMDI1MDQzMC4xIKXMDSoASAFQAw%3D%3D" target="_blank" class="btn-outline-primary">Lihat Peta</a>
            </div>
          </div>
        </div>

        <div class="col-lg-4 mb-4">
          <div class="contact-card">
            <div class="contact-icon">
              <i class="fas fa-phone-alt"></i>
            </div>
            <h3 class="contact-info-title">Telepon & Fax</h3>
            <div class="contact-info">
              <p>Phone: 0711 7445 788</p>
              <HR>
              </HR>
            </div>
            <div class="text-center">
              <a href="tel:+627117445788" class="btn-outline-primary">Hubungi Kami</a>
            </div>
          </div>
        </div>

        <div class="col-lg-4 mb-4">
          <div class="contact-card">
            <div class="contact-icon">
              <i class="fas fa-envelope"></i>
            </div>
            <h3 class="contact-info-title">Email & Website</h3>
            <div class="contact-info">
              <p>Email: <a href="mailto:official@bumisawindopermai.co.id">official@bumisawindopermai.co.id</a></p>
              <p>Website: <a href="https://www.bumisawindopermai.co.id" target="_blank">www.bumisawindopermai.co.id</a></p>
            </div>
            <div class="text-center">
              <a href="mailto:official@bumisawindopermai.co.id" class="btn-outline-primary">Kirim Email</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Form Section -->
  <section class="contact-section bg-white py-5">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 mb-4 mb-lg-0">
          <div class="contact-form-wrapper">
            <div class="contact-form">
              <h3 class="contact-form-title">Kirim Pesan</h3>
              <form>
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="name" class="form-label">Nama Lengkap</label>
                      <input type="text" class="form-control" id="name" placeholder="Masukkan nama Anda">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="email" class="form-label">Email</label>
                      <input type="email" class="form-control" id="email" placeholder="Masukkan email Anda">
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label for="subject" class="form-label">Subjek</label>
                  <input type="text" class="form-control" id="subject" placeholder="Masukkan subjek pesan">
                </div>
                <div class="form-group">
                  <label for="message" class="form-label">Pesan</label>
                  <textarea class="form-control" id="message" placeholder="Tulis pesan Anda di sini..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Kirim Pesan</button>
              </form>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="contact-card h-100">
            <h3 class="contact-form-title">Jam Operasional</h3>
            <div class="d-flex justify-content-between mb-3">
              <div class="fw-bold">Senin - Jumat:</div>
              <div>07:00 - 16:00 WIB</div>
            </div>
            <div class="d-flex justify-content-between mb-4">
              <div class="fw-bold">Sabtu & Minggu:</div>
              <div>Tutup</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Map Section -->
  <section class="map-section">
    <div class="map-overlay d-none d-md-block">
      <h3 class="map-overlay-title">Office, Estate, Mill</h3>
      <p>Jalan Lintas Sumatera, Desa Penandingan,</p>
      <p>Tanjung Agung, Sumatera Selatan</p>
      <p>0711 7445 788</p>
      <p><a href="mailto:official@bumisawindopermai.co.id">official@bumisawindopermai.co.id</a></p>
    </div>
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15927.946371943668!2d104.7234463!3d-3.4456143!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e3a33a170f5a27d%3A0xf9e4a3cce7cc6bd0!2sPalembang%2C%20Kota%20Palembang%2C%20Sumatera%20Selatan!5e0!3m2!1sid!2sid!4v1714863425336!5m2!1sid!2sid" class="map-iframe" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
  </section>

  <!-- Login Modal -->
  <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <div class="d-flex align-items-center">
            <img src="img/logo.png" alt="PT. BSP Logo" class="me-2" style="height: 30px;">
            <h5 class="modal-title mb-0" id="loginModalLabel">Login Sistem</h5>
          </div>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form action="" method="POST">
            <div class="form-group">
              <i class="fas fa-user form-icon"></i>
              <input type="text" name="username" class="form-control" placeholder="Username" required autofocus>
            </div>
            <div class="form-group">
              <i class="fas fa-lock form-icon"></i>
              <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <button type="submit" name="login" class="btn btn-primary-custom btn-block">
              <i class="fas fa-sign-in-alt me-2"></i>Login
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Carousel auto-slide
    const slides = document.querySelectorAll('.carousel-slide');
    let currentSlide = 0;

    function showNextSlide() {
      slides[currentSlide].classList.remove('active');
      currentSlide = (currentSlide + 1) % slides.length;
      slides[currentSlide].classList.add('active');
    }

    setInterval(showNextSlide, 5000); // Change slide every 5 seconds

    // Navbar scroll effect
    window.addEventListener('scroll', function() {
      const navbar = document.querySelector('.navbar');
      if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function(e) {
        if (this.getAttribute('href') !== '#' && this.getAttribute('data-bs-toggle') !== 'modal') {
          e.preventDefault();
          const targetId = this.getAttribute('href');
          const targetSection = document.querySelector(targetId);
          if (targetSection) {
            window.scrollTo({
              top: targetSection.offsetTop - 80,
              behavior: 'smooth'
            });
          }
        }
      });
    });
  </script>
</body>

</html>