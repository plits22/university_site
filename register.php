<?php

//fortosi tou arxeiou sundesis me thn vasi
require 'db.php';

$error = "";

//elenxos ama h foram ypovlithike
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['username'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $role = $_POST['role'];
    $code = $_POST['special_code'];
    
    //elenxos eidikou kwdikou
    $isValid = false;
    if ($role == 'student' && $code === 'STUD2025') $isValid = true;
    if ($role == 'teacher' && $code === 'PROF2025') $isValid = true;

    //ama einai swstos
    if ($isValid) {
        //kruptografei ton kwdiko tou xrhsth
        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
        try {
            // kanei eisagwgh neou xrhsth sthn vash
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$user, $email, $hashed_pass, $role]);
           
            //kai anakateuthinei sth selida sundesis
            header("Location: login.php?msg=success");
        } 
        //otan to email uparxei hdh
        catch (PDOException $e) {
            $error = "Το email χρησιμοποιείται ήδη!";
        }
        
    } 
    // otan o kwdikos einai lathos
    else {
        $error = "Λάθος ειδικός κωδικός γραμματείας!";
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Εγγραφή - UniPortal</title>
  <link rel="stylesheet" href="register.css">
</head>
<body>

    
<div class="register-plaisio">

 <h3>Δημιουργία Λογαριασμού</h3>

<?php if($error): ?>
  <div class="error-box"><?= $error ?></div>
<?php endif; ?>

  <form method="POST">
     <label>Όνομα Χρήστη</label>
     <input type="text" name="username" required>

     <label>Email</label>
     <input type="email" name="email" required>

     <label>Κωδικός</label>
      <input type="password" name="password" required>

     <label>Ρόλος</label>
     <select name="role">
      <option value="student">Φοιτητής</option>
      <option value="teacher">Καθηγητής</option>
 </select>

     <label class="red-label">Κωδικός Γραμματείας</label>
     <input type="text" name="special_code" required>

 <button>Εγγραφή</button>
</form>

  
<p class="bottom-text">
  Έχετε λογαριασμό; <a href="login.php">Συνδεθείτε</a>
 </p>

 
</div>

    
</body>

</html>
