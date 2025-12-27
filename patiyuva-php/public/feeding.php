<?php
$pageTitle = "Beslenme Rehberi";
$layout = "container";
include __DIR__ . "/../includes/header.php";
?>

<div class="feed2">

  <!-- HERO -->
  <div class="feed2-hero">
    <div class="feed2-hero-left">
      <div class="feed2-pill">🐾 PatiYuva • Rehber</div>
      <h1>Beslenme Rehberi</h1>
      <p>Kedi, köpek ve küçük dostlar için hızlı ve anlaşılır öneriler. Soldan kategori seç.</p>

      <div class="feed2-hero-actions">
        <a class="btn btn-primary" href="<?= BASE_URL ?>/public/animals.php">İlanlara Git</a>
        <a class="btn btn-outline" href="<?= BASE_URL ?>/public/about.php">Proje Hakkında</a>
      </div>
    </div>

    <div class="feed2-stats">
      <div class="feed2-stat"><span>🥣</span><b>4</b><small>Kategori</small></div>
      <div class="feed2-stat"><span>✅</span><b>20+</b><small>İpucu</small></div>
      <div class="feed2-stat"><span>⚠️</span><b>10+</b><small>Dikkat</small></div>
    </div>
  </div>

  <div class="feed2-grid">

    <!-- SOL KATEGORİLER -->
    <aside class="feed2-menu" aria-label="Kategoriler">
      <div class="feed2-menu-title">
        <b>Kategoriler</b>
        <small>Rehberi hızlıca gez</small>
      </div>

      <button class="feed2-tab is-active" data-tab="dog" type="button">
        <span class="ico">🐶</span>
        <span class="txt">
          <b>Köpek</b>
          <small>Yavru / Yetişkin</small>
        </span>
        <span class="arrow">›</span>
      </button>

      <button class="feed2-tab" data-tab="cat" type="button">
        <span class="ico">🐱</span>
        <span class="txt">
          <b>Kedi</b>
          <small>Protein odaklı</small>
        </span>
        <span class="arrow">›</span>
      </button>

      <button class="feed2-tab" data-tab="small" type="button">
        <span class="ico">🐹</span>
        <span class="txt">
          <b>Küçük Dostlar</b>
          <small>Tavşan / Kuş / Hamster</small>
        </span>
        <span class="arrow">›</span>
      </button>

      <button class="feed2-tab" data-tab="tips" type="button">
        <span class="ico">✅</span>
        <span class="txt">
          <b>Ek Tavsiyeler</b>
          <small>Genel öneriler</small>
        </span>
        <span class="arrow">›</span>
      </button>

      <div class="feed2-note">
        <b>Mini not</b>
        <p>Bu içerik genel bilgilendirme amaçlıdır. Özel durumlarda veteriner önerisi şarttır.</p>
      </div>
    </aside>

    <!-- SAĞ İÇERİK -->
    <section class="feed2-panel">

      <!-- DOG -->
      <div class="feed2-pane is-active" id="tab-dog">
        <div class="feed2-panehead">
          <div>
            <h2>🐶 Köpek Beslenme Rehberi</h2>
            <p class="feed2-sub">Günlük rutin ve zararlı gıdalar için hızlı özet.</p>
          </div>
          <div class="chips">
            <span class="chip">Yavru: 3 öğün</span>
            <span class="chip">Yetişkin: 2 öğün</span>
            <span class="chip">Su: sürekli</span>
          </div>
        </div>

        <div class="feed2-cards">
          <div class="feed2-card">
            <h3>✅ Temel Öneriler</h3>
            <ul>
              <li>Mama değişimi 5–7 günde kademeli.</li>
              <li>Porsiyon: mama etiketine göre.</li>
              <li>Taze su her zaman erişilebilir olmalı.</li>
              <li>Ödül maması kontrollü verilmeli.</li>
            </ul>
          </div>

          <div class="feed2-card warn">
            <h3>⛔ Uzak Dur</h3>
            <ul>
              <li>Çikolata, soğan, sarımsak</li>
              <li>Üzüm / üzüm kurusu</li>
              <li>Baharatlı ve çok yağlı yiyecekler</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- CAT -->
      <div class="feed2-pane" id="tab-cat">
        <div class="feed2-panehead">
          <div>
            <h2>🐱 Kedi Beslenme Rehberi</h2>
            <p class="feed2-sub">Protein dengesi, su tüketimi ve dikkat noktaları.</p>
          </div>
          <div class="chips">
            <span class="chip">Protein ağırlıklı</span>
            <span class="chip">Yaş mama destek</span>
            <span class="chip">Ödül: az</span>
          </div>
        </div>

        <div class="feed2-cards">
          <div class="feed2-card">
            <h3>✅ Temel Öneriler</h3>
            <ul>
              <li>Kediler etoburdur; kaliteli protein önemlidir.</li>
              <li>Yaş mama su tüketimini artırabilir.</li>
              <li>Mama değişimini kademeli yap.</li>
              <li>İştah/kilo değişiminde veteriner.</li>
            </ul>
          </div>

          <div class="feed2-card soft">
            <h3>⚠️ Dikkat</h3>
            <ul>
              <li>Her kedi sütü tolere edemez.</li>
              <li>Tüy dökümü artarsa içerik kontrolü.</li>
              <li>Su kabını günlük yenile.</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- SMALL -->
      <div class="feed2-pane" id="tab-small">
        <div class="feed2-panehead">
          <div>
            <h2>🐹 Küçük Dostlar</h2>
            <p class="feed2-sub">Taze su + hijyen + dengeli beslenme üçlüsü.</p>
          </div>
          <div class="chips">
            <span class="chip">Taze su</span>
            <span class="chip">Hijyen</span>
            <span class="chip">Dengeli beslenme</span>
          </div>
        </div>

        <div class="feed2-cards">
          <div class="feed2-card">
            <h3>🐰 Tavşan</h3>
            <ul>
              <li>Kuru ot + yeşillik + dengeli pelet.</li>
              <li>Meyve çok az (şeker).</li>
            </ul>
          </div>

          <div class="feed2-card">
            <h3>🐦 Kuş & 🐹 Hamster</h3>
            <ul>
              <li>Kuş: yem + taze sebze + temiz su.</li>
              <li>Hamster: tahıl + sebze, meyve kontrollü.</li>
              <li>Kafes temizliği düzenli yapılmalı.</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- TIPS -->
      <div class="feed2-pane" id="tab-tips">
        <div class="feed2-panehead">
          <div>
            <h2>✅ Ek Tavsiyeler</h2>
            <p class="feed2-sub">Genel güvenlik ve rutin önerileri.</p>
          </div>
          <div class="chips">
            <span class="chip">Veteriner onayı</span>
            <span class="chip">Alerji takibi</span>
            <span class="chip">Rutin</span>
          </div>
        </div>

        <div class="feed2-cards">
          <div class="feed2-card">
            <h3>📌 Genel</h3>
            <ul>
              <li>Vitamin/ilaç: doktora danışmadan verme.</li>
              <li>Alerji belirtisi varsa içerik değiştir.</li>
              <li>Şüpheli durumda veteriner şart.</li>
              <li>Su kabını günlük yenile.</li>
            </ul>
          </div>

          <div class="feed2-card soft">
            <h3>✨ Bonus</h3>
            <ul>
              <li>Ödülü “davranış” için kullan.</li>
              <li>Öğün saatlerini sabitle.</li>
              <li>Aktivite + beslenme dengesi kur.</li>
            </ul>
          </div>
        </div>
      </div>

    </section>
  </div>
</div>

<script>
  (function(){
    const tabs = document.querySelectorAll(".feed2-tab");
    const panes = document.querySelectorAll(".feed2-pane");

    function activate(key){
      tabs.forEach(t => t.classList.toggle("is-active", t.dataset.tab === key));
      panes.forEach(p => p.classList.toggle("is-active", p.id === "tab-" + key));
      const panel = document.querySelector(".feed2-panel");
      if(panel) panel.scrollIntoView({behavior:"smooth", block:"start"});
    }

    tabs.forEach(btn => btn.addEventListener("click", () => activate(btn.dataset.tab)));
  })();
</script>

<?php include __DIR__ . "/../includes/footer.php"; ?>
