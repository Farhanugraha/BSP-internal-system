<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - PT. Bumi Sawindo Permai</title>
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
            --accent-color: #fdb913;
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
            font-family: var(--body-font);
            color: var(--text-dark);
            background-color: #f8f9fa;
            overflow-x: hidden;
        }

        /* Header Styles */
        .page-header {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('img/latar 4.jpg') center center/cover no-repeat;
            height: 350px;
            display: flex;
            align-items: flex-end;
            padding-bottom: 2rem;
            margin-top: 76px;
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

        /* Tabs Styling */
        .nav-tabs {
            border-bottom: 2px solid var(--primary-light);
            margin-bottom: 0;
            padding: 0 2px;
        }

        .nav-tabs .nav-link {
            border: none;
            color: var(--text-dark);
            font-weight: 500;
            padding: 1rem 1.5rem;
            margin-right: 5px;
            border-radius: 8px 8px 0 0;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-tabs .nav-link:hover {
            background-color: rgba(31, 39, 68, 0.05);
            color: var(--primary-color);
        }

        .nav-tabs .nav-link.active {
            color: var(--primary-color);
            background-color: white;
            font-weight: 600;
            border-top: 3px solid var(--secondary-color);
        }

        .nav-tabs .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 2px;
            background-color: white;
        }

        /* Tab Content Styling */
        .tab-content {
            background-color: white;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
            margin-bottom: 3rem;
        }

        .tab-pane {
            padding: 2.5rem;
        }

        .tab-pane h3 {
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            position: relative;
            display: inline-block;
        }

        .tab-pane h3::after {
            content: '';
            position: absolute;
            width: 50%;
            height: 3px;
            background-color: var(--secondary-color);
            bottom: -10px;
            left: 0;
        }

        /* Timeline Styling */
        .timeline-container {
            position: relative;
            padding: 2rem 0;
        }

        .timeline {
            position: relative;
            margin: 0 auto;
            width: 100%;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--primary-light);
            transform: translateX(-50%);
        }

        .timeline-item {
            position: relative;
            width: 50%;
            padding: 2rem 3rem;
            box-sizing: border-box;
            clear: both;
        }

        .timeline-item.left {
            float: left;
            text-align: right;
        }

        .timeline-item.right {
            float: right;
            text-align: left;
        }

        .timeline-icon {
            position: absolute;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.2rem;
            color: white;
            z-index: 1;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }

        .timeline-item.left .timeline-icon {
            right: -30px;
        }

        .timeline-item.right .timeline-icon {
            left: -30px;
        }

        .timeline-content {
            padding: 1.5rem;
            border-radius: 8px;
            position: relative;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            background-color: white;
            border-left: 4px solid var(--primary-light);
        }

        .timeline-item.left .timeline-content {
            border-left: none;
            border-right: 4px solid var(--primary-light);
        }

        .timeline-item:hover .timeline-content {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .timeline-item:hover .timeline-icon {
            transform: scale(1.1);
        }

        .timeline-icon.blue {
            background: #007bff;
        }

        .timeline-item:hover .timeline-icon.blue~.timeline-content {
            border-color: #007bff;
        }

        .timeline-icon.orange {
            background: #fd7e14;
        }

        .timeline-item:hover .timeline-icon.orange~.timeline-content {
            border-color: #fd7e14;
        }

        .timeline-icon.gray {
            background: #6c757d;
        }

        .timeline-item:hover .timeline-icon.gray~.timeline-content {
            border-color: #6c757d;
        }

        .timeline-icon.yellow {
            background: #fdb913;
        }

        .timeline-item:hover .timeline-icon.yellow~.timeline-content {
            border-color: #fdb913;
        }

        .timeline-content p {
            margin: 0;
            font-weight: 500;
        }

        /* Visi Misi Styling */
        .section-title {
            color: var(--primary-color);
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            position: relative;
            padding-bottom: 10px;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            width: 50px;
            height: 4px;
            background-color: var(--accent-color);
            bottom: 0;
            left: 0;
        }

        .visi-misi-img {
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .visi-misi-img:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .nilai-list {
            list-style: none;
            padding: 0;
        }

        .nilai-list p {
            margin-bottom: 1rem;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            background-color: #f8f9fa;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .nilai-list p:hover {
            transform: translateX(5px);
            background-color: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .nilai-list p strong {
            color: var(--primary-color);
            font-size: 1.2rem;
            margin-right: 10px;
        }

        /* Bidang Usaha Styling */
        .bidang-usaha-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            height: 100%;
        }

        .bidang-usaha-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .bidang-usaha-card img {
            max-width: 80%;
            height: auto;
            border-radius: 10px;
            margin-bottom: 1.5rem;
        }

        .bidang-usaha-card h3 {
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .bidang-usaha-list {
            list-style: none;
            padding-left: 1.5rem;
            text-align: left;
        }

        .bidang-usaha-list li {
            margin-bottom: 1rem;
            position: relative;
            padding-left: 1.5rem;
        }

        .bidang-usaha-list li::before {
            content: '•';
            color: var(--secondary-color);
            font-size: 1.5rem;
            position: absolute;
            left: 0;
            top: -0.2rem;
        }

        .bidang-usaha-list li strong {
            display: block;
            color: var(--primary-color);
            margin-bottom: 0.3rem;
        }

        /* Struktur Kepemilikan Saham Styling */
        .struktur-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2rem;
            padding: 1rem 0;
        }

        .struktur-row {
            display: flex;
            align-items: center;
            gap: 2rem;
            position: relative;
            width: 100%;
            max-width: 600px;
        }

        .logo-kiri {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 130px;
            position: relative;
            transition: all 0.3s ease;
        }

        .logo-kiri:hover {
            transform: scale(1.05);
        }

        .logo-kiri img {
            max-width: 110px;
            height: auto;
            padding: 10px;
            background-color: white;
            border-radius: 50%;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .logo-kiri:hover img {
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .logo-kiri span {
            font-weight: 700;
            font-size: 1rem;
            margin-top: 0.75rem;
            text-align: center;
            color: var(--primary-color);
            background-color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .logo-kiri .arrow {
            font-size: 1.5rem;
            color: var(--primary-color);
            margin-top: 0.5rem;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(5px);
            }
        }

        .keterangan-kanan {
            background-color: var(--accent-color);
            color: var(--text-dark);
            padding: 1.2rem 1.5rem;
            border-radius: 10px;
            font-weight: 500;
            width: 100%;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            position: relative;
        }

        .keterangan-kanan::before {
            content: '';
            position: absolute;
            left: -15px;
            top: 50%;
            transform: translateY(-50%);
            border-width: 10px;
            border-style: solid;
            border-color: transparent var(--accent-color) transparent transparent;
        }

        .keterangan-kanan:hover {
            transform: translateX(5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .keterangan-kanan strong {
            font-weight: 700;
        }

        /* Responsive Styles */
        @media (max-width: 992px) {
            .page-header {
                height: 250px;
            }

            .page-title {
                font-size: 2rem;
            }

            .tab-pane {
                padding: 1.5rem;
            }

            .timeline::before {
                left: 30px;
            }

            .timeline-item {
                width: 100%;
                padding-left: 80px;
                padding-right: 1.5rem;
                float: none;
            }

            .timeline-item.left,
            .timeline-item.right {
                text-align: left;
            }

            .timeline-item.left .timeline-icon,
            .timeline-item.right .timeline-icon {
                left: 0;
                right: auto;
            }

            .timeline-item.left .timeline-content {
                border-right: none;
                border-left: 4px solid var(--primary-light);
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
            .nav-tabs .nav-link {
                padding: 0.75rem 1rem;
                font-size: 0.9rem;
            }

            .struktur-row {
                flex-direction: column;
                gap: 1rem;
                align-items: center;
            }

            .logo-kiri {
                width: 100px;
            }

            .logo-kiri img {
                max-width: 80px;
            }

            .keterangan-kanan {
                width: 100%;
            }

            .keterangan-kanan::before {
                left: 50%;
                top: -15px;
                transform: translateX(-50%) rotate(90deg);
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

            .tab-pane {
                padding: 1rem;
            }

            .nav-tabs .nav-link {
                padding: 0.5rem 0.75rem;
                font-size: 0.8rem;
            }

            .timeline-icon {
                width: 45px;
                height: 45px;
                font-size: 1rem;
            }

            .timeline-item {
                padding-left: 60px;
            }

            .section-title {
                font-size: 1.5rem;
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
            <h1 class="page-title">Tentang Kami</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php"><i class="fas fa-home me-1"></i>Beranda</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tentang Kami</li>
                </ol>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container my-5">
        <!-- Tabs Navigation -->
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="sejarah-tab" data-bs-toggle="tab" data-bs-target="#sejarah" type="button" role="tab" aria-controls="sejarah" aria-selected="true">
                    <i class="fas fa-history me-2"></i>Sejarah
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="visi-tab" data-bs-toggle="tab" data-bs-target="#visi" type="button" role="tab" aria-controls="visi" aria-selected="false">
                    <i class="fas fa-bullseye me-2"></i>Visi & Misi
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="nilai-tab" data-bs-toggle="tab" data-bs-target="#nilai" type="button" role="tab" aria-controls="nilai" aria-selected="false">
                    <i class="fas fa-star me-2"></i>Nilai-Nilai
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="bidang-tab" data-bs-toggle="tab" data-bs-target="#bidang" type="button" role="tab" aria-controls="bidang" aria-selected="false">
                    <i class="fas fa-industry me-2"></i>Bidang Usaha
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="struktur-tab" data-bs-toggle="tab" data-bs-target="#struktur" type="button" role="tab" aria-controls="struktur" aria-selected="false">
                    <i class="fas fa-sitemap me-2"></i>Struktur Saham
                </button>
            </li>
        </ul>

        <!-- Tabs Content -->
        <div class="tab-content" id="myTabContent">
            <!-- Sejarah Tab -->
            <div class="tab-pane fade show active" id="sejarah" role="tabpanel" aria-labelledby="sejarah-tab">
                <h3>Sejarah Perusahaan</h3>
                <div class="timeline-container">
                    <div class="timeline">
                        <div class="timeline-item left">
                            <div class="timeline-icon blue">1986</div>
                            <div class="timeline-content">
                                <p>Didirikan berdasarkan Akta Pendirian No. 1 tanggal 11 September 1986.</p>
                            </div>
                        </div>
                        <div class="timeline-item right">
                            <div class="timeline-icon orange">1997</div>
                            <div class="timeline-content">
                                <p>PT Bumi Sawindo Sejahtera berganti nama menjadi PT Bumi Sawindo Permai.</p>
                            </div>
                        </div>
                        <div class="timeline-item left">
                            <div class="timeline-icon gray">1999</div>
                            <div class="timeline-content">
                                <p>PT BSP diakuisisi oleh Bosowa Group.</p>
                            </div>
                        </div>
                        <div class="timeline-item right">
                            <div class="timeline-icon yellow">2007</div>
                            <div class="timeline-content">
                                <p>Diambil alih oleh Mahkota Group.</p>
                            </div>
                        </div>
                        <div class="timeline-item left">
                            <div class="timeline-icon blue">2014</div>
                            <div class="timeline-content">
                                <p>Kepemilikan PT BSP diambil alih oleh PT Bukit Multi Investama (BMI), anak perusahaan dari PT Bukit Asam Tbk.</p>
                            </div>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>

            <!-- Visi Misi Tab -->
            <div class="tab-pane fade" id="visi" role="tabpanel" aria-labelledby="visi-tab">
                <div class="row gy-4">
                    <div class="col-lg-6">
                        <img src="img/gambar.png" alt="Agro Bisnis" class="img-fluid rounded visi-misi-img">
                    </div>
                    <div class="col-lg-6">
                        <h3 class="section-title">MISI</h3>
                        <ul class="ps-3 mb-0">
                            <li class="mb-2">Optimasi industri agro bisnis yang bersinergi.</li>
                            <li class="mb-2">Ramah lingkungan.</li>
                            <li class="mb-2">Memberikan nilai tambah secara berkelanjutan bagi stakeholders.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Nilai-Nilai Tab -->
            <div class="tab-pane fade" id="nilai" role="tabpanel" aria-labelledby="nilai-tab">
                <h3>Nilai-Nilai Perusahaan</h3>
                <div class="row gy-4">
                    <div class="col-lg-6">
                        <img src="img/gambar 2.png" alt="Nilai Perusahaan" class="img-fluid rounded visi-misi-img">
                    </div>
                    <div class="col-lg-6">
                        <div class="nilai-list">
                            <p><strong>A</strong> - Amanah</p>
                            <p><strong>K</strong> - Kompeten</p>
                            <p><strong>H</strong> - Harmonis</p>
                            <p><strong>L</strong> - Loyal</p>
                            <p><strong>A</strong> - Adaptif</p>
                            <p><strong>K</strong> - Kolaboratif</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bidang Usaha Tab -->
            <div class="tab-pane fade" id="bidang" role="tabpanel" aria-labelledby="bidang-tab">
                <h3>Bidang Usaha</h3>
                <div class="row gy-4">
                    <div class="col-lg-5">
                        <div class="bidang-usaha-card">
                            <img src="img/gambar 3.png" alt="Bidang Usaha" class="img-fluid">
                            <h3>Bidang Usaha Perseroan</h3>
                            <img src="img/logo.png" alt="Logo BSP" style="width: 100px; margin-top: 1rem;">
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-body">
                                <ul class="bidang-usaha-list">
                                    <li>
                                        <strong>Areal Produksi (KELAPA SAWIT)</strong>
                                        Pengelolaan perkebunan kelapa sawit dengan standar industri terbaik.
                                    </li>
                                    <li>
                                        <strong>Areal Pembibitan Kelapa Sawit</strong>
                                        Pengembangan bibit unggul untuk mendukung produktivitas perkebunan.
                                    </li>
                                    <li>
                                        <strong>Mill (Pabrik Pengolahan)</strong>
                                        Produksi Minyak kelapa sawit (CPO), Inti Sawit (Kernel), dan Cangkang dengan kapasitas produksi optimal.
                                    </li>
                                    <li>
                                        <strong>Luas Areal HGU 8.308,88 Ha</strong>
                                        Area perkebunan yang dikelola secara berkelanjutan dan ramah lingkungan.
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Struktur Saham Tab -->
            <div class="tab-pane fade" id="struktur" role="tabpanel" aria-labelledby="struktur-tab">
                <h3>Struktur Kepemilikan Saham</h3>
                <div class="struktur-container">
                    <!-- Level 1 -->
                    <div class="struktur-row">
                        <div class="logo-kiri">
                            <img src="img/logo bumn 2.png" alt="BUMN">
                            <span>100%</span>
                            <div class="arrow"><i class="fas fa-chevron-down"></i></div>
                        </div>
                        <div class="keterangan-kanan">
                            Pemerintah Republik Indonesia<br><strong>cq. Kementerian BUMN</strong>
                        </div>
                    </div>

                    <!-- Level 2 -->
                    <div class="struktur-row">
                        <div class="logo-kiri">
                            <img src="img/logo mindid.png" alt="MIND ID">
                            <span>65,93%</span>
                            <div class="arrow"><i class="fas fa-chevron-down"></i></div>
                        </div>
                        <div class="keterangan-kanan">PT Mineral Industri Indonesia</div>
                    </div>

                    <!-- Level 3 -->
                    <div class="struktur-row">
                        <div class="logo-kiri">
                            <img src="img/logo bukitasam.png" alt="Bukit Asam">
                            <span>99,91%</span>
                            <div class="arrow"><i class="fas fa-chevron-down"></i></div>
                        </div>
                        <div class="keterangan-kanan">PT Bukit Asam Tbk</div>
                    </div>

                    <!-- Level 4 -->
                    <div class="struktur-row">
                        <div class="logo-kiri">
                            <img src="img/logo bmi.png" alt="BMI">
                            <span>99,99%</span>
                            <div class="arrow"><i class="fas fa-chevron-down"></i></div>
                        </div>
                        <div class="keterangan-kanan">PT Bukit Multi Investama</div>
                    </div>

                    <!-- Level 5 -->
                    <div class="struktur-row">
                        <div class="logo-kiri">
                            <img src="img/logo.png" alt="BSP">
                        </div>
                        <div class="keterangan-kanan">PT Bumi Sawindo Permai</div>
                    </div>
                </div>
            </div>
        </div>
    </main>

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
                        <div class="form-group mb-3">
                            <i class="fas fa-user form-icon"></i>
                            <input type="text" name="username" class="form-control" placeholder="Username" required autofocus>
                        </div>
                        <div class="form-group mb-4">
                            <i class="fas fa-lock form-icon"></i>
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>
                        <button type="submit" name="login" class="btn btn-primary-custom btn-block w-100" style="background-color: #28a745; color: white; border-radius: 50px; padding: 10px; font-weight: 600;">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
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
    <?php include 'includes/footer.php'; ?>