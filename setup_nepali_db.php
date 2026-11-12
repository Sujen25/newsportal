<?php
require 'config.php';

echo "<h2>Setting up Nepali Language Support</h2>";

try {
    // Add Nepali columns to articles table
    echo "Adding title_np column to articles table...<br>";
    $mysqli->query("ALTER TABLE articles ADD COLUMN title_np TEXT AFTER title");
    echo "✅ title_np column added successfully<br>";
    
    echo "Adding content_np column to articles table...<br>";
    $mysqli->query("ALTER TABLE articles ADD COLUMN content_np LONGTEXT AFTER content");
    echo "✅ content_np column added successfully<br>";
    
    // Add Nepali column to categories table
    echo "Adding name_np column to categories table...<br>";
    $mysqli->query("ALTER TABLE categories ADD COLUMN name_np VARCHAR(255) AFTER name");
    echo "✅ name_np column added successfully<br>";
    
    echo "<br><h3>🎉 Database setup completed successfully!</h3>";
    echo "<p>You can now add Nepali content through the admin panel.</p>";
    
} catch (mysqli_sql_exception $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "ℹ️ Columns already exist - database is already set up for Nepali support.<br>";
    } else {
        echo "❌ Error: " . $e->getMessage() . "<br>";
    }
}

echo "<br><a href='debug_nepali.php'>Check Database Status</a> | <a href='index.php'>Go to Home</a>";
?>