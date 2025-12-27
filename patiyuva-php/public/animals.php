<?php
$pageTitle = "Sahiplen";
$layout = "container";
include __DIR__ . "/../includes/header.php";
require_once __DIR__ . "/../config/db.php";

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8"); }

$animals = $pdo->query("SELECT * FROM animals ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

function kindOf($type){
  $t = mb_strtolower(trim((string)$type), "UTF-8");
  if (str_contains($t, "kedi")) return "cat";
  if (str_contains($t, "köpek") || str_contains($t, "kopek")) return "dog";
  return "other";
}

function pickDefaultImage($kind){
  // Senin img klasörüne göre fallback
  if ($kind === "cat") return "cat.jpg";
  if ($kind === "dog") return "kopek.jpg";
  return "pati.jpg";
}
?>

<section class="adopt2">
  <div class="adopt2-hero">
    <div class="adopt2-heroLeft">
      <div class="adopt2-pill">🐾 PatiYuva • Sahiplendirme</div>
      <h1>Yuva Ol</h1>
      <p>Uygun dostunu seç, ilan detayını incele ve güvenle başvur.</p>

      <div class="adopt2-stats">
        <div class="stat"><span>🐶</span><b>Köpek</b><small>Yavru / Yetişkin</small></div>
        <div class="stat"><span>🐱</span><b>Kedi</b><small>Sakin / Oyuncu</small></div>
      </div>
    </div>

    <div class="adopt2-controls">
      <div class="adopt2-tabs">
        <button class="adopt2-tab is-active" type="button" data-filter="all">Hepsi</button>
        <button class="adopt2-tab" type="button" data-filter="cat">Kediler</button>
        <button class="adopt2-tab" type="button" data-filter="dog">Köpekler</button>
      </div>

      <div class="adopt2-search">
        <span class="adopt2-searchIco">🔎</span>
        <input id="petSearch" type="text" placeholder="İsim ara (Pamuk, Zeytin...)">
      </div>

      <div class="adopt2-tip">
        <b>İpucu:</b> Kartlara tıkla → detay → başvuru.
      </div>
    </div>
  </div>

  <?php if (!$animals): ?>
    <div class="adopt2-empty">
      <h3>Henüz ilan yok</h3>
      <p>Admin panelinden ilan ekleyerek başlayabilirsin.</p>
    </div>
  <?php else: ?>
    <div class="adopt2-grid">
      <?php foreach ($animals as $a): ?>
        <?php
          $id   = (int)($a["id"] ?? 0);
          $name = $a["name"] ?? "İsimsiz";
          $type = $a["type"] ?? "";
          $age  = $a["age"] ?? null;
          $desc = $a["description"] ?? "Detaylar yakında…";
          $img  = $a["image"] ?? null;

          $kind = kindOf($type);

          // Görsel: DB varsa onu al, yoksa türüne göre fallback
          if ($img) {
            $imgSrc = str_starts_with($img, "http")
              ? $img
              : (BASE_URL . "/assets/img/" . $img);
          } else {
            $imgSrc = BASE_URL . "/assets/img/" . pickDefaultImage($kind);
          }

          $short = mb_strlen($desc, "UTF-8") > 120 ? mb_substr($desc, 0, 120, "UTF-8") . "..." : $desc;
        ?>

        <article class="pet2" data-kind="<?= h($kind) ?>" data-name="<?= h(mb_strtolower($name,"UTF-8")) ?>">
          <a class="pet2-media" href="<?= BASE_URL ?>/public/animal_detail.php?id=<?= $id ?>">
            <img src="<?= h($imgSrc) ?>" alt="<?= h($name) ?>" loading="lazy">
            <span class="pet2-badge <?= $kind === 'cat' ? 'cat' : ($kind === 'dog' ? 'dog' : 'other') ?>">
              <?= $kind === 'cat' ? 'Kedi' : ($kind === 'dog' ? 'Köpek' : 'Diğer') ?>
            </span>
            <?php if ($age): ?>
              <span class="pet2-age"><?= h($age) ?> yaş</span>
            <?php endif; ?>
            <div class="pet2-shade"></div>
          </a>

          <div class="pet2-body">
            <div class="pet2-top">
              <h3><?= h($name) ?></h3>
              <span class="pet2-meta"><?= h($type ?: "Tür belirtilmemiş") ?></span>
            </div>

            <p class="pet2-desc"><?= h($short) ?></p>

            <div class="pet2-foot">
              <a class="pet2-btn" href="<?= BASE_URL ?>/public/animal_detail.php?id=<?= $id ?>">Detay</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<script>
  const tabs = document.querySelectorAll(".adopt2-tab");
  const cards = document.querySelectorAll(".pet2");
  const search = document.getElementById("petSearch");

  function applyFilters(){
    const active = document.querySelector(".adopt2-tab.is-active")?.dataset.filter || "all";
    const q = (search.value || "").trim().toLowerCase();

    cards.forEach(card => {
      const kind = card.dataset.kind;
      const name = card.dataset.name;
      const matchType = (active === "all" || active === kind);
      const matchText = (!q || (name && name.includes(q)));
      card.style.display = (matchType && matchText) ? "" : "none";
    });
  }

  tabs.forEach(t => t.addEventListener("click", () => {
    tabs.forEach(x => x.classList.remove("is-active"));
    t.classList.add("is-active");
    applyFilters();
  }));

  search.addEventListener("input", applyFilters);
</script>

<?php include __DIR__ . "/../includes/footer.php"; ?>
