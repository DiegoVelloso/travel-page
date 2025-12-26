<?php include 'includes/header.php'; ?>

<?php
// DELETE booking
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $sql = "DELETE FROM bookings WHERE id = $id";
    $con->query($sql);
    header("Location: bookings.php");
    exit;
}
?>

<h1>Bookings</h1>

<p>Below you can see all bookings made on the website.</p>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Destination</th>
            <th>Package</th>
            <th>Start Date</th>
            <th>Nights</th>
            <th>Travellers</th>
            <th>Total Price (€)</th>
            <th>Created At</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT * FROM bookings ORDER BY created_at DESC";
        $result = $con->query($sql);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= htmlspecialchars($row['full_name']); ?></td>
                    <td><?= htmlspecialchars($row['email']); ?></td>
                    <td><?= htmlspecialchars($row['destination']); ?></td>
                    <td><?= $row['package_name'] ? htmlspecialchars($row['package_name']) : '—'; ?></td>
                    <td><?= $row['start_date']; ?></td>
                    <td><?= $row['nights']; ?></td>
                    <td><?= $row['travelers']; ?></td>
                    <td><?= number_format($row['total_price'], 2); ?></td>
                    <td><?= $row['created_at']; ?></td>
                    <td>
                        <a href="bookings.php?delete=<?= $row['id']; ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Are you sure you want to delete this booking?');">
                            Delete
                        </a>
                    </td>
                </tr>
                <?php
            }
        } else {
            ?>
            <tr>
                <td colspan="11">No bookings found.</td>
            </tr>
            <?php
        }
        ?>
    </tbody>
</table>

<p>Use the menu to make a new booking or manage packages.</p>

<?php include 'includes/footer.php'; ?>
