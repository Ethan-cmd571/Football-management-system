<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

if (!isset($pageTitle)) $pageTitle = "Squad Manager";
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($pageTitle) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= defined('APP_BASE') ? APP_BASE : '/squad-manager' ?>/assets/css/app.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?= defined('APP_BASE') ? APP_BASE : '/squad-manager' ?>/">Squad Manager</a>
    <div class="navbar-nav">
      <a class="nav-link" href="<?= defined('APP_BASE') ? APP_BASE : '/squad-manager' ?>/pages/squad.php?team=main">Main Team</a>
      <a class="nav-link" href="<?= defined('APP_BASE') ? APP_BASE : '/squad-manager' ?>/pages/squad.php?team=academy">Academy</a>
      <a class="nav-link" href="<?= defined('APP_BASE') ? APP_BASE : '/squad-manager' ?>/pages/lineup.php?team=main">Lineups</a>
    </div>
  </div>
</nav>
<main class="container-fluid p-3">
