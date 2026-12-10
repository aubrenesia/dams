<?php
// Database connection (MAMP default login: root / root)
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "disaster_db";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


function db_query($conn, $sql, $types = "", $params = []) {
    $stmt = $conn->prepare($sql);
    if ($types !== "") {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $rows;
}

function db_exec($conn, $sql, $types = "", $params = []) {
    $stmt = $conn->prepare($sql);
    if ($types !== "") {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = ["id" => $stmt->insert_id, "rows" => $stmt->affected_rows];
    $stmt->close();
    return $result;
}
?>
