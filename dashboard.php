<?php

session_start();

$conn = mysqli_connect("localhost", "root", "", "university_site");


if (!isset($_SESSION['user_id'])) {
 header("Location: login.php");
 exit();
}


$user_id  = $_SESSION['user_id'];
$role     = $_SESSION['role_id'];
$username = $_SESSION['username'];


/* anevasma ergasias*/
if (isset($_POST['upload_btn'])) {
 $course_id = $_POST['course_id'];
 $file_name = time() . "_" . $_FILES['my_file']['name'];
 $path = "uploads/" . $file_name;

    
    
 if (move_uploaded_file($_FILES['my_file']['tmp_name'], $path)) {
$stmt = $conn->prepare("INSERT INTO submissions (student_id, course_id, submission_text) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $user_id, $course_id, $path);
$stmt->execute();
 echo "<script>alert('Εστάλη!');</script>";
    }
}



/* vathmologisi ergasias */
if (isset($_POST['grade_btn'])) {
 $stmt = $conn->prepare("UPDATE submissions SET grade = ? WHERE id = ?");
 $stmt->bind_param("ii", $_POST['grade'], $_POST['sub_id']);
 $stmt->execute();
    echo "<script>alert('Ολοκληρώθηκε!');</script>";
}

/* epistrefei onomata mathimatwn apo db */
$page = $_GET['page'] ?? 'home';

function getCourses($conn) {
    return mysqli_query($conn, "SELECT * FROM courses");
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<link rel="stylesheet" href="dashboard.css">
</head>
<body>

<div class="layout">

   
<div class="sidebar">
        
<h5>DASHBOARD</h5>

<a href="index.php" class="nav-link"> Αρχική</a>
        
<a href="dashboard.php" class="nav-link <?= $page=='home'?'active-link':'' ?>">Μαθήματα</a>

        
        
<?php if ($role == 'student'): ?>
<a href="?page=upload" class="nav-link <?= $page=='upload'?'active-link':'' ?>">Ανέβασμα</a>
<a href="?page=grades" class="nav-link <?= $page=='grades'?'active-link':'' ?>">Βαθμοί</a>
<?php else: ?>
<a href="?page=manage" class="nav-link <?= $page=='manage'?'active-link':'' ?>">Βαθμολόγηση</a>
<?php endif; ?>

<hr>
 <a href="logout.php" class="nav-link logout">Έξοδος</a>
 </div>

    
<div class="main">

<div class="header">
<h2>Γεια σου, <?= htmlspecialchars($username) ?></h2>
<span class="badge">Ρόλος: <?= $role ?></span>
 </div>

 <div class="plasio">

<?php
           
 if ($page == 'home') {
echo "<h3>Διαθέσιμα Μαθήματα</h3><hr>";
$res = getCourses($conn);
while ($c = mysqli_fetch_assoc($res)) {
 echo "<div>• {$c['course_name']}</div>";
    }
 }

/* anevasma ergasias */
if ($page == 'upload' && $role == 'student') {
   ?>
 <h3>Ανέβασμα Εργασίας</h3><hr>

<form method="POST" enctype="multipart/form-data">
 <select name="course_id">
                        
                        
 <?php
$res = getCourses($conn);
 while ($c = mysqli_fetch_assoc($res)) {
echo "<option value='{$c['id']}'>{$c['course_name']}</option>";
    }
 ?>
   </select>

 <input type="file" name="my_file" required>
<button name="upload_btn">Υποβολή</button>
</form>
<?php
    }

    
/* epistrefei vathmologisi twn ergasiwn */
 if ($page == 'grades' && $role == 'student') {

echo "<h3>Οι Βαθμοί μου</h3><hr>";

    $q = "
SELECT s.grade, c.course_name 
 FROM submissions s 
 JOIN courses c ON s.course_id = c.id 
 WHERE student_id = $user_id
   ";
   $res = mysqli_query($conn, $q);

  echo "<table>";
  while ($g = mysqli_fetch_assoc($res)) {
  $grade = $g['grade'] ?? "UNGRADED";
   echo "<tr><td>{$g['course_name']}</td><td><b>$grade</b></td></tr>";
 }
echo "</table>";
 }

 /* vathmologisi ergasiwn apo kathigiti*/
 if ($page == 'manage' && $role == 'teacher') {

echo "<h3>Βαθμολόγηση Φοιτητών</h3><hr>";

$q = "
  SELECT s.*, u.username 
    FROM submissions s 
     JOIN users u ON s.student_id = u.id
 ";
 $res = mysqli_query($conn, $q);

  while ($s = mysqli_fetch_assoc($res)) {
   ?>
                
  <div class="submission-row">
   <div>
   <b><?= $s['username'] ?></b> |
   <a href="<?= $s['submission_text'] ?>" target="_blank">Αρχείο</a>
    </div>

  <form method="POST" class="grade-box">
  <input type="number" name="grade" class="grade-input" value="<?= $s['grade'] ?>">
  <input type="hidden" name="sub_id" value="<?= $s['id'] ?>">
   <button name="grade_btn" class="grade-btn">OK</button>
  </form>
 </div>
                    <?php
                }
            }
            ?>

        </div>
    </div>

</div>

</body>

</html>
