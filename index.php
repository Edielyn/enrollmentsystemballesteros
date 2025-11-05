<?php
session_start();
require_once 'student_function.php';
$students = getAllStudents();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Records</title>
<style>
  body { font-family: Arial, sans-serif; background: #f8f9fa; margin: 0; padding: 0; }
  h1 { text-align: center; color: #0078D7; margin-top: 30px; }
  .buttons { text-align: center; margin: 20px; }
  .btn {
    padding: 10px 18px; color: #fff; border: none;
    border-radius: 5px; margin: 5px; cursor: pointer;
    text-decoration: none; font-weight: bold;
  }
  .add { background: #28a745; }
  .history { background: #0078D7; }
  table {
    width: 90%; margin: 0 auto; border-collapse: collapse;
    background: #fff; box-shadow: 0 2px 6px rgba(0,0,0,0.1);
  }
  th, td { padding: 12px; text-align: center; border: 1px solid #ddd; }
  th { background: #0078D7; color: #fff; }
  tr:nth-child(even) { background: #f2f2f2; }
  a.action { color: #0078D7; text-decoration: none; margin: 0 5px; }
  a.action:hover { text-decoration: underline; }
</style>
</head>
<body>

<h1>Student Records</h1>
<div class="buttons">
  <a href="add_student.php" class="btn add">+ Add Student</a>

</div>

<table>
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Program ID</th>
    <th>Allowance</th>
    <th>Actions</th>
  </tr>
  <?php if (!empty($students)): ?>
    <?php foreach ($students as $s): ?>
    <tr>
      <td><?= htmlspecialchars($s['stud_id']) ?></td>
      <td><?= htmlspecialchars($s['name']) ?></td>
      <td><?= htmlspecialchars($s['program_id']) ?></td>
      <td><?= number_format($s['allowance'], 2) ?></td>
      <td>
        <a href="edit_student.php?id=<?= $s['stud_id'] ?>" class="action">Edit</a>
        <a href="api/delete_stedent.php?id=<?= $s['stud_id'] ?>" class="action" onclick="return confirm('Delete this student?')">Delete</a>
      </td>
    </tr>
    <?php endforeach; ?>
  <?php else: ?>
    <tr><td colspan="5">No students found.</td></tr>
  <?php endif; ?>
</table>

</body>
</html>
