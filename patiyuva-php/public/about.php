<?php
$pageTitle = "Hakkımızda";
$pageClass = "about-page";
$layout = "full";
include __DIR__ . "/../includes/header.php";
?>

<section class="about-hero" style="background-image:url('<?= BASE_URL ?>/assets/img/pati.jpg');">
  <div class="about-hero-overlay"></div>

  <div class="wrap about-hero-inner">
    <h1>PatiYuva</h1>
    <p>Sahiplendirmeyi güvenli, şeffaf ve erişilebilir hale getiriyoruz.</p>
  </div>
</section>


<section class="section-white">
  <div class="wrap">
    <div class="about-lead">
      <h2>Biz kimiz?</h2>
      <p>
        PatiYuva; sahipsiz hayvanların sıcak bir yuvaya kavuşmasını destekleyen,
        ilan – başvuru – admin onayı adımlarını tek platformda birleştiren bir web projesidir.
        Amacımız hem sahiplenecek kişiler hem de ilan açanlar için süreci daha anlaşılır, takip edilebilir
        ve güvenli hale getirmektir.
      </p>
    </div>

    <div class="wp-cards">
      <div class="wp-card">
        <h3>🎯 Misyon</h3>
        <p>Sahiplendirme sürecini düzenli ve güvenli bir akışa oturtmak; başvuruları kayıt altına alarak şeffaflık sağlamak.</p>
      </div>
      <div class="wp-card">
        <h3>🔭 Vizyon</h3>
        <p>Türkiye’de dijital sahiplendirme kültürünü büyüten, güven odaklı örnek bir platform olmak.</p>
      </div>
      <div class="wp-card">
        <h3>💛 Değerler</h3>
        <p>Şeffaflık, sorumluluk, hayvan refahı, topluluk bilinci ve sürdürülebilir sahiplenme.</p>
      </div>
    </div>
  </div>
</section>

<section class="section-soft">
  <div class="wrap">
    <div class="sec-head">
      <div>
        <h2 class="sec-title">PatiYuva ne sunar?</h2>
        <p class="sec-sub">Sahiplendirme deneyimini daha düzenli ve güvenli hale getiren temel özellikler.</p>
      </div>
    </div>

    <div class="wp-cards">
      <div class="wp-card">
        <h3>✅ Admin Onaylı Süreç</h3>
        <p>Başvurular belirli kontrol adımlarından geçer. Böylece süreç daha güvenilir ilerler.</p>
      </div>
      <div class="wp-card">
        <h3>📋 Şeffaf Takip</h3>
        <p>Başvurunun hangi aşamada olduğunu daha net takip edebilmen hedeflenir.</p>
      </div>
      <div class="wp-card">
        <h3>🧩 Basit ve Anlaşılır Arayüz</h3>
        <p>İlanları filtrele, detayları gör, başvur — gereksiz karmaşa yok.</p>
      </div>
    </div>
  </div>
</section>

<section class="section-white">
  <div class="wrap">
    <h2 class="sec-title">Nasıl çalışır?</h2>
    <p class="sec-sub">Süreç kısa ve nettir: ilan seç → başvur → admin onayı → yuva ol.</p>

    <div class="timeline">
      <div class="step">
        <div class="step-no">1</div>
        <div class="step-body">
          <h4>İlanı İncele</h4>
          <p>Tür, yaş, açıklama ve görselleri incele. Sana uygun dostu seç.</p>
        </div>
      </div>

      <div class="step">
        <div class="step-no">2</div>
        <div class="step-body">
          <h4>Başvurunu Gönder</h4>
          <p>Kayıtlı kullanıcı olarak başvurunu ilet. Bilgilerin kayıt altına alınır.</p>
        </div>
      </div>

      <div class="step">
        <div class="step-no">3</div>
        <div class="step-body">
          <h4>Admin Onayı</h4>
          <p>Başvuru kontrol edilir. Uygun bulunduğunda süreç bir sonraki adıma geçer.</p>
        </div>
      </div>

      <div class="step">
        <div class="step-no">4</div>
        <div class="step-body">
          <h4>Yuva Ol</h4>
          <p>Son adımda sahiplendirme tamamlanır ve yeni bir başlangıç olur.</p>
        </div>
      </div>
    </div>

    <div style="margin-top:22px;">
      <div class="mini-cta-box">
        <h3>İlanları incelemeye hazır mısın?</h3>
        <p>Uygun dostu seç, başvurunu gönder ve süreci takip et.</p>
        <a class="btn btn-primary" href="<?= BASE_URL ?>/public/animals.php">Sahiplenme İlanlarına Git</a>
      </div>
    </div>
  </div>
</section>

<section class="stats-band">
  <div class="wrap stats-inner">
    <div class="statx">
      <div class="stat-no">✅</div>
      <div class="stat-txt">Kontrollü başvuru akışı</div>
    </div>
    <div class="statx">
      <div class="stat-no">📋</div>
      <div class="stat-txt">Şeffaf süreç mantığı</div>
    </div>
    <div class="statx">
      <div class="stat-no">🐾</div>
      <div class="stat-txt">İlan & detay odaklı sayfalar</div>
    </div>
    <div class="statx">
      <div class="stat-no">🧡</div>
      <div class="stat-txt">Topluluk bilinci</div>
    </div>
  </div>
</section>

<?php include __DIR__ . "/../includes/footer.php"; ?>
