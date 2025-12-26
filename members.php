<?php include 'includes/header.php'; ?>   

<h1>Members</h1>

<p>Below you can see all members registered on the website.</p>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Full name</th>
            <th>Email</th>
            <th>Country</th>
            <th>Preferred destination</th>
            <th>Registered at</th>
        </tr>
    </thead>
    <tbody>
        <?php
            
            $sql = "SELECT * FROM members ORDER BY created_at DESC";
            $result = $con->query($sql);

            if ($result && $result->num_rows > 0) {

                while($row = $result->fetch_assoc())
                {
                    ?>
                    <tr>
                        <td><?= ($row['id']); ?></td>
                        <td><?= ($row['full_name']); ?></td>
                        <td><?= ($row['email']); ?></td>
                        <td><?= ($row['country']); ?></td>
                        <td><?= ($row['destination_preference']); ?></td>
                        <td><?= ($row['created_at']); ?></td>
                    </tr>
                    <?php
                }

            } else {
                ?>
                <tr>
                    <td colspan="6">No members found.</td>
                </tr>
                <?php
            }
        ?>
    </tbody>
</table>

<p>Use the navigation menu to register a new member or book a trip.</p>

<?php include 'includes/footer.php'; ?>   