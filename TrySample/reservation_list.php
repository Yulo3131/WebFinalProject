<?php
require_once "config.php";
session_start();

// admin check
$is_admin = false;
if (!empty($_SESSION['user']['is_admin'])) $is_admin = true;
if (!$is_admin) {
    // attempt fallback: if logged in and email is admin@...
    if (!empty($_SESSION['user']['email']) && strtolower($_SESSION['user']['email']) === 'admin@gingerrental.com') {
        $is_admin = true;
        $_SESSION['user']['is_admin'] = true;
    }
}

if (!$is_admin) {
    http_response_code(403);
    echo "Access denied. Admin only. <a href='login.php'>Login</a>";
    exit;
}

// fetch reservations with joins
$sql = "SELECT r.id, r.pickup_location, r.dropoff_location, r.pickup_date, r.dropoff_date, r.total_price, r.status, r.created_at,
        u.fullname AS user_fullname, u.email AS user_email,
        v.vehicle_name
        FROM reservations r
        LEFT JOIN users u ON r.user_id = u.id
        LEFT JOIN vehicles v ON r.vehicle_id = v.id
        ORDER BY r.created_at DESC";
$res = mysqli_query($conn, $sql);

?>
<?php include "header.php"; ?>

<section style="max-width:1100px;margin:2rem auto;">
  <h2>All Reservations (Admin)</h2>

  <table style="width:100%; border-collapse:collapse;">
    <thead>
      <tr style="background:#f4f6f8;">
        <th style="padding:12px;border:1px solid #eee;text-align:left">ID</th>
        <th style="padding:12px;border:1px solid #eee;text-align:left">Customer</th>
        <th style="padding:12px;border:1px solid #eee;text-align:left">Vehicle</th>
        <th style="padding:12px;border:1px solid #eee;text-align:left">Pickup → Return</th>
        <th style="padding:12px;border:1px solid #eee;text-align:left">Locations</th>
        <th style="padding:12px;border:1px solid #eee;text-align:left">Total</th>
        <th style="padding:12px;border:1px solid #eee;text-align:left">Status</th>
        <th style="padding:12px;border:1px solid #eee;text-align:left">Created</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($res && mysqli_num_rows($res) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($res)): ?>
          <tr>
            <td style="padding:10px;border:1px solid #eee"><?= htmlspecialchars($row['id']) ?></td>
            <td style="padding:10px;border:1px solid #eee">
              <?= htmlspecialchars($row['user_fullname'] ?? 'Guest') ?><br>
              <small><?= htmlspecialchars($row['user_email'] ?? '') ?></small>
            </td>
            <td style="padding:10px;border:1px solid #eee"><?= htmlspecialchars($row['vehicle_name'] ?? '') ?></td>
            <td style="padding:10px;border:1px solid #eee"><?= htmlspecialchars($row['pickup_date']) ?> → <?= htmlspecialchars($row['dropoff_date']) ?></td>
            <td style="padding:10px;border:1px solid #eee"><?= htmlspecialchars($row['pickup_location']) ?> → <?= htmlspecialchars($row['dropoff_location']) ?></td>
            <td style="padding:10px;border:1px solid #eee">₱<?= number_format($row['total_price'], 2) ?></td>
            <td style="padding:10px;border:1px solid #eee"><?= htmlspecialchars(ucfirst($row['status'])) ?></td>
            <td style="padding:10px;border:1px solid #eee"><?= htmlspecialchars($row['created_at']) ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="8" style="padding:12px;text-align:center">No reservations found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</section>

<?php include "footer.php"; ?>
