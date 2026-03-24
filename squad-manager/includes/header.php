<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

if (!isset($pageTitle)) {
  $pageTitle = 'Squad Manager';
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($pageTitle) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= APP_BASE ?>/assets/css/app.css?v=1" rel="stylesheet">
</head>
<body class="bg-body-tertiary">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-semibold" href="<?= APP_BASE ?>/pages/squad.php?team=main">Squad Manager</a>
    <div class="navbar-nav">
      <a class="nav-link" href="<?= APP_BASE ?>/pages/squad.php?team=main">Main Team</a>
      <a class="nav-link" href="<?= APP_BASE ?>/pages/squad.php?team=academy">Academy</a>
    </div>
  </div>
</nav>
<main class="container-fluid py-4">
