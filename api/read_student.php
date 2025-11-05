<?php
header('Content-Type: application/json');

$conn = new mysqli('localhost', 'root', '', 'enrollment');
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'DB connection failed']);
    exit;
}

$sql = "SELECT s.stud_id, s.name, p.program_id, s.allowance
        FROM student_tbl s
        LEFT JOIN program_tbl p ON s.program_id = p.program_id";
$result = $conn->query($sql);
$students = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
    echo json_encode(['success' => true, 'students' => $students]);
} else {
    echo json_encode(['success' => false, 'students' => []]);
}

$conn->close();
?>
