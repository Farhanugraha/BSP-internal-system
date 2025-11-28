
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approval Pesanan Barang & Jasa - PT. BUMI SAWINDO PERMAI</title>
    <link rel="stylesheet" href="assets/css/style.css">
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
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --text-light: #f8f9fa;
            --text-dark: #212529;
            --body-font: 'Poppins', sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body,
        html {
            height: 100%;
            font-family: var(--body-font);
            overflow-x: hidden;
            scroll-behavior: smooth;
        }



        /* Hero Section Styles */
        .hero-section {
            height: 100vh;
            position: relative;
            overflow: hidden;
            margin-top: 0;
        }

        .carousel-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .carousel-slide {
            position: absolute;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transition: opacity 1.5s ease-in-out;
        }

        .carousel-slide.active {
            opacity: 1;
        }

        .hero-content {
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            background-color: rgba(0, 0, 0, 0.5);
            padding: 2rem;
            color: var(--text-light);
        }

        .hero-content h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            animation: fadeInUp 1s ease;
        }

        .hero-content p {
            font-size: 1.25rem;
            font-weight: 400;
            margin-bottom: 2rem;
            max-width: 800px;
            animation: fadeInUp 1.2s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Button Styles */


        /* Info Section Styles */
        .info-section {
            background-color: var(--light-color);
            padding: 5rem 0;
        }

        .info-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .info-header h2 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 1rem;
            position: relative;
            display: inline-block;
        }

        .info-header h2:after {
            content: '';
            position: absolute;
            width: 50%;
            height: 3px;
            background-color: var(--secondary-color);
            bottom: -10px;
            left: 25%;
        }

        .info-card {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            height: 100%;
        }

        .info-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .info-card-body {
            padding: 2rem;
        }

        .info-card-title {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .info-card-text {
            color: var(--text-dark);
            line-height: 1.6;
        }

        .info-icon {
            background-color: var(--primary-light);
            color: var(--text-light);
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }
    </style>
</head>

<body>

    <?php include "includes/navbar/navbar_guest.php"; ?>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="carousel-container">
            <div class="carousel-slide active" style="background-image: url('img/latar 1.jpg');"></div>
            <div class="carousel-slide" style="background-image: url('img/bg 1.jpg');"></div>
            <div class="carousel-slide" style="background-image: url('img/bg 5.jpg');"></div>
            <div class="carousel-slide" style="background-image: url('img/bg 3.jpg');"></div>
            <div class="carousel-slide" style="background-image: url('img/bg 7.jpg');"></div>
        </div>
        <div class="hero-content">
            <h1>Selamat Datang di PT. BUMI SAWINDO PERMAI</h1>
            <p>Aplikasi <!--  -->Approval Surat Pesanan Barang dan Jasa</p>
            <button type="button" class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#loginModal">
                <i class="fas fa-sign-in-alt me-2"></i>Login Sistem
            </button>
        </div>
    </section>

    <!-- Info Section -->
    <section class="info-section" id="tentang">
        <div class="container">
            <div class="info-header">
                <h2>Tentang Kami</h2>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="info-card">
                        <div class="info-card-body">
                            <div class="info-icon mx-auto">
                                <i class="fas fa-building"></i>
                            </div>
                            <h4 class="info-card-title text-center">Profil Perusahaan</h4>
                            <p class="info-card-text text-center">
                                PT. BUMI SAWINDO PERMAI (PT BSP) kini diambil alih oleh PT Bukti Multi Investama (PT BMI),
                                Sebuah Anak Perusahaan PT Bukit Asam TBK.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="info-card">
                        <div class="info-card-body">
                            <div class="info-icon mx-auto">
                                <i class="fas fa-tasks"></i>
                            </div>
                            <h4 class="info-card-title text-center">Sistem Approval</h4>
                            <p class="info-card-text text-center">
                                Sistem approval pesanan barang dan jasa kami dirancang untuk mempermudah proses pengadaan
                                dan menjamin transparansi serta efisiensi.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="info-card">
                        <div class="info-card-body">
                            <div class="info-icon mx-auto">
                                <i class="fas fa-users"></i>
                            </div>
                            <h4 class="info-card-title text-center">Multi User</h4>
                            <p class="info-card-text text-center">
                                Sistem kami mendukung berbagai tingkat akses pengguna seperti admin, user, general manager,
                                procurement, dan warehouse supervisor.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>

</html>