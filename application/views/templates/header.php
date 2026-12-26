<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= isset($title) ? $title : 'Dashboard'; ?> - Kedai Kopi Senja</title>
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
  <link href="<?= base_url('assets/css/nucleo-icons.css'); ?>" rel="stylesheet">
  <link href="<?= base_url('assets/css/nucleo-svg.css'); ?>" rel="stylesheet">
  <link href="<?= base_url('assets/css/argon-dashboard.css'); ?>" rel="stylesheet">
  <style>
    .print-only { display: none; }
    @media print {
      .no-print, #sidenav-main, .navbar-main { display: none !important; }
      .print-only { display: block !important; }
      body { background: #fff !important; }
      .main-content { margin-left: 0 !important; padding: 0 !important; }
      .container-fluid { padding: 0 !important; }
      .card { box-shadow: none !important; border: 1px solid #dee2e6 !important; }
    }
  </style>
</head>
<body class="g-sidenav-show bg-gray-100">
  <div class="min-height-300 bg-primary position-absolute w-100 no-print"></div>
