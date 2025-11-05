<?php
require_once 'db_connect.php';

/* ---------- USER FUNCTIONS ---------- */
function registerUser($username, $password) {
    $conn = connectDB();
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $hash);
    $stmt->execute();

    $stmt->close();
    $conn->close();
}

function loginUser($username, $password) {
    $conn = connectDB();
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    $stmt->close();
    $conn->close();

    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return false;
}

/* ---------- STUDENT FUNCTIONS ---------- */
function getAllStudents() {
    $conn = connectDB();
    $res = $conn->query("SELECT * FROM student_tbl ORDER BY stud_id");
    $students = [];
    while ($row = $res->fetch_assoc()) {
        $students[] = $row;
    }
    $conn->close();
    return $students;
}

function getStudentById($id) {
    $conn = connectDB();
    $stmt = $conn->prepare("SELECT * FROM student_tbl WHERE stud_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $student = $res->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $student;
}

function addStudent($data) {
    $conn = connectDB();
    $stmt = $conn->prepare("INSERT INTO student_tbl (name, program_id, allowance) VALUES (?, ?, ?)");
    $stmt->bind_param("sid", $data['name'], $data['program_id'], $data['allowance']);
    $stmt->execute();
    $stmt->close();
    $conn->close();
}

function updateStudent($id, $data) {
    $conn = connectDB();

    $stmt = $conn->prepare("UPDATE student_tbl SET name = ?, program_id = ?, allowance = ? WHERE stud_id = ?");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
 //$stmt->bind_param("sidi", $data['name'], $data['program_id'], $data['allowance'], $id);
   //// if (!$stmt->execute()) {
       // die("Execute failed: " . $stmt->error);
    //}

    $stmt->close();
    $conn->close();
}




function deleteStudent($id) {
    $conn = connectDB();
    $stmt = $conn->prepare("DELETE FROM student_tbl WHERE stud_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    $conn->close();
}

/* ---------- PROGRAM FUNCTIONS ---------- */
function getAllPrograms() {
    $conn = connectDB();
    $res = $conn->query("SELECT * FROM program_tbl ORDER BY program_id");
    $programs = [];
    while ($row = $res->fetch_assoc()) {
        $programs[] = $row;
    }
    $conn->close();
    return $programs;
}
?>
