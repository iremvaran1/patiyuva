<?php
$pageTitle = "Kayıt Ol";
$layout = "container";

include __DIR__ . "/../includes/header.php";
require_once __DIR__ . "/../config/db.php";

$errors = [];
$success = false;

$name  = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$city  = trim($_POST["city"] ?? "");
$pass1 = $_POST["password"] ?? "";
$pass2 = $_POST["password2"] ?? "";
$agree = isset($_POST["agree"]);

function h($s){
  return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  if ($name === "") {
    $errors[] = "Ad Soyad zorunludur.";
  }

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Geçerli bir e-posta adresi giriniz.";
  }

  if ($phone && !preg_match("/^05\d{9}$/", $phone)) {
    $errors[] = "Telefon numarası 05xxxxxxxxx formatında olmalıdır.";
  }

  if (strlen($pass1) < 6) {
    $errors[] = "Şifre en az 6 karakter olmalıdır.";
  }

  if ($pass1 !== $pass2) {
    $errors[] = "Şifreler eşleşmiyor.";
  }

  if (!$agree) {
    $errors[] = "Aydınlatma metni ve kullanım koşulları kabul edilmelidir.";
  }

  if (!$errors) {
    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);

    if ($check->fetch()) {
      $errors[] = "Bu e-posta adresi ile kayıtlı bir hesap bulunmaktadır.";
    } else {
      $hash = password_hash($pass1, PASSWORD_DEFAULT);

      $stmt = $pdo->prepare("
        INSERT INTO users (name, email, password, phone, city)
        VALUES (?, ?, ?, ?, ?)
      ");
      $stmt->execute([$name, $email, $hash, $phone ?: null, $city ?: null]);

      $success = true;
    }
  }
}
?>

<section class="authp">
  <div class="authp-card">

    <!-- SOL GÖRSEL -->
    <aside class="authp-media" aria-hidden="true">
      <img src="<?= BASE_URL ?>/assets/img/dost.png" alt="Hayvan dostu görsel">
    </aside>

    <!-- SAĞ FORM -->
    <div class="authp-form">

      <h1>Kayıt Ol</h1>
      <p class="authp-sub">
        PatiYuva’ya katıl, sahiplendirme sürecini güvenle yönet.
      </p>

      <?php if ($success): ?>

        <div class="alert ok">
          🎉 <strong>Kayıt başarılı!</strong><br>
          Artık hesabına giriş yapabilirsin.
        </div>

        <a class="btn w-100" href="<?= BASE_URL ?>/public/login.php">
          Giriş Yap
        </a>

      <?php else: ?>

        <?php if ($errors): ?>
          <div class="alert err">
            <strong>Lütfen kontrol edin:</strong>
            <ul>
              <?php foreach ($errors as $e): ?>
                <li><?= h($e) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form method="post" class="authp-grid" novalidate>

          <div class="field">
            <label for="name">Ad Soyad</label>
            <input id="name" name="name" type="text"
              placeholder="Adınızı ve soyadınızı girin"
              value="<?= h($name) ?>" required>
          </div>

          <div class="field">
            <label for="email">E-posta</label>
            <input id="email" name="email" type="email"
              placeholder="ornek@mail.com"
              value="<?= h($email) ?>" required>
          </div>

          <div class="field">
            <label for="phone">Telefon (opsiyonel)</label>
            <input id="phone" name="phone" type="tel"
              placeholder="05xxxxxxxxx"
              value="<?= h($phone) ?>">
          </div>

          <div class="field">
            <label for="city">Şehir (opsiyonel)</label>
            <input id="city" name="city" type="text"
              placeholder="Örn: Malatya"
              value="<?= h($city) ?>">
          </div>

          <div class="field half">
            <label for="password">Şifre</label>
            <input id="password" name="password" type="password"
              placeholder="En az 6 karakter" required>
          </div>

          <div class="field half">
            <label for="password2">Şifre (tekrar)</label>
            <input id="password2" name="password2" type="password"
              placeholder="Şifreyi tekrar gir" required>
          </div>

          <label class="authp-check">
            <input type="checkbox" name="agree" <?= $agree ? "checked" : "" ?>>
            <span>
              <strong>Aydınlatma metni</strong> ve
              <strong>kullanım koşullarını</strong> kabul ediyorum.
            </span>
          </label>

          <button class="btn btn-primary w-100" type="submit">
            Kayıt Ol
          </button>

          <a class="btn btn-outline w-100" href="<?= BASE_URL ?>/public/login.php">
            Zaten hesabın var mı? Giriş Yap
          </a>

        </form>

      <?php endif; ?>

    </div>
  </div>
</section>

<?php include __DIR__ . "/../includes/footer.php"; ?>
