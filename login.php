<?php

session_start();

require 'db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

 $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
 $stmt->execute([$_POST['email']]);
 $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'], $user['password'])) {

      $_SESSION['user_id']  = $user['id'];
      $_SESSION['username'] = $user['username'];
      $_SESSION['role_id']  = $user['role'];

      header("Location: dashboard.php");
        exit();

    } else {
        $error = "Λάθος στοιχεία!";
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Είσοδος | UniPortal</title>

    <link rel="stylesheet" href="login.css">
</head>
<body>

<div class="login-plasio">

    <h3>Είσοδος Χρήστη</h3>

<?php if ($error): ?>
        <div class="error-box"><?= $error ?></div>
 <?php endif; ?>

        
        
 <form method="POST">

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Κωδικός</label>
        <input type="password" name="password" required>

        <button>Σύνδεση</button>
    </form>

        
        
 <p class="bottom-text">
        Δεν έχετε λογαριασμό; <a href="register.php">Εγγραφή</a>
 </p>

 
 
</div>

</body>

</html>
