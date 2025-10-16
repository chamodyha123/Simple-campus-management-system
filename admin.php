<?php

$conn = new mysqli("localhost","root","1234","campus",3306);
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);


$courses = [];
$res = $conn->query("SELECT id,name FROM course");
while($row=$res->fetch_assoc()) $courses[]=$row;


$message="";
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($page == "add_course") {
        $name = $_POST['name'];
        $stmt = $conn->prepare("INSERT INTO course(name) VALUES(?)");
        $stmt->bind_param("s", $name);
        if ($stmt->execute()) {
            header("Location: index.php?success=course"); 
            exit;
        } else {
            $message = "Error: " . $stmt->error;
        }
        $stmt->close();
    }

    if ($page == "add_lecturer") {
        $name = $_POST['name'];
        $course_id = $_POST['course_id'];
        $stmt = $conn->prepare("INSERT INTO lecturer(name,course_id) VALUES(?,?)");
        $stmt->bind_param("si", $name, $course_id);
        if ($stmt->execute()) {
            header("Location: index.php?success=lecturer"); 
            exit;
        } else {
            $message = "Error: " . $stmt->error;
        }
        $stmt->close();
    }

    if ($page == "add_student") {
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $age = $_POST['age'];
        $email = $_POST['email'];
        $gender = $_POST['gender'];
        $course_id = $_POST['course_id'];
        $batch = $_POST['batch'];
        $hobbies = isset($_POST['hobby']) ? $_POST['hobby'] : [];
        $hobby_json = json_encode($hobbies);
        $stmt = $conn->prepare("INSERT INTO student(first_name,last_name,age,email,gender,course_id,batch,hobby) VALUES(?,?,?,?,?,?,?,?)");
        $stmt->bind_param("ssisisss", $first_name, $last_name, $age, $email, $gender, $course_id, $batch, $hobby_json);
        if ($stmt->execute()) {
            header("Location: index.php?success=student"); 
            exit;
        } else {
            $message = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}

?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>
<style>

body{
  font-family:'Segoe UI',Arial,sans-serif;
  margin:0;
  background:linear-gradient(135deg,#e2ebf0,#cfd9df);
  min-height:100vh;
}


.navbar{
  background:linear-gradient(45deg,#007bff,#00c6ff);
  padding:20px;
  color:#fff;
  text-align:center;
  box-shadow:0 2px 8px rgba(0,0,0,0.2);
}
.navbar h1{
  margin:0;
  font-size:28px;
}


.menu{
  display:flex;
  justify-content:center;
  background:#fff;
  box-shadow:0 2px 6px rgba(0,0,0,0.1);
}
.menu a{
  padding:15px 25px;
  display:block;
  color:#333;
  text-decoration:none;
  font-weight:600;
  transition:background 0.3s,color 0.3s;
}
.menu a:hover{
  background:#007bff;
  color:#fff;
}


.container{
  display:flex;
  justify-content:center;
  align-items:flex-start;
  padding:40px;
}

form{
  background:#fff;
  padding:30px;
  border-radius:12px;
  box-shadow:0 8px 20px rgba(0,0,0,0.15);
  width:420px;
  animation:fadeIn 0.5s ease;
}
form h2{
  text-align:center;
  margin-top:0;
  color:#007bff;
}

label{
  display:block;
  margin-top:15px;
  font-weight:600;
  color:#444;
}
input,select{
  width:100%;
  padding:10px;
  margin-top:5px;
  border:1px solid #ccc;
  border-radius:6px;
  box-sizing:border-box;
  font-size:14px;
}
input:focus,select:focus{
  outline:none;
  border-color:#007bff;
  box-shadow:0 0 4px rgba(0,123,255,0.4);
}
.radio-group,.checkbox-group{
  margin-top:5px;
}
button{
  margin-top:20px;
  width:100%;
  padding:12px;
  background:#007bff;
  color:#fff;
  border:none;
  border-radius:6px;
  font-size:16px;
  cursor:pointer;
  transition:background 0.3s;
}
button:hover{
  background:#0056b3;
}

.msg{
  text-align:center;
  font-weight:bold;
  color:#28a745;
  margin-bottom:20px;
}

/* small animation */
@keyframes fadeIn{
  from{opacity:0;transform:translateY(15px);}
  to{opacity:1;transform:translateY(0);}
}
</style>
</head>
<body>

<div class="navbar">
  <h1>Admin Panel</h1>
</div>
<div class="menu">
  <a href="?page=add_course">Add Course</a>
  <a href="?page=add_lecturer">Add Lecturer</a>
  <a href="?page=add_student">Add Student</a>
</div>

<div class="container">
<?php if($page=="home"){ ?>
  <h2>Welcome to Admin Panel</h2>
<?php } ?>

<?php if($message) echo "<p class='msg'>$message</p>"; ?>

<?php if($page=="add_course"){ ?>
<form method="POST">
<h2>Add Course</h2>
<label>Course Name:</label>
<input type="text" name="name" required>
<button type="submit">Save</button>
</form>
<?php } ?>

<?php if($page=="add_lecturer"){ ?>
<form method="POST">
<h2>Add Lecturer</h2>
<label>Name:</label>
<input type="text" name="name" required>
<label>Course:</label>
<select name="course_id" required>
  <option value="">Select</option>
  <?php foreach($courses as $c){ ?>
    <option value="<?= $c['id']?>"><?= $c['name']?></option>
  <?php } ?>
</select>
<button type="submit">Save</button>
</form>
<?php } ?>

<?php if($page=="add_student"){ ?>
<form method="POST">
<h2>Add Student</h2>
<label>First Name:</label>
<input type="text" name="first_name" required>
<label>Last Name:</label>
<input type="text" name="last_name" required>
<label>Age:</label>
<input type="number" name="age">
<label>Email:</label>
<input type="email" name="email">
<label>Gender:</label>
<div class="radio-group">
<input type="radio" name="gender" value="Male"> Male
<input type="radio" name="gender" value="Female"> Female
<input type="radio" name="gender" value="Other"> Other
</div>
<label>Course:</label>
<select name="course_id" required>
<option value="">Select</option>
<?php foreach($courses as $c){ ?>
<option value="<?= $c['id']?>"><?= $c['name']?></option>
<?php } ?>
</select>
<label>Intake:</label>
<select name="batch">
<option value="2025A">2025A</option>
<option value="2025B">2025B</option>
<option value="2026A">2026A</option>
<option value="2026B">2026B</option>
</select>
<label>Hobbies:</label>
<div class="checkbox-group">
<input type="checkbox" name="hobby[]" value="Reading"> Reading
<input type="checkbox" name="hobby[]" value="Coding"> Coding
<input type="checkbox" name="hobby[]" value="Gaming"> Gaming
<input type="checkbox" name="hobby[]" value="Music"> Music
</div>
<button type="submit">Save</button>
</form>
<?php } ?>

</div>

</body>
</html>
