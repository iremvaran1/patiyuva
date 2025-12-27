<?php
$pageTitle = "Ana Sayfa";
$pageClass = "home";
$layout = "full";

require_once __DIR__ . "/../config/db.php";
include __DIR__ . "/../includes/header.php";

/* En yeni 3 hayvanı çek */
$stmt = $pdo->prepare("SELECT * FROM animals ORDER BY id DESC LIMIT 3");
$stmt->execute();
$featuredAnimals = $stmt->fetchAll(PDO::FETCH_ASSOC);

function h($s){
  return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8");
}
?>

<!-- HERO -->
<section class="hero-wp" style="background-image:url('<?= BASE_URL ?>/assets/img/hero.jpg');">
  <div class="wrap hero-wp-inner">
    <div class="hero-wp-left">
      <div class="hero-wp-kicker">PatiYuva</div>

      <h1>Evcil Dostlarınıza<br>Güvenli Bir Yuva</h1>

      <p>
        İlanları incele, güvenle başvur. Şeffaf ve kontrollü sahiplendirme süreci.
      </p>

      <div class="hero-wp-cta">
        <a class="btn btn-primary" href="<?= BASE_URL ?>/public/animals.php">Sahiplen</a>
      </div>
    </div>
  </div>
</section>

<!-- NASIL ÇALIŞIR -->
<section class="section-white">
  <div class="wrap">
    <h2 class="sec-title">Nasıl Çalışır?</h2>
    <p class="sec-sub">Sadece 3 adımda güvenli sahiplendirme</p>

    <div class="wp-cards">
      <div class="wp-card">
        <h3>1) İlanı İncele</h3>
        <p>Sana uygun dostu filtrele, detayları görüntüle.</p>
      </div>

      <div class="wp-card">
        <h3>2) Başvur</h3>
        <p>Kayıtlı kullanıcı olarak güvenle başvur.</p>
      </div>

      <div class="wp-card">
        <h3>3) Onay & Yuva</h3>
        <p>Admin onayı sonrası sahiplendirme tamamlanır.</p>
      </div>
    </div>
  </div>
</section>

<!-- ÖNE ÇIKAN DOSTLAR -->
<section class="section-white">
  <div class="wrap">
    <div class="sec-head">
      <div>
        <h2 class="sec-title">Öne Çıkan Dostlar</h2>
        <p class="sec-sub">Yeni yuvasını bekleyen bazı ilanlar</p>
      </div>
      <a class="btn btn-outline" href="<?= BASE_URL ?>/public/animals.php">Tüm İlanlar</a>
    </div>

    <div class="pet-grid">

      <?php if (!$featuredAnimals): ?>
        <p>Henüz ilan eklenmedi.</p>
      <?php else: ?>
        <?php foreach ($featuredAnimals as $a): ?>

          <?php
            $img = !empty($a["image"])
              ? BASE_URL . "/assets/img/" . $a["image"]
              : BASE_URL . "/assets/img/pati.jpg";

            $desc = mb_strlen($a["description"]) > 60
              ? mb_substr($a["description"], 0, 60) . "…"
              : $a["description"];
          ?>

          <a class="pet-card" href="<?= BASE_URL ?>/public/animal_detail.php?id=<?= (int)$a["id"] ?>">
            <div class="pet-thumb" style="background-image:url('<?= h($img) ?>');"></div>

            <div class="pet-body">
              <strong><?= h($a["name"]) ?></strong>
              <span>
                <?= h($a["type"]) ?>
                <?= $a["age"] ? " • " . h($a["age"]) . " yaş" : "" ?>
              </span>
              <em><?= h($desc) ?></em>
            </div>
          </a>

        <?php endforeach; ?>
      <?php endif; ?>

    </div>
  </div>
</section>

<!-- NEDEN PATİYUVA -->
<section class="section-soft">
  <div class="wrap">
    <h2 class="sec-title">Neden PatiYuva?</h2>
    <p class="sec-sub">Sahiplendirmede güven ve şeffaflık</p>

    <div class="wp-cards">
      <div class="wp-card">
        <h3>🔒 Güvenli Süreç</h3>
        <p>Tüm başvurular admin kontrolünden geçer.</p>
      </div>

      <div class="wp-card">
        <h3>📋 Şeffaf Takip</h3>
        <p>Başvurunun her aşamasını takip edebilirsin.</p>
      </div>

      <div class="wp-card">
        <h3>🐾 Gerçek İlanlar</h3>
        <p>Sisteme eklenen ilanlar doğrulanır.</p>
      </div>
    </div>
  </div>
</section>

<!-- SON CTA -->
<section class="section-white">
  <div class="wrap">
    <div class="mini-cta-box">
      <h3>Bir cana yuva olmak ister misin?</h3>
      <p>Şimdi ilanları inceleyebilir ve sahiplendirme sürecini başlatabilirsin.</p>
      <a class="btn btn-primary" href="<?= BASE_URL ?>/public/animals.php">
        İlanları Gör
      </a>
    </div>
  </div>
</section>

<?php include __DIR__ . "/../includes/footer.php"; ?>
