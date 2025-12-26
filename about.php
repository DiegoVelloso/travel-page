<?php 
$pageTitle = "About Us";
include 'includes/header.php'; 
?>

<h1>About NextStep Travel</h1>

<p class="lead">
    We help travellers discover amazing destinations through carefully designed travel packages.
</p>


<div class="row align-items-center mt-5">

    <div class="col-md-6 mb-4">
        <img src="images/about3.jpg" 
             class="img-fluid rounded shadow-sm" 
             alt="Travel experience">
    </div>

    <div class="col-md-6">
        <h3>Who We Are</h3>
        <p>
            NextStep Travel is a modern travel agency focused on simplicity, quality
            and great user experience. Our platform allows users to explore destinations,
            view featured packages and easily book their next trip.
        </p>

        <div class="mt-4">
            <a href="book.php" class="btn btn-primary me-2">
                Book a Trip
            </a>
            <a href="contact.php" class="btn btn-outline-secondary">
                Contact Us
            </a>
        </div>
    </div>

</div>


<div class="row align-items-center mt-5">

    <div class="col-md-6 order-md-2 mb-4">
        <img src="images/banner3.jpg" 
             class="img-fluid rounded shadow-sm" 
             alt="Travel destinations">
    </div>

    <div class="col-md-6 order-md-1">
        <h3>What We Offer</h3>
        <p>
            Our website is built using PHP, MySQL and Bootstrap. All travel packages
            are dynamically loaded from a database, and users can calculate prices
            based on the number of travellers before completing a booking.
        </p>

        <div class="mt-4">
            <a href="book.php" class="btn btn-success me-2">
                View Packages
            </a>
            <a href="index.php" class="btn btn-outline-dark">
                Back to Home
            </a>
        </div>
    </div>

</div>

<?php include 'includes/footer.php'; ?>
