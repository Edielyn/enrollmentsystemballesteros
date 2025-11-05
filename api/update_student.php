<?php
header('Content-Type: application/json');
require_once '../student_function.php';
$input = json_decode(file_get_contents('php://input'), true);
$id = (int)($input['stud_id'] ?? 0);
$name = trim($input['name'] ?? '');
$program_id = (int)($input['program_id'] ?? 0);
$allowance = floatval($input['allowance'] ?? 0);

if($id>0 && $name && $program_id){
    updateStudent($id,['name'=>$name,'program_id'=>$program_id,'allowance'=>$allowance]);
    echo json_encode(['success'=>true]);
} else {
    echo json_encode(['success'=>false,'error'=>'Invalid input']);
}
function updateStudent($id, $data) {
    $conn = connectDB();

    // adjust column name if your table uses 'stud_name'
    $stmt = $conn->prepare("UPDATE student_tbl SET stud_id= ?,name?, program_id = ?, allowance = ? WHERE stud_id = ?");
    $stmt->bind_param("sidi", $data['name'], $data['program_id'], $data['allowance'], $id);

    if (!$stmt->execute()) {
        die("Error updating student: " . $stmt->error);
    }

    $stmt->close();
    $conn->close();
}
