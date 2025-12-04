<?php include "header.php"; ?>

<main>

    <!-- HERO -->
    <section class="hero" id="home">
        <div class="container">
            <h1>Drive Your Journey with GingerRental</h1>
            <p>Premium cars. Unforgettable memories. The freedom to explore.</p>
            <a href="reservation.php" class="btn btn-primary">Reserve Now</a>
        </div>
    </section>

    <!-- ABOUT -->
    <section class="about" id="about">
        <div class="container about-content">
            <div class="about-image">
                <img src="https://images.pexels.com/photos/358070/pexels-photo-358070.jpeg" alt="Luxury car on the road">
            </div>
            <div class="about-text">
                <h2>More Than Just a Rental</h2>
                <p>
                    At <strong>GingerRental</strong>, we believe the journey matters just as much as the destination.
                </p>
                <p>
                    Whether you are rushing to a business meeting or embarking on a family trip, our cars are
                    your partners in travel.
                </p>
            </div>
        </div>
    </section>

    <!-- SERVICES -->
    <section class="services" id="services">
        <div class="container">
            <h2>Our Services</h2>
            <div class="service-list">

                <div class="service-box">
                    <h3>🚗 Self-Drive</h3>
                    <p>Choose your preferred vehicle and drive at your own pace.</p>
                </div>

                <div class="service-box">
                    <h3>👨‍✈️ With Driver</h3>
                    <p>Relax while our professional chauffeurs take care of the road.</p>
                </div>

                <div class="service-box">
                    <h3>✈️ Airport Transfer</h3>
                    <p>On-time pickup and drop-off for your flights.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- FLEET -->
    <section class="fleet" id="fleet">
        <div class="container">
            <h2>Our Fleet</h2>
            <p class="subtitle">Choose the perfect ride for your journey</p>

            <div class="car-grid">
                <?php
                $cars = [];

                if (file_exists("cars.php")) {
                    include "cars.php";
                }

                if (!empty($cars) && is_array($cars)) {
                    foreach ($cars as $car) {

                        // Safe values
                        $name  = htmlspecialchars($car['name'] ?? "Unknown Car");
                        $price = isset($car['price']) && is_numeric($car['price'])
                                 ? number_format((float)$car['price'])
                                 : "0";

                        $image = !empty($car['image'])
                                 ? htmlspecialchars($car['image'])
                                 : "assets/default-car.jpg";

                        $link = "reservation.php?car=" . urlencode($name);
                ?>
                        <div class="car-card">
                            <img src="<?= $image ?>" alt="<?= $name ?>" onerror="this.src='assets/default-car.jpg'">
                            <div class="car-info">
                                <h3><?= $name ?></h3>
                                <p class="price">₱<?= $price ?><span>/day</span></p>
                                <a href="<?= $link ?>" class="btn btn-secondary">Book Now</a>
                            </div>
                        </div>
                <?php
                    }
                } else {
                    echo "<p style='text-align:center;'>No cars currently available.</p>";
                }
                ?>
            </div>
        </div>
    </section>

</main>

<?php include "footer.php"; ?>
