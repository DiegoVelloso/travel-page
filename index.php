<?php 
$pageTitle = "Home";
include 'includes/header.php'; 
?>
<!-- HERO CAROUSEL -->
<div id="homeCarousel" class="carousel slide mb-4 rounded overflow-hidden" data-bs-ride="carousel">

  <div class="carousel-indicators">
    <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="2"></button>
  </div>

  <div class="carousel-inner">

    <div class="carousel-item active">
      <img src="images/slide1.jpg" class="d-block w-100 home-slide" alt="Travel slide 1">
      <div class="carousel-caption text-start">
        <h2 class="fw-bold">NextStep Travel</h2>
        <p>Explore featured packages and book your next trip in minutes.</p>
        <a href="book.php" class="btn btn-primary me-2">Book a Trip</a>
        <a href="contact.php" class="btn btn-outline-light">Contact</a>
      </div>
    </div>

    <div class="carousel-item">
      <img src="images/slide2.jpg" class="d-block w-100 home-slide" alt="Travel slide 2">
      <div class="carousel-caption text-start">
        <h2 class="fw-bold">Featured Packages</h2>
        <p>Top destinations curated for the best experience.</p>
        <a href="book.php" class="btn btn-success">View Packages</a>
      </div>
    </div>

    <div class="carousel-item">
      <img src="images/slide3.jpg" class="d-block w-100 home-slide" alt="Travel slide 3">
      <div class="carousel-caption text-start">
        <h2 class="fw-bold">Fast & Simple Booking</h2>
        <p>Calculate price by travellers and confirm your booking.</p>
        <a href="bookings.php" class="btn btn-outline-light">View Bookings</a>
      </div>
    </div>

  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#homeCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
    <span class="visually-hidden">Previous</span>
  </button>

  <button class="carousel-control-next" type="button" data-bs-target="#homeCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>


<!-- HERO / CTA -->
<div class="p-5 mb-4 rounded hero-box">
    <div class="container-fluid py-2">
        <h1 class="display-6 fw-bold">Plan your next trip with confidence</h1>
        <p class="col-md-10 fs-5">
            Explore featured travel packages, calculate the final price based on travellers,
            and book your trip in a few clicks.
        </p>

        <div class="mt-4">
            <a href="book.php" class="btn btn-primary btn-lg me-2">Book a Trip</a>
            <a href="contact.php" class="btn btn-outline-secondary btn-lg">Contact Us</a>
        </div>
    </div>
</div>

<!-- FEATURED PACKAGES -->
<h2 class="mb-2">Featured Packages</h2>
<p class="text-muted mb-4">Our top picks, selected for the best experience.</p>

<div class="row">
<?php
$sql = "SELECT p.id, p.package_name, p.nights, p.price_per_person, p.description, p.is_featured,
               d.name AS dest_name
        FROM packages p
        JOIN destinations d ON p.destination_id = d.id
        WHERE p.is_featured = 1
        ORDER BY p.id DESC
        LIMIT 6";

$result = $con->query($sql);

if ($result && $result->num_rows > 0) {
    while($p = $result->fetch_assoc()) {
        ?>
        <div class="col-md-4 mb-4 package-card">
            <div class="card h-100">
                <div class="card-body">

                    <?php if ($p['is_featured'] == 1): ?>
                        <span class="badge bg-warning text-dark featured-badge">Featured</span>
                    <?php endif; ?>

                    <h5 class="card-title"><?= $p['package_name']; ?></h5>
                    <p class="mb-1">Destination: <strong><?= $p['dest_name']; ?></strong></p>

                    <p class="text-muted" style="font-size:0.9rem;">
                        <?= nl2br(htmlspecialchars($p['description'])); ?>
                    </p>

                    <p class="mb-1">Nights: <strong><?= $p['nights']; ?></strong></p>
                    <p class="mb-3">Price per person: <strong>€<?= number_format($p['price_per_person'], 2); ?></strong></p>

                    <a href="book.php" class="btn btn-outline-dark w-100">Book this package</a>
                </div>
            </div>
        </div>
        <?php
    }
} else {
    echo "<p>No featured packages found.</p>";
}
?>
</div>

<!-- SECOND CTA -->
<div class="mt-4 p-4 rounded cta-box">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
        <div>
            <h3 class="mb-1">Ready to book?</h3>
            <p class="mb-0 text-muted">Choose a package and calculate your final price instantly.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="book.php" class="btn btn-success btn-lg">Start Booking</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>