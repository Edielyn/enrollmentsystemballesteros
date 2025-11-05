<?php
require_once 'student_function.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => $_POST['name'],
        'program_id' => $_POST['program_id'],
        'allowance' => $_POST['allowance']
    ];
    addStudent($data);
    $message = "✅ Student added successfully!";
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Add Student</title>
<style>
  body { font-family: Arial; background: #f9f9f9; padding: 40px; }
  h2 { text-align: center; color: #0078D7; }
  form { background: white; width: 300px; margin: auto; padding: 20px; border-radius: 8px; box-shadow: 0 0 6px #ccc; }
  input { width: 100%; margin: 8px 0; padding: 8px; }
  button { width: 100%; background: #28a745; color: #fff; padding: 10px; border: none; border-radius: 5px; }
  .msg { text-align: center; margin-top: 15px; }
  a { text-align: center; display: block; margin-top: 15px; color: #0078D7; text-decoration: none; }
</style>
</head>
<body>
<h2>Add Student</h2>
<form method="POST">
  <input type="text" name="name" placeholder="Name" required>
  <input type="number" name="program_id" placeholder="Program ID" required>
  <input type="number" step="0.01" name="allowance" placeholder="Allowance" required>
  <button type="submit">Add</button>
</form>
<div class="msg"><?= $message ?></div>
<a href="index.php">⬅ Back</a>
</body>
</html>
