<?php
/**
 * Database Connection File for Gestion Scolarité
 * Connects to the schoolmnaging database
 */

// Database configuration
$servername = "localhost";
$username = "root";        // Default XAMPP MySQL username
$password = "";            // Default XAMPP MySQL password (empty)
$dbname = "schoolmanaging";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8 for proper character encoding
$conn->set_charset("utf8");

// Optional: Set timezone
date_default_timezone_set('Africa/Casablanca'); // Adjust timezone as needed

// Function to safely close connection
function closeConnection($connection) {
    if ($connection) {
        $connection->close();
    }
}

// Function to execute prepared statements safely
function executeQuery($conn, $sql, $params = []) {
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return false;
    }
    
    if (!empty($params)) {
        $types = str_repeat('s', count($params)); // Default to string type
        $stmt->bind_param($types, ...$params);
    }
    
    $result = $stmt->execute();
    $stmt->close();
    
    return $result;
}

// Function to fetch data safely
function fetchData($conn, $sql, $params = []) {
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return false;
    }
    
    if (!empty($params)) {
        $types = str_repeat('s', count($params));
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    
    return $data;
}

// Test connection (uncomment for testing)
/*
if ($conn) {
    echo "Connected successfully to database: " . $dbname;
}
*/
?>
