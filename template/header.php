<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="<?= e($baseUrl) ?>/style.css" rel="stylesheet" type="text/css">
<<<<<<< HEAD
<title>Lab10Web</title>
</head>
<body>
<header class="topbar"><h1>Aplikasi Modular PHP</h1><span>Lab10Web &bull; Praktikum Pemrograman Web</span></header>
=======
<title>Aplikasi Modular - Praktikum 11</title>
</head>
<body>
<header class="topbar"><h1>Aplikasi Modular PHP</h1><span>Praktikum 11 &bull; Autentikasi &amp; Manajemen Sesi</span>
<?php if (Auth::check()): ?><span class="whoami"><?= e(Auth::user()["nama"]) ?> (<?= e(Auth::user()["role"]) ?>)</span><?php endif; ?>
</header>
>>>>>>> origin/main
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
<?php if (!empty($_SESSION["flash"])): $fl = $_SESSION["flash"]; unset($_SESSION["flash"]); ?>
<div class="alert <?= e($fl["type"]) ?>"><?= e($fl["msg"]) ?></div>
<?php endif; ?>
