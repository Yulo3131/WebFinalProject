<?php
require_once "config.php";
session_start();
if (empty($_SESSION['user'])) {
    // redirect to login and return
    header("Location: login.php?next=" . urlencode("reservation.php" . (isset($_GET['car']) ? "?car=".urlencode($_GET['car']) : "")));
    exit;
}

// load vehicles from vehicles table (fallback to cars.php if table not present)
$vehicles = [];
$res = mysqli_query($conn, "SELECT id, vehicle_name, price_per_day FROM vehicles");
if ($res && mysqli_num_rows($res) > 0) {
    while ($row = mysqli_fetch_assoc($res)) $vehicles[] = $row;
} else {
    // fallback if vehicles table doesn't exist: use simple array
    $vehicles = [
        ['id'=>1,'vehicle_name'=>'Toyota Vios','price_per_day'=>1500],
        ['id'=>2,'vehicle_name'=>'Proton Saga','price_per_day'=>1400],
        ['id'=>3,'vehicle_name'=>'Toyota Fortuner','price_per_day'=>4500],
    ];
}

$errors = [];
$success = false;

// pre-select if car in GET
$prefill_car = $_GET['car'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user']['id'];
    $vehicle_id = intval($_POST['vehicle_id'] ?? 0);
    $pickup_location = trim($_POST['pickup_location'] ?? '');
    $dropoff_location = trim($_POST['dropoff_location'] ?? '');
    $pickup_date = $_POST['pickup_date'] ?? '';
    $dropoff_date = $_POST['dropoff_date'] ?? '';
    $passengers = intval($_POST['passengers'] ?? 1);

    if ($pickup_location === '') $errors[] = "Pickup location is required.";
    if ($dropoff_location === '') $errors[] = "Dropoff location is required.";
    if (!$pickup_date || !$dropoff_date) $errors[] = "Pickup and return dates are required.";
    if ($pickup_date > $dropoff_date) $errors[] = "Return date must be same or after pickup date.";

    // find price_per_day for selected vehicle
    $price_per_day = 0;
    foreach ($vehicles as $v) {
        if ($v['id'] == $vehicle_id) { $price_per_day = $v['price_per_day']; break; }
    }

    if ($price_per_day <= 0) $errors[] = "Selected vehicle not found or price missing.";

    if (empty($errors)) {
        $d1 = new DateTime($pickup_date);
        $d2 = new DateTime($dropoff_date);
        $diff = $d1->diff($d2);
        $days = $diff->days + 1; // include pickup day

        $total_price = $price_per_day * $days;

        // Insert into reservations table
        $sql = "INSERT INTO reservations (user_id, vehicle_id, pickup_location, dropoff_location, pickup_date, dropoff_date, total_price, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "iissssd", $user_id, $vehicle_id, $pickup_location, $dropoff_location, $pickup_date, $dropoff_date, $total_price);
        if (mysqli_stmt_execute($stmt)) {
            $success = true;
            $reservation_id = mysqli_insert_id($conn);
        } else {
            $errors[] = "Failed to save reservation. Please try again later.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<?php include "header.php"; ?>

<section style="max-width:980px;margin:1.5rem auto; display:flex; gap:2rem; align-items:flex-start;">
  <div style="flex:1;">
    <h2>Reservation</h2>
    <?php if ($success): ?>
      <div style="background:#e6ffef;color:#0a6b2d;padding:12px;border-radius:8px;margin:12px 0;">
        Reservation submitted! Reference #: <strong><?= htmlspecialchars($reservation_id) ?></strong>. We will contact you soon.
      </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
      <div style="background:#fdecea;color:#721c24;padding:12px;border-radius:8px;margin:12px 0;">
        <ul>
          <?php foreach($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" class="reservation-form" novalidate>
      <label for="vehicle_id">Select vehicle</label>
      <select id="vehicle_id" name="vehicle_id" required>
        <?php foreach($vehicles as $v): 
            $selected = ($prefill_car && stripos($v['vehicle_name'], $prefill_car) !== false) ? 'selected' : '';
        ?>
          <option value="<?= intval($v['id']) ?>" <?= $selected ?>><?= htmlspecialchars($v['vehicle_name']) ?> — ₱<?= number_format($v['price_per_day'], 2) ?> /day</option>
        <?php endforeach; ?>
      </select>

      <label for="pickup_location">Pickup location</label>
      <input id="pickup_location" name="pickup_location" type="text" required>

      <label for="dropoff_location">Dropoff location</label>
      <input id="dropoff_location" name="dropoff_location" type="text" required>

      <label for="pickup_date">Pickup date</label>
      <input id="pickup_date" name="pickup_date" type="date" required>

      <label for="dropoff_date">Return date</label>
      <input id="dropoff_date" name="dropoff_date" type="date" required>

      <label for="passengers">Passengers</label>
      <input id="passengers" name="passengers" type="number" min="1" value="1">

      <button type="submit">Submit Reservation</button>
    </form>
  </div>

  <aside style="width:360px;">
    <div style="background:#fff;padding:16px;border-radius:8px;box-shadow:0 6px 20px rgba(18,24,40,0.06);">
      <h3>Your Details</h3>
      <p><strong><?= htmlspecialchars($_SESSION['user']['fullname']) ?></strong><br>
        <?= htmlspecialchars($_SESSION['user']['email']) ?></p>
      <p><a href="logout.php">Logout</a></p>
      <hr>
      <p class="muted">Need help? Call <a href="tel:+639123456789">+63 912 345 6789</a></p>
    </div>
  </aside>
</section>

<?php include "footer.php"; ?>
