<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Profile - Denis Hermanda Pratama</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
            padding: 20px;
            padding-bottom: 100px; /* Tambah padding untuk ruang navbar floating */
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header {
            background-color: #2c3e50;
            color: white;
            text-align: center;
            padding: 30px 20px;
        }

        .header h1 {
            font-size: 2.2rem;
            margin-bottom: 5px;
        }

        .header h2 {
            font-size: 1.6rem;
            font-weight: 400;
            margin-bottom: 15px;
        }

        .profile-container {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 15px;
        }

        .profile-photo {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 5px solid white;
            overflow: hidden;
            margin-right: 20px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
        }

        .profile-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-info {
            text-align: left;
        }

        .profile-info h3 {
            font-size: 1.5rem;
            margin-bottom: 5px;
        }

        .profile-title {
            color: #ecf0f1;
            font-style: italic;
        }

        .main-content {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 30px;
            padding: 30px;
        }

        .sidebar {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
        }

        .content {
            padding: 10px;
        }

        .section {
            margin-bottom: 25px;
            scroll-margin-top: 20px;
        }

        .section h3 {
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 8px;
            margin-bottom: 15px;
            font-size: 1.3rem;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 12px;
        }

        .contact-item i {
            color: #3498db;
            margin-right: 10px;
            width: 20px;
        }

        .skills-list {
            list-style: none;
        }

        .skill-item {
            margin-bottom: 10px;
        }

        .skill-name {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .skill-bar {
            height: 8px;
            background-color: #e0e0e0;
            border-radius: 4px;
            overflow: hidden;
        }

        .skill-level {
            height: 100%;
            background-color: #3498db;
            border-radius: 4px;
        }

        .hobby-tag {
            display: inline-block;
            background-color: #e3f2fd;
            color: #1976d2;
            padding: 5px 12px;
            border-radius: 20px;
            margin-right: 8px;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .education-item {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .education-item:last-child {
            border-bottom: none;
        }

        .education-item h4 {
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .education-period {
            color: #7f8c8d;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }

        .experience-item {
            margin-bottom: 20px;
        }

        .experience-item h4 {
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .experience-period {
            color: #3498db;
            font-weight: 500;
            margin-bottom: 8px;
            display: inline-block;
        }

        .info-list {
            list-style: none;
            padding-left: 5px;
        }

        .info-list li {
            margin-bottom: 8px;
            position: relative;
            padding-left: 20px;
        }

        .info-list li:before {
            content: "✓";
            color: #27ae60;
            position: absolute;
            left: 0;
        }

        .footer {
            background-color: #2c3e50;
            color: white;
            text-align: center;
            padding: 20px;
            font-size: 0.9rem;
        }

        /* NAVBAR MENGAMBANG DI TENGAH BAWAH */
        .floating-navbar {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            background-color: rgba(52, 73, 94, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 50px;
            padding: 10px 20px;
            z-index: 1000;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.1);
            min-width: 300px;
            max-width: 90%;
            transition: all 0.3s ease;
        }

        .floating-navbar:hover {
            background-color: rgba(52, 73, 94, 1);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }

        .floating-navbar-list {
            display: flex;
            justify-content: space-between;
            align-items: center;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .floating-navbar-item {
            flex: 1;
            text-align: center;
        }

        .floating-navbar-link {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            padding: 8px 12px;
            font-weight: 500;
            transition: all 0.3s ease;
            border-radius: 30px;
            position: relative;
        }

        .floating-navbar-link:hover {
            background-color: rgba(52, 152, 219, 0.2);
            transform: translateY(-3px);
        }

        .floating-navbar-link.active {
            background-color: rgba(52, 152, 219, 0.3);
        }

        .floating-navbar-link.active::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background-color: #3498db;
        }

        .floating-navbar-link i {
            font-size: 1.2rem;
            margin-bottom: 3px;
            transition: all 0.3s ease;
        }

        .floating-navbar-link:hover i {
            transform: scale(1.2);
        }

        .floating-navbar-link span {
            font-size: 0.7rem;
            opacity: 0.9;
            transition: all 0.3s ease;
        }

        .floating-navbar-link:hover span {
            opacity: 1;
            font-weight: 600;
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            body {
                padding: 10px;
                padding-bottom: 100px;
            }
            
            .main-content {
                grid-template-columns: 1fr;
                padding: 20px;
                gap: 20px;
            }
            
            .profile-container {
                flex-direction: column;
                text-align: center;
            }
            
            .profile-photo {
                margin-right: 0;
                margin-bottom: 15px;
                width: 120px;
                height: 120px;
            }
            
            .profile-info {
                text-align: center;
            }
            
            .profile-info h3 {
                font-size: 1.3rem;
            }
            
            .sidebar {
                order: 2;
            }
            
            .content {
                order: 1;
            }
            
            /* Floating Navbar Mobile */
            .floating-navbar {
                bottom: 20px;
                padding: 8px 15px;
                min-width: 280px;
                border-radius: 40px;
            }
            
            .floating-navbar-link {
                padding: 6px 8px;
            }
            
            .floating-navbar-link i {
                font-size: 1.1rem;
            }
            
            .floating-navbar-link span {
                font-size: 0.65rem;
            }
        }

        @media (max-width: 576px) {
            .header {
                padding: 20px 15px;
            }
            
            .header h1 {
                font-size: 1.8rem;
            }
            
            .header h2 {
                font-size: 1.2rem;
            }
            
            .profile-photo {
                width: 100px;
                height: 100px;
                border-width: 3px;
            }
            
            .main-content {
                padding: 15px;
            }
            
            .section h3 {
                font-size: 1.2rem;
            }
            
            .hobby-tag {
                font-size: 0.8rem;
                padding: 4px 10px;
                margin-right: 5px;
                margin-bottom: 6px;
            }
            
            .footer {
                padding: 15px;
                font-size: 0.8rem;
            }
            
            /* Floating Navbar Small */
            .floating-navbar {
                bottom: 15px;
                padding: 6px 12px;
                min-width: 250px;
                border-radius: 35px;
            }
            
            .floating-navbar-link {
                padding: 5px 6px;
            }
            
            .floating-navbar-link i {
                font-size: 1rem;
                margin-bottom: 2px;
            }
            
            .floating-navbar-link span {
                font-size: 0.6rem;
            }
        }

        @media (max-width: 400px) {
            .contact-item {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .contact-item i {
                margin-bottom: 5px;
            }
            
            /* Floating Navbar Extra Small */
            .floating-navbar {
                min-width: 220px;
                padding: 5px 10px;
            }
            
            .floating-navbar-link {
                padding: 4px 4px;
            }
            
            .floating-navbar-link i {
                font-size: 0.9rem;
            }
            
            .floating-navbar-link span {
                display: none; /* Sembunyikan teks di layar sangat kecil */
            }
        }
    </style>
</head>
<body>
    <?php
    // Data pribadi
    $nama = "Denis Hermanda Pratama";
    $tempat_lahir = "Bandung Barat";
    $tanggal_lahir = "05-05-2009";
    $alamat = "Kab. Bandung Barat, Kec. Ngamprah, DS. Cempaka, JL. Cimareme, RT05 RW02";
    
    // Foto profil
    $foto_url = "denot.jpeg";
    
    // Data pendidikan
    $pendidikan = [
        ['tingkat' => 'SD', 'sekolah' => 'SDN 1 Cipeundeuy', 'tahun' => '2015-2021'],
        ['tingkat' => 'SMP', 'sekolah' => 'SMPN 1 Padalarang', 'tahun' => '2021-2024'],
        ['tingkat' => 'SMK', 'sekolah' => 'SMK TI GARNUS', 'jurusan' => 'Rekayasa Perangkat Lunak', 'tahun' => '2024-Sekarang']
    ];
    
    // Data keterampilan
    $keterampilan = [
        ['nama' => 'PHP', 'level' => 40],
        ['nama' => 'HTML/CSS', 'level' => 75],
        ['nama' => 'JavaScript', 'level' => 50],
        ['nama' => 'Desain Grafis', 'level' => 50],
        ['nama' => 'Analisis', 'level' => 90]
    ];
    
    // Data kontak
    $kontak = [
        ['icon' => 'fa-envelope', 'label' => 'Email', 'value' => 'denis.hermanda@example.com'],
        ['icon' => 'fa-phone', 'label' => 'Telepon', 'value' => '+62 812-3456-7890'],
        ['icon' => 'fa-map-marker-alt', 'label' => 'Alamat', 'value' => $alamat],
        ['icon' => 'fa-calendar-alt', 'label' => 'TTL', 'value' => $tempat_lahir . ', 5 Mei 2009']
    ];
    
    // Data hobi
    $hobi = ['Membaca', 'Programming', 'Fotografi', 'Bermain Game', 'Olahraga'];
    
    // Hitung usia
    $usia = date('Y') - 2009;
    ?>
    
    <div class="container">
        <!-- Header dengan Foto -->
        <header class="header">
            <h2><?php echo $nama; ?></h2>
            
            <div class="profile-container">
                <div class="profile-photo">
                    <img src="<?php echo $foto_url; ?>" alt="Foto Denis Hermanda Pratama">
                </div>
                <div class="profile-info">
                    <h3><?php echo $nama; ?></h3>
                    <p class="profile-title">Pelajar & Developer Pemula</p>
                </div>
            </div>
        </header>
        
        <!-- Konten Utama -->
        <main class="main-content">
            <!-- Sidebar -->
            <aside class="sidebar">
                <!-- Kontak -->
                <div class="section" id="kontak">
                    <h3>Kontak</h3>
                    <?php foreach ($kontak as $item): ?>
                    <div class="contact-item">
                        <i class="fas <?php echo $item['icon']; ?>"></i>
                        <div>
                            <div><?php echo $item['label']; ?>:</div>
                            <div><?php echo $item['value']; ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Keterampilan -->
                <div class="section" id="keterampilan">
                    <h3>Keterampilan</h3>
                    <ul class="skills-list">
                        <?php foreach ($keterampilan as $skill): ?>
                        <li class="skill-item">
                            <span class="skill-name"><?php echo $skill['nama']; ?></span>
                            <div class="skill-bar">
                                <div class="skill-level" style="width: <?php echo $skill['level']; ?>%"></div>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <!-- Hobi -->
                <div class="section" id="hobi">
                    <h3>Hobi</h3>
                    <div>
                        <?php foreach ($hobi as $hobi_item): ?>
                        <span class="hobby-tag"><?php echo $hobi_item; ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </aside>
            
            <!-- Konten Utama -->
            <div class="content">
                <!-- Tentang Saya -->
                <div class="section" id="tentang">
                    <h3>Tentang Saya</h3>
                    <p>Saya adalah seorang pelajar yang antusias dalam dunia teknologi dan pemrograman. Lahir di Bandung Barat pada tanggal 5 Mei 2009, saat ini sedang menempuh pendidikan di SMK dengan jurusan Rekayasa Perangkat Lunak.</p>
                    <p>Saya memiliki ketertarikan yang besar dalam pengembangan web dan ingin terus mengembangkan keterampilan di bidang teknologi informasi untuk menjadi web developer yang handal di masa depan.</p>
                </div>
                
                <!-- Pendidikan -->
                <div class="section" id="pendidikan">
                    <h3>Pendidikan</h3>
                    <?php foreach ($pendidikan as $edu): ?>
                    <div class="education-item">
                        <h4><?php echo $edu['sekolah']; ?></h4>
                        <div class="education-period"><?php echo $edu['tahun']; ?></div>
                        <div><?php echo $edu['tingkat']; ?><?php if(isset($edu['jurusan'])) echo ' - ' . $edu['jurusan']; ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Pengalaman -->
                <div class="section" id="pengalaman">
                    <h3>Pengalaman</h3>
                    <div class="experience-item">
                        <h4>membuat game berbasis web/mobile dan menggunakan HTML,CSS,PHP</h4>
                        <span class="experience-period">2023 - Sekarang</span>
                        <p>membuat game sederhana menggunakan HTML, CSS, dan PHP.</p>
                    </div>
                    <div class="experience-item">
                        <h4>Membuat Kelola Data Barang</h4>
                        <span class="experience-period">2022 - 2023</span>
                        <p>membuat kelola data barang sederhana menggunakan php.</p>
                    </div>
                </div>
                
                <!-- Informasi Tambahan -->
                <div class="section" id="informasi">
                    <h3>Informasi Tambahan</h3>
                    <ul class="info-list">
                        <li>Usia: <?php echo $usia; ?> tahun</li>
                        <li>Status: Pelajar SMK</li>
                        <li>Siap belajar hal baru dan bekerja dalam tim</li>
                        <li>mampu beradaptasi</li>
                        <li>Bersemangat dalam mempelajari teknologi baru</li>
                    </ul>
                </div>
            </div>
        </main>
        
        <!-- Footer -->
        <footer class="footer">
            <p>&copy; <?php echo date('Y'); ?> - <?php echo $nama; ?>. CV Profile.</p>
            <p>Terakhir diperbarui: <?php echo date('d F Y'); ?></p>
        </footer>
    </div>
    
    <!-- FLOATING NAVBAR DI TENGAH BAWAH -->
    <nav class="floating-navbar">
        <ul class="floating-navbar-list">
            <li class="floating-navbar-item">
                <a href="#tentang" class="floating-navbar-link active">
                    <i class="fas fa-user"></i>
                    <span>Tentang</span>
                </a>
            </li>
            <li class="floating-navbar-item">
                <a href="#pendidikan" class="floating-navbar-link">
                    <i class="fas fa-graduation-cap"></i>
                    <span>Pendidikan</span>
                </a>
            </li>
            <li class="floating-navbar-item">
                <a href="#pengalaman" class="floating-navbar-link">
                    <i class="fas fa-briefcase"></i>
                    <span>Pengalaman</span>
                </a>
            </li>
            <li class="floating-navbar-item">
                <a href="#keterampilan" class="floating-navbar-link">
                    <i class="fas fa-code"></i>
                    <span>Keterampilan</span>
                </a>
            </li>
            <li class="floating-navbar-item">
                <a href="#kontak" class="floating-navbar-link">
                    <i class="fas fa-address-book"></i>
                    <span>Kontak</span>
                </a>
            </li>
        </ul>
    </nav>

    <script>
        // Smooth scrolling untuk floating navbar
        document.querySelectorAll('.floating-navbar-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 20,
                        behavior: 'smooth'
                    });
                    
                    // Update active state pada navbar
                    document.querySelectorAll('.floating-navbar-link').forEach(item => {
                        item.classList.remove('active');
                    });
                    this.classList.add('active');
                }
            });
        });
        
        // Update active navbar link berdasarkan scroll position
        window.addEventListener('scroll', function() {
            const sections = document.querySelectorAll('.section');
            const navLinks = document.querySelectorAll('.floating-navbar-link');
            
            let current = '';
            
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (scrollY >= (sectionTop - 150)) {
                    current = section.getAttribute('id');
                }
            });
            
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + current) {
                    link.classList.add('active');
                }
            });
            
            // Floating navbar hide/show based on scroll direction
            const floatingNavbar = document.querySelector('.floating-navbar');
            if (window.innerWidth > 768) {
                if (scrollY > 100) {
                    floatingNavbar.style.bottom = '30px';
                    floatingNavbar.style.opacity = '1';
                } else {
                    floatingNavbar.style.bottom = '10px';
                    floatingNavbar.style.opacity = '0.9';
                }
            }
        });
        
        // Handle floating navbar visibility on mobile
        function handleFloatingNavbar() {
            const floatingNavbar = document.querySelector('.floating-navbar');
            
            if (window.innerWidth <= 400) {
                // Sembunyikan teks, hanya tampilkan ikon di layar kecil
                const navbarTexts = document.querySelectorAll('.floating-navbar-link span');
                navbarTexts.forEach(text => {
                    text.style.display = 'none';
                });
            } else {
                // Tampilkan teks di layar yang lebih besar
                const navbarTexts = document.querySelectorAll('.floating-navbar-link span');
                navbarTexts.forEach(text => {
                    text.style.display = 'block';
                });
            }
        }
        
        // Panggil fungsi saat load dan resize
        window.addEventListener('load', handleFloatingNavbar);
        window.addEventListener('resize', handleFloatingNavbar);
    </script>
</body>
</html>