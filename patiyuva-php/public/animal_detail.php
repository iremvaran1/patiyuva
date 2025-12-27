<?php
$pageTitle = "Hayvan Detayı";
$layout = "container";

include __DIR__ . "/../includes/header.php";
require_once __DIR__ . "/../config/db.php";

function h($s){
  return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8");
}

/* 🔴 ID KONTROL */
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
if ($id <= 0) {
  echo "<div class='container'><h3>Geçersiz ilan</h3></div>";
  include __DIR__ . "/../includes/footer.php";
  exit;
}

/* 🔎 HAYVANI ÇEK */
$stmt = $pdo->prepare("SELECT * FROM animals WHERE id = ?");
$stmt->execute([$id]);
$animal = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$animal) {
  echo "<div class='container'><h3>İlan bulunamadı</h3></div>";
  include __DIR__ . "/../includes/footer.php";
  exit;
}

/* VERİLER */
$name = $animal["name"];
$type = $animal["type"];
$age  = $animal["age"];
$desc = $animal["description"];
$img  = $animal["image"];

if ($img) {
  $imgSrc = BASE_URL . "/assets/img/" . $img;
} else {
  $imgSrc = BASE_URL . "/assets/img/pati.jpg";
}
?>

<section class="animal-detail">

  <a href="<?= BASE_URL ?>/public/animals.php" class="back-link">← Sahiplendirmeye dön</a>

  <div class="animal-detail-card">

    <!-- SOL GÖRSEL -->
    <div class="animal-image">
      <img src="<?= h($imgSrc) ?>" alt="<?= h($name) ?>">
    </div>

    <!-- SAĞ BİLGİ -->
    <div class="animal-info">
      <h1><?= h($name) ?></h1>

      <ul class="animal-meta">
        <li><b>Tür:</b> <?= h($type) ?></li>
        <?php if ($age): ?>
          <li><b>Yaş:</b> <?= h($age) ?></li>
        <?php endif; ?>
      </ul>

      <p class="animal-desc">
        <?= nl2br(h($desc)) ?>
      </p>

      <div class="animal-actions">
        <a href="<?= BASE_URL ?>/public/apply.php?animal_id=<?= $id ?>" class="btn">
          🐾 Sahiplenmek İstiyorum
        </a>
      </div>
    </div>

  </div>
</section>

<?php include __DIR__ . "/../includes/footer.php"; ?>
