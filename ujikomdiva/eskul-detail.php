<!DOCTYPE html> <html lang="en"> <head> <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> <link rel="stylesheet" href="./vendor/bs/bs.min.css"> <link rel="stylesheet" href="style.css"> <title>SMKN 4 TASIKMALAYA</title> </head> <body> <nav class="navbar navbar-expand-lg bg-body-tertiary rounded-4 shadow p-3 mb-5 bg-body rounded sticky-top"> <div class="container"> <a class="navbar-brand"><img src="logosmk.jpg" width="15%" height="..."><b>SMKN 4 TASIKMALAYA</b></a> <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"> <span class="navbar-toggler-icon"></span> </button> <div class="collapse navbar-collapse" id="navbarSupportedContent"> <ul class="navbar-nav ms-auto mb-2 mb-lg-0 "> <li class="nav-item"> <a class="nav-link text" href="index.php">Beranda</a> </li> <li class="nav-item dropdown"> <a class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false"> Profil </a> <ul class="dropdown-menu"> <li><a class="dropdown-item" href="sejarah.php">Sejarah</a></li> <li> <hr class="dropdown-divider"> </li> <li><a class="dropdown-item" href="visi&misi.php">Visi & Misi</a></li> </ul> </li> <li class="nav-item"> <a class="nav-link " href="eskul.php">Ekstrakurikuler</a> </li> <li class="nav-item"> <a class="nav-link" href="galeri.php">Galeri</a> </li> </ul> </div> </div> </nav> <!-- TUTUP NAV -->
<?php
// Ambil nama eskul dari URL
$namaEskul = isset($_GET['nama']) ? htmlspecialchars($_GET['nama']) : 'Tidak Diketahui';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $namaEskul ?> - Ekstrakurikuler SMKN 4</title>
    <link rel="stylesheet" href="vendor/bs/bs.min.css">
</head>
<body>

<!-- Navbar sederhana -->
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a href="eskul.php" class="btn btn-light btn-sm">← Kembali ke Daftar Ekstrakurikuler</a>
        <span class="navbar-text text-white">Detail Ekstrakurikuler</span>
    </div>
</nav>

<!-- Konten detail eskul -->
<div class="container my-5">
    <div class="text-center mb-4">
        <h1><?= strtoupper($namaEskul) ?></h1>
        <hr class="w-25 mx-auto">
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            
        </div>
    </div>

    <div class="row mt-4 justify-content-center">
        <div class="col-md-8">
            <p class="lead text-center">
                Ini adalah halaman detail dari ekstrakurikuler <strong><?= $namaEskul ?></strong>. 
                
            </p>

            <!-- Dummy isi / bisa diambil dari database -->
            <div class="card mt-4">
                <div class="card-body">
                    <h5>Deskripsi Kegiatan</h5>
                    <p>Ekstrakurikuler <strong><?= $namaEskul ?></strong> merupakan salah satu kegiatan siswa yang bertujuan
                     untuk mengembangkan minat dan bakat di bidang tersebut.Kegiatan dilaksanakan setiap minggu dan
                      terbuka untuk semua siswa.</p>

                    <h5>Jadwal Latihan</h5>
                    <ul>
                        <li>Hari: Setiap Jumat</li>
                        <li>Waktu: 14.00 - 16.00 WIB</li>
                        <li>Tempat: Lapangan Sekolah / Ruang Ekstrakurikuler</li>
                    </ul>

                    <h5>Kontak Pembina</h5>
                    <p>Pak Budi - <a href="mailto:budiekskul@smkn4tsm.sch.id">budiekskul@smkn4tsm.sch.id</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-3">
    <small>&copy; <?= date('Y') ?> SMKN 4 Tasikmalaya. Ekstrakurikuler <?= $namaEskul ?>.</small>
</footer>

</body>
</html>
