<?php
include 'includes/header.php';

// Load packages
$packagesList = [];
$packRes = mysqli_query(
    $con,
    "SELECT p.id, p.package_name, p.nights, p.price_per_person, d.name AS dest_name, p.description
     FROM packages p 
     JOIN destinations d ON p.destination_id = d.id"
);

while ($row = mysqli_fetch_assoc($packRes)) {
    $packagesList[] = $row;
}

// Variables
$full_name = $email = $start_date = "";
$travelers = "";
$package_id = "";
$priceLabel = "";
$calculated = false; // controls visibility of Book button

// Errors
$nameErr = $emailErr = $startDateErr = $travelersErr = $packageErr = "";
$successMsg = "";

// ---------------- HANDLE CALCULATE BUTTON ----------------
if (isset($_POST['calculate'])) {

    // Validate fields
    if (empty($_POST["full_name"])) $nameErr = "Full name required";
    else $full_name = $_POST["full_name"];

    if (empty($_POST["email"])) $emailErr = "Email required";
    else $email = $_POST["email"];

    if (empty($_POST["start_date"])) $startDateErr = "Start date required";
    else $start_date = $_POST["start_date"];

    if (empty($_POST["travelers"])) $travelersErr = "Travellers required";
    else $travelers = (int)$_POST["travelers"];

    if (empty($_POST["package_id"])) $packageErr = "Select a package";
    else $package_id = (int)$_POST["package_id"];

    // If no errors → calculate price
    if (!$nameErr && !$emailErr && !$startDateErr && !$travelersErr && !$packageErr) {

        $pack = mysqli_query(
            $con,
            "SELECT p.package_name, p.nights, p.price_per_person, d.name AS dest_name
             FROM packages p 
             JOIN destinations d ON p.destination_id = d.id
             WHERE p.id = $package_id"
        );

        if ($row = mysqli_fetch_assoc($pack)) {
            $total = $row['price_per_person'] * $travelers;
            $priceLabel = "Total Price: €" . number_format($total, 2);
            $calculated = true;
        }
    }
}

// ---------------- HANDLE BOOK BUTTON ----------------
if (isset($_POST['book'])) {

    $full_name = $_POST["full_name"];
    $email = $_POST["email"];
    $start_date = $_POST["start_date"];
    $travelers = (int)$_POST["travelers"];
    $package_id = (int)$_POST["package_id"];

    $pack = mysqli_query(
        $con,
        "SELECT p.package_name, p.nights, p.price_per_person, d.name AS dest_name
         FROM packages p 
         JOIN destinations d ON p.destination_id = d.id
         WHERE p.id = $package_id"
    );

    $row = mysqli_fetch_assoc($pack);

    $total = $row['price_per_person'] * $travelers;

    $sql = "INSERT INTO bookings 
            (full_name, email, destination, package_name, start_date, nights, travelers, total_price)
            VALUES (
            '$full_name',
            '$email',
            '{$row['dest_name']}',
            '{$row['package_name']}',
            '$start_date',
            {$row['nights']},
            $travelers,
            $total
            )";

    mysqli_query($con, $sql);

    $successMsg = "Booking completed successfully!";
}
?>

<h1>Book a Trip</h1>

<?php if ($successMsg): ?>
    <div class="alert alert-success"><?= $successMsg ?></div>
<?php endif; ?>
 
  
<form method="POST" class="mb-5">

  <?php if ($priceLabel): ?>
        <div class="alert alert-info mt-3" style="font-size:1.3rem;">
            <?= $priceLabel ?>
        </div>
    <?php endif; ?>

    <!-- Book button only appears after calculation -->
    <?php if ($calculated): ?>
        <button type="submit" name="book" class="btn btn-success mt-2">
            Book Now
        </button>
    <?php endif; ?>
	<p></p>

    <!-- User info -->
    <table class="table table-bordered" style="max-width:800px;">
        <tr>
            <td>Full Name *</td>
            <td>
                <input name="full_name" class="form-control" 
                       value="<?= $full_name ?>">
                <small class="text-danger"><?= $nameErr ?></small>
            </td>
        </tr>

        <tr>
            <td>Email *</td>
            <td>
                <input name="email" type="email" class="form-control"
                       value="<?= $email ?>">
                <small class="text-danger"><?= $emailErr ?></small>
            </td>
        </tr>

        <tr>
            <td>Start Date *</td>
            <td>
                <input name="start_date" type="date" class="form-control"
                       value="<?= $start_date ?>">
                <small class="text-danger"><?= $startDateErr ?></small>
            </td>
        </tr>

        <tr>
            <td>Travellers *</td>
            <td>
                <input name="travelers" type="number" min="1" 
                       class="form-control"
                       value="<?= $travelers ?>">
                <small class="text-danger"><?= $travelersErr ?></small>
            </td>
        </tr>
    </table>

    <h3>Select a Package</h3>
    <small class="text-danger"><?= $packageErr ?></small>

    <div class="row mt-3 mb-3">
        <?php foreach ($packagesList as $p): ?>
           <div class="col-md-4 mb-4 package-card">
           <div class="card h-100">
           <div class="card-body">
                        <h5 class="card-title"><?= $p['package_name'] ?></h5>
                        <p>Destination: <strong><?= $p['dest_name'] ?></strong></p>
						<p class="text-muted" style="font-size: 0.9rem;">
                        <?= htmlspecialchars($p['description']); ?>
</p>
                        <p>Nights: <strong><?= $p['nights'] ?></strong></p>
                        <p>Price per person: <strong>€<?= number_format($p['price_per_person'], 2) ?></strong></p>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="package_id"
                                   value="<?= $p['id'] ?>"
                                <?= ($package_id == $p['id'] ? 'checked' : '') ?>>
                            <label class="form-check-label">Select</label>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Calculate button -->
    <button type="submit" name="calculate" class="btn btn-primary">
        Calculate Price
    </button>

   

</form>

<?php include 'includes/footer.php'; ?>
