<?php
session_start();
require_once 'student_function.php';

// ✅ Check login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// ✅ Get ID (from URL or POST)
$id = isset($_POST['id']) ? (int)$_POST['id'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0);
$student = getStudentById($id);

if (!$student) {
    die("⚠️ Student not found!");
}

$message = "";

// ✅ When user clicks Update
if (isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $program_id = (int)$_POST['program_id'];
    $allowance = (float)$_POST['allowance'];

    if ($id > 0 && $name != "" && $program_id > 0) {
        updateStudent($id, [
            'name' => $name,
            'program_id' => $program_id,
            'allowance' => $allowance
        ]);

        // ✅ Redirect to dashboard after successful update
        header("Location: index.php?success=1");
        exit;
    } else {
        $message = "⚠️ Invalid student ID or missing fields!";
    }
}

$programs = getAllPrograms();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        label { display: block; margin-top: 10px; }
        input, select { padding: 5px; width: 250px; }
        button { margin-top: 15px; padding: 8px 15px; background: #007bff; color: white; border: none; cursor: pointer; }
        button:hover { background: #0056b3; }
        .msg { color: red; }
        a { text-decoration: none; color: #007bff; }
    </style>
</head>
<body>

<h2>Edit Student</h2>

<?php if ($message): ?>
<p class="msg"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="POST" action="edit_student.php?id=<?= $id ?>">
    <input type="hidden" name="id" value="<?= $id ?>">

    <label>Name:</label>
    <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required>

    <label>Program:</label>
    <select name="program_id" required>
        <option value="">-- Select Program --</option>
        <?php foreach ($programs as $p): ?>
            <option value="<?= $p['program_id'] ?>" <?= $student['program_id'] == $p['program_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($p['program_name'] ?? $p['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Allowance:</label>
    <input type="number" step="0.01" name="allowance" value="<?= htmlspecialchars($student['allowance']) ?>" required>

    <button type="submit" name="submit">Update Student</button>
</form>

<br>
<a href="index.php">← Back to Dashboard</a>

</body>
</html>
