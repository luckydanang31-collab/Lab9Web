<?php $currentPage = $page ?? ''; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Praktikum 9 - PHP Modular</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
    <header>
        <h1>Aplikasi PHP Modular</h1>
        <p>Modularisasi Template, Function, Whitelist Routing &amp; Integrasi CRUD</p>
    </header>
    <nav>
        <a href="index.php?page=dashboard" class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
        <a href="index.php?page=home" class="<?= $currentPage === 'home' ? 'active' : '' ?>">Home</a>
        <a href="index.php?page=profil" class="<?= $currentPage === 'profil' ? 'active' : '' ?>">Profil</a>
        <a href="index.php?page=kontak" class="<?= $currentPage === 'kontak' ? 'active' : '' ?>">Kontak</a>
        <a href="index.php?page=helper" class="<?= $currentPage === 'helper' ? 'active' : '' ?>">Demo Helper</a>
        <a href="index.php?page=user/list" class="<?= str_starts_with($currentPage, 'user/') ? 'active' : '' ?>">Data User</a>
    </nav>
    <main>