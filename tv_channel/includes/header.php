<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Epoka-TV</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">
                <img src="uploads/shows/logo[1].png" alt="epoka-tv" style="width: 220px; height: 60px;">
            </div>
            <nav>
                <ul>
                    <li><a href="index.php?page=home">Home</a></li>
                    <li><a href="index.php?page=shows">Shows</a></li>
                    <li><a href="index.php?page=schedule">Schedule</a></li>
                    <?php if(isAdmin()): ?>
                    <li><a href="index.php?page=admin">Admin</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    <main>
        <div class="container">