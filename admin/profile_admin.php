<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Admin - PT. BSP Approval System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Reset dan variabel */
        :root {
            --primary-color: #ff6b35;
            --secondary-color: #2d3e50;
            --accent-color: #00a896;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --border-radius: 8px;
            --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f0f2f5;
            color: var(--dark-color);
        }
        
        /* Header */
        .header {
            background-color: var(--secondary-color);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--box-shadow);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .logo img {
            width: 120px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }
        
        /* Navigation */
        .sidebar {
            background-color: var(--secondary-color);
            width: 250px;
            height: calc(100vh - 72px);
            position: fixed;
            left: 0;
            padding: 1rem 0;
        }
        
        .nav-item {
            display: flex;
            align-items: center;
            padding: 0.8rem 1.5rem;
            color: white;
            text-decoration: none;
            gap: 0.8rem;
            transition: var(--transition);
            border-left: 4px solid transparent;
        }
        
        .nav-item:hover, .nav-item.active {
            background-color: rgba(255, 255, 255, 0.1);
            border-left: 4px solid var(--primary-color);
        }
        
        .nav-item i {
            width: 20px;
            text-align: center;
        }
        
        /* Main Content */
        .main-content {
            margin-left: 250px;
            padding: 2rem;
        }
        
        .page-title {
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
            color: var(--secondary-color);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .profile-card {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .profile-header {
            display: flex;
            align-items: center;
            gap: 2rem;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #eee;
        }
        
        .profile-picture {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background-color: #eee;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 2.5rem;
            color: #aaa;
            position: relative;
            overflow: hidden;
        }
        
        .profile-picture img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .profile-picture .change-picture {
            position: absolute;
            bottom: 0;
            width: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            color: white;
            text-align: center;
            padding: 0.3rem 0;
            font-size: 0.8rem;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .profile-picture .change-picture:hover {
            background-color: rgba(0, 0, 0, 0.8);
        }
        
        .profile-info h2 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }
        
        .profile-info .job-title {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 0.8rem;
        }
        
        .profile-info .last-login {
            font-size: 0.85rem;
            color: #777;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
        }
        
        .form-group {
            margin-bottom: 1.2rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--secondary-color);
        }
        
        .form-control {
            width: 100%;
            padding: 0.7rem 1rem;
            border: 1px solid #ddd;
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: var(--transition);
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(255, 107, 53, 0.2);
        }
        
        .form-actions {
            margin-top: 1.5rem;
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
        }
        
        .btn {
            padding: 0.7rem 1.5rem;
            border: none;
            border-radius: var(--border-radius);
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .btn-secondary {
            background-color: #e9ecef;
            color: var(--dark-color);
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }
        
        .btn-secondary:hover {
            background-color: #dde2e6;
        }
        
        .btn-primary:hover {
            background-color: #e85a2a;
        }
        
        .security-card {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 2rem;
        }
        
        .card-title {
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
            color: var(--secondary-color);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .password-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
        }
        
        .password-requirements {
            background-color: #f8f9fa;
            padding: 1rem;
            border-radius: var(--border-radius);
            border-left: 4px solid var(--accent-color);
            margin-top: 1rem;
        }
        
        .password-requirements h4 {
            margin-bottom: 0.8rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .password-requirements ul {
            padding-left: 1.5rem;
            font-size: 0.9rem;
            color: #666;
        }
        
        .password-requirements li {
            margin-bottom: 0.3rem;
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .form-grid, .password-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 60px;
            }
            
            .nav-item span {
                display: none;
            }
            
            .main-content {
                margin-left: 60px;
            }
            
            .profile-header {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="logo">
            <img src="../img/logo.png" alt="PT. BSP Logo">
        </div>
        <div class="user-info">
            <span>Selamat Datang, Admin</span>
            <div class="user-avatar">A</div>
        </div>
    </header>
    
    <!-- Sidebar -->
    <aside class="sidebar">
        <a href="dashboardadmin.php" class="nav-item">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>
        <a href="daftar_user.php" class="nav-item">
            <i class="fas fa-users"></i>
            <span>Manajemen User</span>
        </a>
        <a href="rekap.php" class="nav-item">
            <i class="fas fa-chart-bar"></i>
            <span>Rekap Data</span>
        </a>
        <a href="profile_admin.php" class="nav-item active">
            <i class="fas fa-user-circle"></i>
            <span>Profil</span>
        </a>
        <a href="pengaturan.php" class="nav-item">
            <i class="fas fa-cog"></i>
            <span>Pengaturan</span>
        </a>
        <a href="logout.php" class="nav-item">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </aside>
    
    <!-- Main Content -->
    <main class="main-content">
        <h1 class="page-title">
            <i class="fas fa-user-circle"></i> Profil Admin
        </h1>
        
        <!-- Profile Information -->
        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-picture">
                    <i class="fas fa-user"></i>
                    <div class="change-picture">Ubah Foto</div>
                </div>
                <div class="profile-info">
                    <h2>Admin Sistem</h2>
                    <div class="job-title">Administrator PT. BSP Approval System</div>
                    <div class="last-login">Login terakhir: 05 Mei 2025, 08:30 WIB</div>
                </div>
            </div>
            
            <form id="profile-form">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" class="form-control" value="admin" readonly>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" class="form-control" value="admin@ptbsp.com">
                    </div>
                    <div class="form-group">
                        <label for="fullname">Nama Lengkap</label>
                        <input type="text" id="fullname" class="form-control" value="Administrator Sistem">
                    </div>
                    <div class="form-group">
                        <label for="phone">No. Telepon</label>
                        <input type="tel" id="phone" class="form-control" value="081234567890">
                    </div>
                    <div class="form-group">
                        <label for="position">Jabatan</label>
                        <input type="text" id="position" class="form-control" value="Administrator Sistem">
                    </div>
                    <div class="form-group">
                        <label for="department">Departemen</label>
                        <input type="text" id="department" class="form-control" value="IT">
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
        
        <!-- Security Settings -->
        <div class="security-card">
            <h3 class="card-title">
                <i class="fas fa-lock"></i> Keamanan Akun
            </h3>
            
            <form id="security-form">
                <div class="password-grid">
                    <div class="form-group">
                        <label for="current-password">Password Saat Ini</label>
                        <input type="password" id="current-password" class="form-control">
                    </div>
                    <div></div>
                    <div class="form-group">
                        <label for="new-password">Password Baru</label>
                        <input type="password" id="new-password" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="confirm-password">Konfirmasi Password Baru</label>
                        <input type="password" id="confirm-password" class="form-control">
                    </div>
                </div>
                
                <div class="password-requirements">
                    <h4><i class="fas fa-info-circle"></i> Persyaratan Password</h4>
                    <ul>
                        <li>Minimal 8 karakter</li>
                        <li>Setidaknya memiliki 1 huruf kapital</li>
                        <li>Setidaknya memiliki 1 angka</li>
                        <li>Setidaknya memiliki 1 karakter khusus (@, !, #, $, dll)</li>
                    </ul>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary">Batal</button>
                    <button type="submit" class="btn btn-primary">Ubah Password</button>
                </div>
            </form>
        </div>
    </main>

    <script>
        // Form submission handling
        document.getElementById('profile-form').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Profil berhasil diperbarui!');
        });
        
        document.getElementById('security-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Simple validation
            const newPassword = document.getElementById('new-password').value;
            const confirmPassword = document.getElementById('confirm-password').value;
            
            if (newPassword !== confirmPassword) {
                alert('Password baru dan konfirmasi password tidak cocok!');
                return;
            }
            
            alert('Password berhasil diubah!');
        });
    </script>
</body>
</html>