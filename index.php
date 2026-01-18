<?php session_start(); ?>

<!DOCTYPE html>

<html lang="el">
    
<head>
    
    <meta charset="UTF-8">
    <title>Πανεπιστήμιο Θεσσαλίας | Αρχική</title>

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <!-- css -->
    <link rel="stylesheet" href="index.css">
    
</head>
<body>
    
    

    <nav class="my-nav">
        <a href="index.php" class="logo">Πανεπιστήμιο Θεσσαλίας</a>

        <div class="nav-links">
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php" class="nav-btn btn-reg">DASHBOARD</a>
                <a href="logout.php" class="nav-btn logout">Έξοδος</a>
            <?php else: ?>
                <a href="login.php" class="nav-btn btn-login">Σύνδεση</a>
                <a href="register.php" class="nav-btn btn-reg">Εγγραφή</a>
            <?php endif; ?>
        </div>
    </nav>

    
    <header class="hero">
        <h1>Καλώς ήρθατε στο Πανεπιστήμιο Θεσσαλίας</h1>
        <p>Το εκπαιδευτικό διαμάντι του κάμπου!</p>
    </header>

    
    <main class="main-container">
        <h3>Η Τοποθεσία μας</h3>
        <div id="map"></div>
    </main>

    
    <footer>
     &copy; 2026 - Πανεπιστήμιο Θεσσαλίας
    </footer>

    
    
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        var map = L.map('map').setView([39.6245, 22.3839], 15);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

        L.marker([39.6245, 22.3839])
            .addTo(map)
            .bindPopup('Πανεπιστήμιο Θεσσαλίας - Γαιόπολις')
            .openPopup();
    </script>

</body>
</html>
