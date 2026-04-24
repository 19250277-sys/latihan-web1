<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kota di Indonesia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="#">Kota Indonesia</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="#biodata">Biodata</a></li>
                <li class="nav-item"><a class="nav-link" href="#latihan1">Latihan 1</a></li>
                <li class="nav-item"><a class="nav-link" href="#latihan2">Latihan 2</a></li>
            </ul>
        </div>
    </div>
</nav>

<header class="bg-light py-5 mb-4">
    <div class="container text-center">
        <h1 class="display-6">Form Biodata dan Latihan</h1>
        <p class="lead mb-0">Isi biodata dan nilai tugas Anda, lalu lihat hasilnya.</p>
    </div>
</header>

<main class="container mb-5">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Menu</h5>
                    <div class="list-group">
                        <a class="list-group-item list-group-item-action active" href="#biodata">1. Biodata</a>
                        <a class="list-group-item list-group-item-action" href="#latihan1">2. Latihan 1</a>
                        <a class="list-group-item list-group-item-action" href="#latihan2">3. Latihan 2</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <form method="post" action="">
                <section id="biodata" class="mb-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h2 class="h5">Biodata</h2>
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama</label>
                                <input type="text" id="nama" name="nama" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="no_hp" class="form-label">Nomor HP</label>
                                <input type="tel" id="no_hp" name="no_hp" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="ttl" class="form-label">TTL</label>
                                <input type="date" id="ttl" name="ttl" class="form-control" required>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="latihan1" class="mb-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h2 class="h5">Latihan 1</h2>
                            <p class="text-muted">Masukkan nilai tugas untuk melihat hasilnya di Latihan 2.</p>
                            <div class="mb-3">
                                <label for="nilai_tugas_1" class="form-label">Nilai Tugas 1</label>
                                <input type="number" id="nilai_tugas_1" name="nilai_tugas_1" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="nilai_tugas_2" class="form-label">Nilai Tugas 2</label>
                                <input type="number" id="nilai_tugas_2" name="nilai_tugas_2" class="form-control" required>
                            </div>
                            <button type="submit" name="kirim" class="btn btn-primary">Kirim</button>
                        </div>
                    </div>
                </section>
            </form>

            <section id="latihan2">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="h5">Latihan 2</h2>
                        <p class="text-muted">Hasil input akan tampil di sini setelah tombol dikirim.</p>
                        <?php
                        if (isset($_POST['kirim'])) {
                            $nama = htmlspecialchars($_POST['nama']);
                            $no_hp = htmlspecialchars($_POST['no_hp']);
                            $ttl = htmlspecialchars($_POST['ttl']);
                            $nilai_tugas_1 = intval($_POST['nilai_tugas_1']);
                            $nilai_tugas_2 = intval($_POST['nilai_tugas_2']);
                            $total_nilai = $nilai_tugas_1 + $nilai_tugas_2;
                        ?>
                            <ul class="list-group">
                                <li class="list-group-item"><strong>Nama:</strong> <?= $nama ?></li>
                                <li class="list-group-item"><strong>Nomor HP:</strong> <?= $no_hp ?></li>
                                <li class="list-group-item"><strong>TTL:</strong> <?= $ttl ?></li>
                                <li class="list-group-item"><strong>Nilai Tugas 1:</strong> <?= $nilai_tugas_1 ?></li>
                                <li class="list-group-item"><strong>Nilai Tugas 2:</strong> <?= $nilai_tugas_2 ?></li>
                                <li class="list-group-item"><strong>Total Nilai:</strong> <?= $total_nilai ?></li>
                            </ul>
                        <?php } else { ?>
                            <div class="alert alert-secondary mb-0" role="alert">
                                Belum ada data yang dikirim. Isi formulir di atas lalu klik tombol <strong>Kirim</strong>.
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </section>
        </div>
    </div>
</main>

<footer class="bg-primary text-white text-center py-3">
    <div class="container">&copy; <?= date('Y') ?> Kota Indonesia</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>