<?php
$host = 'localhost';
$username = 'root';
$password = '';

echo "Connecting to MySQL server...\n";
$conn = @mysqli_connect($host, $username, $password);
if (!$conn) {
    die("FAILED to connect to MySQL: " . mysqli_connect_error() . "\n");
}
echo "Connected successfully to MySQL.\n";

// 1. Create database db_pwl
$sql_db = "CREATE DATABASE IF NOT EXISTS db_pwl";
if (mysqli_query($conn, $sql_db)) {
    echo "Database 'db_pwl' created or already exists.\n";
} else {
    die("Error creating database: " . mysqli_error($conn) . "\n");
}

// Select the database
mysqli_select_db($conn, 'db_pwl');

// 2. Create users table
$sql_table = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $sql_table)) {
    echo "Table 'users' created or already exists.\n";
} else {
    die("Error creating table: " . mysqli_error($conn) . "\n");
}

// 3. Insert default users if table is empty
$check_empty = mysqli_query($conn, "SELECT COUNT(*) as count FROM users");
$row = mysqli_fetch_assoc($check_empty);

if ($row['count'] == 0) {
    echo "Table 'users' is empty, inserting default users...\n";

    // Hash passwords using password_hash
    $admin_pw = password_hash('admin123', PASSWORD_DEFAULT);
    $manager_pw = password_hash('manager123', PASSWORD_DEFAULT);
    $staf_pw = password_hash('staf123', PASSWORD_DEFAULT);

    $sql_insert = "INSERT INTO users (username, password, email, role) VALUES 
        ('admin', '$admin_pw', 'admin@example.com', 'admin'),
        ('manager', '$manager_pw', 'manager@example.com', 'manager'),
        ('staf', '$staf_pw', 'staf@example.com', 'staf')";

    if (mysqli_query($conn, $sql_insert)) {
        echo "Default users inserted successfully:\n";
        echo " - Username: admin / Password: admin123 (Role: admin)\n";
        echo " - Username: manager / Password: manager123 (Role: manager)\n";
        echo " - Username: staf / Password: staf123 (Role: staf)\n";
    } else {
        echo "Error inserting default users: " . mysqli_error($conn) . "\n";
    }
} else {
    echo "Table 'users' already has records, skipped insertion.\n";
}

mysqli_close($conn);
echo "\nDatabase setup finished successfully!\n";
