<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conn = new mysqli('localhost', 'your_db_user', 'your_db_password', 'campus_marketplace');
$conn->set_charset('utf8mb4');