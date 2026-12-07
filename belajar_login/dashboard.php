<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="theme.js?v=<?php echo filemtime(__DIR__ . '/theme.js'); ?>"></script>
  <link rel="icon" type="image/svg+xml" href="logo.svg">
  <title>Dashboard Live Tracking Bus</title>

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">

  <!-- Leaflet CSS -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

  <!-- CSS Dashboard -->
  <link rel="stylesheet" href="dashboard.css?v=<?php echo filemtime(__DIR__ . '/dashboard.css'); ?>" />
  <link rel="stylesheet" href="theme.css?v=<?php echo filemtime(__DIR__ . '/theme.css'); ?>">
</head>
<body>

  <?php $activePage = 'dashboard'; include 'dashboard_navbar.php'; ?>

  <!-- ============ KONTEN UTAMA ============ -->
  <div class="container">
    <div id="map"></div>

    <aside class="sidebar">
      <div class="sidebar-header">
        <h2>Status Armada</h2>
        <div class="stats">
          <div class="stat">
            <div class="label">Total Bus</div>
            <div class="value blue" id="statTotal">0</div>
          </div>
          <div class="stat">
            <div class="label">Aktif</div>
            <div class="value green" id="statActive">0</div>
          </div>
        </div>
      </div>

      <div class="bus-list" id="busList">
        <!-- Kartu bus akan diisi JavaScript -->
      </div>

      <div class="actions">
        <button class="btn btn-primary" id="btnCenter">Pusatkan Peta</button>
        <button class="btn btn-ghost" id="btnReload">Muat Ulang</button>
      </div>
    </aside>
  </div>

  <!-- ============ FOOTER ============ -->
  <footer>
    Dashboard ini membaca data dari server Colota Anda — pastikan server aktif dan Colota di ponsel pengemudi sedang melacak.
  </footer>

  <!-- Leaflet JS -->
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="script.js?v=<?php echo filemtime(__DIR__ . '/script.js'); ?>"></script>

</body>
</html>