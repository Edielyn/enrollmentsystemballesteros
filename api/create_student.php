<?php
header('Content-Type: application/json');
require_once '../student_function.php';
$input = json_decode(file_get_contents('php://input'), true);
$name = trim($input['name'] ?? '');
$program_id = (int)($input['program_id'] ?? 0);
$allowance = floatval($input['allowance'] ?? 0);

if($name && $program_id){
    createStudent(['name'=>$name,'program_id'=>$program_id,'allowance'=>$allowance]);
    echo json_encode(['success'=>true]);
} else {
    echo json_encode(['success'=>false,'error'=>'Invalid input']);
}
