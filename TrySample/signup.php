<?php
require_once "config.php";
session_start();

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($fullname === '') $errors[] = "Full name is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";

    // check duplicate email
    if (empty($errors)) {
        $sql = "SELECT id FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors[] = "Email is already registered.";
        }
        mysqli_stmt_close($stmt);
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (fullname, email, password, phone) VALUES (?, ?, ?, ?)";
        $phone = ''; // optional
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssss", $fullname, $email, $hash, $phone);
        if (mysqli_stmt_execute($stmt)) {
            $success = true;
            // auto-login? choose not to — redirect to login
            header("Location: login.php?signup=1");
            exit;
        } else {
            $errors[] = "Registration failed. Please try again later.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<?php include "header.php"; ?>

<section style="max-width:720px;margin:2rem auto;">
  <h2>Sign Up</h2>

  <?php if (!empty($errors)): ?>
    <div style="background:#fdecea;color:#721c24;padding:12px;border-radius:8px;margin:12px 0;">
      <ul>
        <?php foreach($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="post" class="reservation-form" novalidate>
    <label for="fullname">Full name</label>
    <input id="fullname" name="fullname" type="text" required value="<?= isset($fullname) ? esc($fullname) : '' ?>">

    <label for="email">Email</label>
    <input id="email" name="email" type="email" required value="<?= isset($email) ? esc($email) : '' ?>">

    <label for="username">Username (optional)</label>
    <input id="username" name="username" type="text" value="<?= isset($username) ? esc($username) : '' ?>">

    <label for="password">Password</label>
    <input id="password" name="password" type="password" minlength="6" required>

    <button type="submit">Create account</button>
  </form>
</section>

<?php include "footer.php"; ?>
