<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$pageTitle = "Giriş Yap";
$layout = "container";

require_once __DIR__ . "/../config/db.php";
include __DIR__ . "/../includes/header.php";

$error = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = trim($_POST["email"] ?? "");
  $password = $_POST["password"] ?? "";

  $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
  $stmt->execute([$email]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($user && password_verify($password, $user["password"])) {
    $_SESSION["user"] = $user;
    header("Location: " . BASE_URL . "/public/index.php");
    exit;
  } else {
    $error = "E-posta veya şifre hatalı.";
  }
}
?>

<div class="auth2">
  <div class="auth2-card">
    <h1>Giriş Yap</h1>
    <p class="auth2-sub">Hesabına giriş yap ve başvurularını takip et.</p>

    <?php if ($error): ?>
      <div class="auth2-alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" class="auth2-form">
      <label>
        <span>E-posta</span>
        <input type="email" name="email" required placeholder="ornek@mail.com">
      </label>

      <label>
        <span>Şifre</span>
        <input type="password" name="password" required placeholder="••••••••">
      </label>

      <button class="btn w-100" type="submit">Giriş Yap</button>
      <a class="btn btn-outline w-100" href="<?= BASE_URL ?>/public/register.php">
        Hesabın yok mu? Kayıt Ol
      </a>
    </form>
  </div>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>
