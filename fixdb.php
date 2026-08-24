<?php
include 'c:/new/htdocs/myproject/config.php';

// Add missing columns to Users
$conn->query("ALTER TABLE Users ADD COLUMN Phone VARCHAR(20) DEFAULT ''");
$conn->query("ALTER TABLE Users ADD COLUMN Address TEXT");

// Add missing Status to Orders
$conn->query("ALTER TABLE Orders ADD COLUMN Status VARCHAR(50) DEFAULT 'Pending'");

// Rename created_at to OrderDate in Orders
$conn->query("ALTER TABLE Orders CHANGE created_at OrderDate DATETIME DEFAULT CURRENT_TIMESTAMP");

echo "Database fixed!";
?>
