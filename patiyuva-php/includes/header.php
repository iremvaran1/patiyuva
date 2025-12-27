<?php
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/../config/app.php";

if (!isset($pageTitle)) $pageTitle = "PatiYuva";
if (!isset($layout)) $layout = "container"; // 'container' | 'full'
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($pageTitle) ?> | PatiYuva</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>

<body class="<?= htmlspecialchars($pageClass ?? '') ?>">

<header class="topbar">
  <a class="brand" href="<?= BASE_URL ?>/public/index.php" aria-label="PatiYuva Ana Sayfa">
    🐾 <span>PatiYuva</span>
  </a>

  <nav class="navlinks" aria-label="Ana Menü">
    <a href="<?= BASE_URL ?>/public/index.php">Ana Sayfa</a>
    <a href="<?= BASE_URL ?>/public/animals.php">Sahiplen</a>
    <a href="<?= BASE_URL ?>/public/about.php">Hakkımızda</a>
    <a href="<?= BASE_URL ?>/public/feeding.php">Beslenme Rehberi</a>
  </nav>

  <div class="topbar-actions">
    <?php if (isLoggedIn()): ?>
      <div class="user-chip">
        <span class="user-name"><?= htmlspecialchars($_SESSION["user"]["name"] ?? "Kullanıcı") ?></span>
        <a class="btn btn-sm" href="<?= BASE_URL ?>/public/logout.php">Çıkış</a>
      </div>
    <?php else: ?>
      <button id="userBtn" class="icon-btn" aria-label="Hesap menüsü">👤</button>

      <div id="userPanel" class="user-panel hidden" role="dialog" aria-label="Hesap Paneli">
        <div class="panel-header">
          <strong>Hesap</strong>
          <button id="closePanel" class="icon-btn" aria-label="Kapat">✕</button>
        </div>
        <div class="panel-body">
          <a class="btn w-100" href="<?= BASE_URL ?>/public/login.php">Giriş Yap</a>
          <a class="btn btn-outline w-100" href="<?= BASE_URL ?>/public/register.php">Kayıt Ol</a>
        </div>
      </div>
    <?php endif; ?>
  </div>
</header>

<?php if ($layout === "container"): ?>
  <div class="container">
<?php endif; ?>
