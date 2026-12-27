<?php
require_once 'config.php'; require_login();
$title = 'Dashboard';
$foodCount = (int)$pdo->query('SELECT COUNT(*) FROM foods')->fetchColumn();
$criteriaCount = (int)$pdo->query('SELECT COUNT(*) FROM criteria')->fetchColumn();
$weights = (float)$pdo->query('SELECT COALESCE(SUM(weight),0) FROM criteria')->fetchColumn();
require 'partials/header.php';
?>
<section class="welcome"><div><span class="eyebrow light">SELAMAT DATANG DI NUTRIDE​CISION</span><h1>Pilih makanan lebih cerdas, berdasarkan data nutrisi.</h1><p>Bandingkan berbagai alternatif makanan menggunakan metode Simple Additive Weighting (SAW), dengan proses penilaian yang lebih terstruktur dan transparan.</p><a class="btn white" href="ranking.php">Lihat hasil perankingan <span>→</span></a></div><div class="welcome-icon">🥗</div></section>
<div class="stats">
<article class="stat"><div class="stat-head"><span>Alternatif makanan</span><span class="stat-icon">🍎</span></div><strong><?=e($foodCount)?></strong><small>Total pilihan makanan yang dibandingkan</small></article>
<article class="stat"><div class="stat-head"><span>Kriteria penilaian</span><span class="stat-icon">⚖</span></div><strong><?=e($criteriaCount)?></strong><small>Parameter kandungan nutrisi</small></article>
<article class="stat"><div class="stat-head"><span>Total bobot kriteria</span><span class="stat-icon">◈</span></div><strong><?=number_format($weights,2,',','.')?></strong><small><?=abs($weights-1)<0.0001?'Total bobot sudah sesuai':'Periksa kembali, total ideal adalah 1,00'?></small></article>
</div>
<section class="panel"><div class="panel-head"><div><h3>Alur penggunaan aplikasi</h3><p class="muted">Ikuti empat langkah berikut untuk memperoleh hasil rekomendasi.</p></div></div><div class="steps"><div><b>01</b><strong>Input alternatif</strong><span>Tambahkan makanan beserta nilai kandungan nutrisinya.</span></div><div><b>02</b><strong>Atur kriteria</strong><span>Tentukan bobot dan jenis kriteria benefit atau cost.</span></div><div><b>03</b><strong>Proses perhitungan</strong><span>Sistem melakukan normalisasi dan pembobotan dengan metode SAW.</span></div><div><b>04</b><strong>Lihat hasil</strong><span>Bandingkan nilai preferensi untuk mengetahui peringkat alternatif.</span></div></div></section>
<div class="notice"><b>Catatan penggunaan:</b> data nutrisi bawaan merupakan data contoh untuk demonstrasi aplikasi, bukan rekomendasi medis. Untuk keperluan laporan, gunakan data yang telah divalidasi dari sumber tepercaya, dengan ukuran porsi dan satuan yang konsisten.</div>
<?php require 'partials/footer.php'; ?>
