<html>
<head>
    <title>11240004 - Website Pribadi</title>
    <style>
        /* ====== Global Style ====== */
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            color: #333;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* ====== Header ====== */
        header img {
            width: 100%;
            height: 180px; /* biar tidak kepotong */
            display: block;
        }

        /* ====== Layout ====== */
        .container {
            display: flex;
            min-height: 70vh;
        }

        /* ====== Sidebar Menu ====== */
        nav {
            width: 220px;
            background-color: #1a1a1a; 
            color: white;
            padding-top: 25px;
            flex-shrink: 0;
        }

        nav h3 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 18px;
            letter-spacing: 1px;
        }

        nav a {
            display: block;
            padding: 12px 20px;
            color: white;
            border-left: 5px solid transparent;
            transition: all 0.3s ease;
        }

        nav a:hover {
            background-color: #333333; 
            border-left: 5px solid #ffcc00; 
        }

        /* ====== Content ====== */
        main {
            flex: 1;
            padding: 50px;
            background-color: #ffffff;
            box-shadow: inset 0 0 10px rgba(0,0,0,0.05);
        }

        .welcome-box {
            max-width: 850px;
            margin: auto;
            background: #fff;
            padding: 40px 50px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            line-height: 1.7;
        }

        .welcome-box h2 {
            color: #1e3c72;
            text-align: center;
            margin-bottom: 20px;
            font-size: 24px;
        }

        .welcome-box p {
            text-align: justify;
            color: #444;
            font-size: 16px;
        }

        /* ====== Footer ====== */
        footer img {
            width: 100%;
            height: 120px;
            display: block;
        }

        footer p {
            text-align: center;
            background: #1a1a1a;
            color: white;
            margin: 0;
            padding: 12px 0;
            font-size: 14px;
        }

        /* ====== Responsive ====== */
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
            nav {
                width: 100%;
                text-align: center;
            }
            main {
                padding: 25px;
            }
            .welcome-box {
                padding: 25px;
            }
        }
    </style>
</head>
<body>

    <!-- Header Image -->
    <header>
        <img src="images/header.jpg" alt="Header Website">
    </header>

    <!-- Container -->
    <div class="container">
        <!-- Sidebar Menu -->
        <nav>
            <h3>MENU</h3>
            <a href="index.php">🏠 Beranda</a>
            <a href="index.php?menu=profil">👤 Profil</a>
            <a href="index.php?menu=cv">📄 Curriculum Vitae</a>
            <a href="index.php?menu=galeri">🖼 Galeri</a>
        </nav>

        <!-- Main Content -->
        <main>
            <?php
            if (isset($_GET['menu'])) {
                if ($_GET['menu'] == 'cv') {
                    include 'cv.html';
                } elseif ($_GET['menu'] == 'profil') {
                    include 'profil.html';
                } elseif ($_GET['menu'] == 'galeri') {
                    include 'galeri.html';
                } else {
                    echo "<div class='welcome-box'>
                            <h2>Selamat Datang di Website Pribadi Saya</h2>
                            <p>Halo, saya <b>Ricardo Rasya M Firdaus</b> — mahasiswa <b>Teknik Informatika</b> di <b>STMIK DCI</b>. Website ini saya buat sebagai wadah untuk memperkenalkan diri dan menampilkan perjalanan saya di dunia teknologi informasi.</p>
                            <p>Di dalam website ini, Anda dapat menemukan informasi mengenai profil saya, <i>Curriculum Vitae</i>, serta dokumentasi beberapa proyek dan kegiatan yang telah saya kerjakan. Setiap halaman dirancang untuk mencerminkan semangat dan ketekunan saya dalam belajar, berinovasi, dan berkembang di bidang teknologi.</p>
                            <p>Saya berharap website ini tidak hanya menjadi media perkenalan, tetapi juga menjadi inspirasi bagi siapa pun yang ingin menapaki jalur karier di dunia digital. Terima kasih telah berkunjung!</p>
                          </div>";
                }
            } else {
                echo "<div class='welcome-box'>
                        <h2>Selamat Datang di Website Pribadi Saya</h2>
                        <p>Halo, saya <b>Ricardo Rasya M Firdaus</b> — mahasiswa <b>Teknik Informatika</b> di <b>STMIK DCI</b>. Website ini saya buat sebagai wadah untuk memperkenalkan diri dan menampilkan perjalanan saya di dunia teknologi informasi.</p>
                        <p>Di dalam website ini, Anda dapat menemukan informasi mengenai profil saya, <i>Curriculum Vitae</i>, serta dokumentasi beberapa proyek dan kegiatan yang telah saya kerjakan. Setiap halaman dirancang untuk mencerminkan semangat dan ketekunan saya dalam belajar, berinovasi, dan berkembang di bidang teknologi.</p>
                        <p>Saya berharap website ini tidak hanya menjadi media perkenalan, tetapi juga menjadi inspirasi bagi siapa pun yang ingin menapaki jalur karier di dunia digital. Terima kasih telah berkunjung!</p>
                      </div>";
            }
            ?>
        </main>
    </div>

    <!-- Footer Image -->
    <footer>
        <img src="images/footer.jpg" alt="Footer Website">
        <p>&copy; 2025 Ricardo Rasya M Firdaus | Teknik Informatika</p>
    </footer>

</body>
</html>