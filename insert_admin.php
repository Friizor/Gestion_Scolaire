<?php
/**
 * Insert Admin Password Script
 * Inserts the hashed admin password into the admin table
 */

require_once 'connect.php';

// The password to hash
$password = "RENGOKU@.*";

// Hash the password using PHP's password_hash function with PASSWORD_DEFAULT
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// SQL query to insert admin data
$sql = "INSERT INTO admin (id, adminPassword) VALUES (?, ?)";

// Prepare the statement
$stmt = $conn->prepare($sql);

if ($stmt) {
    // Bind parameters (id = 1, hashed password)
    $adminId = 1;
    $stmt->bind_param("is", $adminId, $hashedPassword);
    
    // Execute the query
    if ($stmt->execute()) {
        echo "<h2>Admin Password Inserted Successfully!</h2>";
        echo "<p><strong>Admin ID:</strong> 1</p>";
        echo "<p><strong>Original Password:</strong> " . htmlspecialchars($password) . "</p>";
        echo "<p><strong>Hashed Password:</strong> " . htmlspecialchars($hashedPassword) . "</p>";
        echo "<p><strong>Status:</strong> Admin account created successfully!</p>";
    } else {
        echo "<h2>Error inserting admin password:</h2>";
        echo "<p>" . $stmt->error . "</p>";
    }
    
    // Close statement
    $stmt->close();
} else {
    echo "<h2>Error preparing statement:</h2>";
    echo "<p>" . $conn->error . "</p>";
}

// Close connection
$conn->close();

echo "<br><a href='index.php'>← Back to Dashboard</a>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Admin Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        h2 {
            color: #333;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
        }
        p {
            margin: 10px 0;
            padding: 5px;
            background-color: white;
            border-radius: 4px;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        a:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
</body>
</html>
