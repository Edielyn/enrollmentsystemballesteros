<?php
require_once '../student_function.php'; // go up one directory

if (isset($_GET['id'])) {
    deleteStudent($_GET['id']);
}

header('Location: ../index.php'); // redirect back to main index
exit;
?>
