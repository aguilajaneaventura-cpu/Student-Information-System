<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'student_information_system');

function getConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    return $conn;
}

function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function formatDate($date) {
    return date('M d, Y', strtotime($date));
}

function getLetterGrade($numeric) {
    if ($numeric >= 93) return 'A';
    if ($numeric >= 90) return 'A-';
    if ($numeric >= 87) return 'B+';
    if ($numeric >= 83) return 'B';
    if ($numeric >= 80) return 'B-';
    if ($numeric >= 77) return 'C+';
    if ($numeric >= 73) return 'C';
    if ($numeric >= 70) return 'C-';
    if ($numeric >= 67) return 'D+';
    if ($numeric >= 60) return 'D';
    return 'F';
}
?>