<?php
$host = "localhost";
$user = "root";
$pass = "1234";
$port = 3306;
$db   = "campus";

$conn = new mysqli($host, $user, $pass, $db, $port);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$courses = [];
$result = $conn->query("SELECT id, name FROM course");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $age        = $_POST['age'];
    $email      = $_POST['email'];
    $gender     = $_POST['gender'];
    $course_id  = $_POST['course_id'];
    $batch      = $_POST['batch'];
    $hobbies    = isset($_POST['hobby']) ? $_POST['hobby'] : []; 
    $hobby_json = json_encode($hobbies); 

    $sql = "INSERT INTO student (first_name, last_name, age, email, gender, course_id, batch, hobby) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssisisss", $first_name, $last_name, $age, $email, $gender, $course_id, $batch, $hobby_json);

    if ($stmt->execute()) {
        $message = "Student added successfully!";
    } else {
        $message = "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <style>
        
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #04f17bff, #04f17bff, #04f17bff);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .content {
            width: 420px;
        }
        form {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            margin-bottom: 15px;
            color: #333;
        }
        label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
            color: #555;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
        }
        input:focus, select:focus {
            border-color: #4364f7;
            outline: none;
        }
        .radio-group, .checkbox-group {
            margin-top: 5px;
        }
        .radio-group input,
        .checkbox-group input {
            width: auto;
            margin-right: 5px;
        }
        button {
            margin-top: 20px;
            padding: 12px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
            width: 48%;
        }
        .save {
            background: #28a745;
            color: #fff;
        }
        .back {
            background: #6c757d;
            color: #fff;
            float: right;
        }
        .msg {
            margin-top: 15px;
            font-weight: bold;
            text-align: center;
            color: #fff;
            background: #28a745;
            padding: 10px;
            border-radius: 6px;
        }
    </style>
</head>
<body>
<div class="content">
    <h2>Add Student</h2>

    <?php if ($message) { echo "<p class='msg'>$message</p>"; } ?>

    <form method="POST">
        <label>First Name:</label>
        <input type="text" name="first_name" required>

        <label>Last Name:</label>
        <input type="text" name="last_name" required>

        <label>Age:</label>
        <input type="number" name="age" min="1">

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
            <option value="">-- Select --</option>
            <?php foreach ($courses as $c) { ?>
                <option value="<?= $c['id'] ?>"><?= $c['name'] ?></option>
            <?php } ?>
        </select>

        <label>Intake:</label>
        <select name="batch">
            <option value="2025A">2025A</option>
            <option value="2025B">2025B</option>
            <option value="2026A">2026A</option>
            <option value="2026B">2026B</option>
        </select>

        <label>Hobbies (choose any):</label>
        <div class="checkbox-group">
            <input type="checkbox" name="hobby[]" value="Reading"> Reading
            <input type="checkbox" name="hobby[]" value="Coding"> Coding
            <input type="checkbox" name="hobby[]" value="Gaming"> Gaming
            <input type="checkbox" name="hobby[]" value="Music"> Music
        </div>

        <div style="display: flex; justify-content: space-between;">
            <button type="submit" class="save">Save</button>
            <button type="button" class="back" onclick="window.location.href='index.php'">Back</button>
        </div>
    </form>
</div>
</body>
</html>
