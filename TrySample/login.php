<?php
require_once "config.php";
session_start();

$errors = [];
$email = '';
$password = '';

/* Safe next page handling */
$next = $_POST['next'] ?? $_GET['next'] ?? 'index.php';
if (!preg_match('/^[a-zA-Z0-9_\-\/\.]+$/', $next)) {
    $next = 'index.php';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }

    if (empty($password)) {
        $errors[] = "Enter your password.";
    }

    if (empty($errors)) {

        // ✅ FINAL FIXED QUERY (based on YOUR table)
        $sql = "SELECT id, fullname, email, password, is_admin
                FROM users
                WHERE LOWER(email) = LOWER(?)
                LIMIT 1";

        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {
            $errors[] = "Server error. Try again later.";
        } else {

            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) === 1) {

                mysqli_stmt_bind_result(
                    $stmt,
                    $id,
                    $fullname,
                    $dbemail,
                    $dbpass,
                    $is_admin_db
                );

                mysqli_stmt_fetch($stmt);

                // ✅ VERIFY PASSWORD
                if (password_verify($password, $dbpass)) {

                    session_regenerate_id(true);

                    // ✅ Determine admin
                    $is_admin = false;

                    if ($is_admin_db == 1 || strtolower((string)$is_admin_db) === 'yes') {
                        $is_admin = true;
                    }

                    // SUPER ADMIN override
                    if (strtolower($dbemail) === strtolower(SUPER_ADMIN_EMAIL)) {
                        $is_admin = true;
                    }

                    $_SESSION['user'] = [
                        'id' => $id,
                        'fullname' => $fullname,
                        'email' => $dbemail,
                        'is_admin' => $is_admin
                    ];

                    mysqli_stmt_close($stmt);

                    // ✅ REDIRECT
                    if ($is_admin) {
                        header("Location: admin/dashboard.php");
                    } else {
                        header("Location: " . $next);
                    }
                    exit;

                } else {
                    $errors[] = "Incorrect password.";
                }

            } else {
                $errors[] = "No account found with that email.";
            }

            mysqli_stmt_close($stmt);
        }
    }
}
?>

<?php include "header.php"; ?>
<section style="max-width:640px;margin:2rem auto;">
<h2>Login</h2>

<?php if (!empty($_GET['signup'])): ?>
<div style="background:#e6ffef;color:#0a6b2d;padding:12px;border-radius:8px;margin:12px 0;">
  Signup successful — please login.
</div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
<div style="background:#fdecea;color:#721c24;padding:12px;border-radius:8px;margin:12px 0;">
<ul>
<?php foreach($errors as $e): ?>
<li><?= htmlspecialchars($e) ?></li>
<?php endforeach; ?>
</ul>
</div>
<?php endif; ?>

<form method="post" class="reservation-form" novalidate>

<label for="email">Email</label>
<input id="email" name="email" type="email" required value="<?= htmlspecialchars($email) ?>">

<label for="password">Password</label>
<input id="password" name="password" type="password" required>

<input type="hidden" name="next" value="<?= htmlspecialchars($next) ?>">

<button type="submit">Login</button>

</form>
</section>

<?php include "footer.php"; ?>
