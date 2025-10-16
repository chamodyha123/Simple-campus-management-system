<?php
$conn = new mysqli("localhost","root","1234","campus",3306);
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);


if (isset($_GET['delete']) && isset($_GET['table'])) {
    $id = intval($_GET['delete']);
    $table = $_GET['table'];

    
    $allowed = ['course','lecturer','student'];
    if (in_array($table,$allowed)) {
        $stmt = $conn->prepare("DELETE FROM $table WHERE id=?");
        $stmt->bind_param("i",$id);
        $stmt->execute();
        $stmt->close();
        header("Location: index.php?msg=deleted");
        exit;
    }
}


$courses   = $conn->query("SELECT id,name FROM course");
$lecturers = $conn->query("SELECT lecturer.id,lecturer.name,course.name AS course_name 
                           FROM lecturer LEFT JOIN course ON lecturer.course_id=course.id");
$students  = $conn->query("SELECT student.id,student.first_name,student.last_name,student.age,student.email,
                           student.gender,course.name AS course_name,student.batch,student.hobby
                           FROM student LEFT JOIN course ON student.course_id=course.id");
?>
<!DOCTYPE html>
<html>
<head>
<title>Campus Data</title>
<style>
body{
  font-family:'Segoe UI',Arial,sans-serif;
  margin:0;
  background:#f4f4f4;
  padding:20px;
}
h1{
  text-align:center;
}
.table-container{
  margin:30px auto;
  width:90%;
  background:#fff;
  padding:20px;
  border-radius:10px;
  box-shadow:0 4px 10px rgba(0,0,0,0.1);
}
table{
  width:100%;
  border-collapse:collapse;
}
th,td{
  padding:10px;
  border-bottom:1px solid #ddd;
  text-align:left;
}
th{
  background:#007bff;
  color:#fff;
}
tr:hover{
  background:#f1f1f1;
}
a.delete{
  background:#dc3545;
  color:#fff;
  padding:5px 8px;
  border-radius:4px;
  text-decoration:none;
  font-size:13px;
}
a.delete:hover{
  background:#b52a38;
}
.msg{
  text-align:center;
  color:green;
  font-weight:bold;
}
.navbar{
  text-align:center;
  margin-bottom:20px;
}
.navbar a{
  background:#007bff;
  color:#fff;
  padding:10px 15px;
  border-radius:5px;
  text-decoration:none;
  margin:0 5px;
}
.navbar a:hover{
  background:#0056b3;
}
</style>
</head>
<body>

<h1>Campus Data</h1>
<div class="navbar">
  <a href="admin.php?page=add_course">Add Course</a>
  <a href="admin.php?page=add_lecturer">Add Lecturer</a>
  <a href="admin.php?page=add_student">Add Student</a>
</div>

<?php if(isset($_GET['msg']) && $_GET['msg']=="deleted"){ ?>
  <p class="msg">Record deleted successfully!</p>
<?php } ?>

<div class="table-container">
<h2>Courses</h2>
<table>
<tr><th>ID</th><th>Name</th><th>Action</th></tr>
<?php while($c=$courses->fetch_assoc()){ ?>
<tr>
  <td><?= $c['id']?></td>
  <td><?= htmlspecialchars($c['name'])?></td>
  <td><a class="delete" href="?table=course&delete=<?= $c['id']?>"
         onclick="return confirm('Delete this course?')">Delete</a></td>
</tr>
<?php } ?>
</table>
</div>

<div class="table-container">
<h2>Lecturers</h2>
<table>
<tr><th>ID</th><th>Name</th><th>Course</th><th>Action</th></tr>
<?php while($l=$lecturers->fetch_assoc()){ ?>
<tr>
  <td><?= $l['id']?></td>
  <td><?= htmlspecialchars($l['name'])?></td>
  <td><?= htmlspecialchars($l['course_name'])?></td>
  <td><a class="delete" href="?table=lecturer&delete=<?= $l['id']?>"
         onclick="return confirm('Delete this lecturer?')">Delete</a></td>
</tr>
<?php } ?>
</table>
</div>

<div class="table-container">
<h2>Students</h2>
<table>
<tr><th>ID</th><th>Name</th><th>Age</th><th>Email</th><th>Gender</th><th>Course</th><th>Batch</th><th>Hobbies</th><th>Action</th></tr>
<?php while($s=$students->fetch_assoc()){ 
  $hobbies = json_decode($s['hobby'],true);
  $hobbyStr = $hobbies ? implode(", ",$hobbies) : "";
?>
<tr>
  <td><?= $s['id']?></td>
  <td><?= htmlspecialchars($s['first_name']." ".$s['last_name'])?></td>
  <td><?= $s['age']?></td>
  <td><?= htmlspecialchars($s['email'])?></td>
  <td><?= htmlspecialchars($s['gender'])?></td>
  <td><?= htmlspecialchars($s['course_name'])?></td>
  <td><?= htmlspecialchars($s['batch'])?></td>
  <td><?= htmlspecialchars($hobbyStr)?></td>
  <td><a class="delete" href="?table=student&delete=<?= $s['id']?>"
         onclick="return confirm('Delete this student?')">Delete</a></td>
</tr>
<?php } ?>
</table>
</div>

</body>
</html>
