<?php 
include 'includes/header.php';

$full_name = "";
$email = "";
$country = "";
$preference = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $full_name  = $_POST["full_name"];
    $email      = $_POST["email"];
    $country    = $_POST["country"];
    $preference = $_POST["preference"];

    $sql = "INSERT INTO members(full_name, email, country, destination_preference) 
            VALUES('$full_name', '$email', '$country', '$preference')";

    $result = $con->query($sql);

    header("Location: index.php");
    exit;
}
?>

<br><br>
<h1>Register</h1>
<br>

<form method="POST" class="p-4 bg-white rounded shadow-sm" style="max-width:600px; margin:auto;">

    <label class="form-label">Full Name *</label>
    <input type="text" name="full_name" class="form-control mb-3" required>

    <label class="form-label">Email *</label>
    <input type="email" name="email" class="form-control mb-3" required>

    <label class="form-label">Country</label>
    <input type="text" name="country" class="form-control mb-3">

    <label class="form-label">Preferred Destination</label>
    <select name="preference" class="form-select mb-3">
        <option value="">Select...</option>
        <option value="Paris">Paris</option>
        <option value="Rome">Rome</option>
        <option value="Dublin">Dublin</option>
        <option value="Barcelona">Barcelona</option>
    </select>

    <button type="submit" class="btn btn-primary px-4">Submit</button>
</form>

<br><br>

<?php include 'includes/footer.php'; ?>
