<?php include 'config/connect.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $pageTitle ?? "Travel Agency"; ?></title>

    <!-- Bootstrap primeiro -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css">

   
    <link rel="stylesheet" href="style.css">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body class="bg-light">

<div id="wrapper" class="container py-4">

    <!--Header Start-->
    <header class="bg-primary text-white text-center py-3 mb-3 rounded">
        <p class="hd h1 m-0">NextStep Travel</p>
    </header>
    <!--Header End-->

    <!--Nav Start-->
    <nav class="mb-4">
        <ul class="nav nav-pills justify-content-center">
            <li class="nav-item">
                <a href="index.php" class="nav-link">Home</a>
            </li>
            <li class="nav-item">
                <a href="about.php" class="nav-link">About</a>
            </li>
			<li class="nav-item">
                <a href="book.php" class="nav-link">Book a Trip</a>
            </li>
            <li class="nav-item">
                <a href="bookings.php" class="nav-link">Bookings</a>
            </li>
			<li class="nav-item">
                <a href="members.php" class="nav-link">Members</a>
            </li>
            <li class="nav-item">
                <a href="register.php" class="nav-link">Register</a>
            </li>
			    <li class="nav-item">
                <a href="contact.php" class="nav-link">Contact</a>
            </li>
            
        </ul>
    </nav>
    <!--Nav End-->

    <!--Main Content-->
    <div class="bg-white p-4 rounded shadow-sm">