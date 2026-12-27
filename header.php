<?php require_login(); $page = basename($_SERVER['PHP_SELF']); ?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#123d2d"><title><?=e($title ?? 'SPK Makanan Sehat')?></title><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="assets/style.css"></head><body>
<aside class="sidebar"><div class="logo"><span class="logo-mark">🥗</span><span>NutriDecision<small>SMART FOOD CHOICE</small></span></div><div class="nav-label">MENU UTAMA</div><nav>
<a class="<?=$page==='dashboard.php'?'active':''?>" href="dashboard.php"><span class="nav-icon">⌂</span>Dashboard</a>
<a class="<?=$page==='foods.php'?'active':''?>" href="foods.php"><span class="nav-icon">🍎</span>Data Makanan</a>
<a class="<?=$page==='criteria.php'?'active':''?>" href="criteria.php"><span class="nav-icon">⚖</span>Kriteria & Bobot</a>
<a class="<?=$page==='ranking.php'?'active':''?>" href="ranking.php"><span class="nav-icon">🏆</span>Hasil Perankingan</a>
</nav><div class="side-bottom"><a href="logout.php"><span class="nav-icon">↪</span>Keluar dari aplikasi</a></div></aside>
<main class="main"><header class="topbar"><div><span class="eyebrow">SISTEM PENDUKUNG KEPUTUSAN</span><h2><?=e($title ?? 'Dashboard')?></h2></div><div class="user"><span class="user-avatar">♙</span><?=e($_SESSION['full_name'] ?? 'Admin')?></div></header>
