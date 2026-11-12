<?php
require 'config.php';

// Common English to Nepali category translations
$translations = [
    'Politics' => 'राजनीति',
    'Sports' => 'खेलकुद',
    'Business' => 'व्यापार',
    'Technology' => 'प्रविधि',
    'Entertainment' => 'मनोरञ्जन',
    'Health' => 'स्वास्थ्य',
    'Education' => 'शिक्षा',
    'International' => 'अन्तर्राष्ट्रिय',
    'National' => 'राष्ट्रिय',
    'Local' => 'स्थानीय',
    'Economy' => 'अर्थतन्त्र',
    'Culture' => 'संस्कृति',
    'Science' => 'विज्ञान',
    'Travel' => 'यात्रा',
    'Food' => 'खाना',
    'Fashion' => 'फ्यासन',
    'Lifestyle' => 'जीवनशैली',
    'Opinion' => 'मत',
    'Editorial' => 'सम्पादकीय',
    'Breaking News' => 'ताजा समाचार'
];

echo "<h2>Adding Default Nepali Category Names</h2>";

try {
    // First check if name_np column exists
    $mysqli->query("SELECT name_np FROM categories LIMIT 1");
    
    // Get existing categories
    $result = $mysqli->query("SELECT id, name, name_np FROM categories");
    $updated = 0;
    
    while ($row = $result->fetch_assoc()) {
        $english_name = $row['name'];
        $current_nepali = $row['name_np'];
        
        // If no Nepali name exists and we have a translation
        if (empty($current_nepali) && isset($translations[$english_name])) {
            $nepali_name = $translations[$english_name];
            
            $stmt = $mysqli->prepare("UPDATE categories SET name_np = ? WHERE id = ?");
            $stmt->bind_param("si", $nepali_name, $row['id']);
            
            if ($stmt->execute()) {
                echo "✅ Updated '{$english_name}' → '{$nepali_name}'<br>";
                $updated++;
            } else {
                echo "❌ Failed to update '{$english_name}'<br>";
            }
        } else if (!empty($current_nepali)) {
            echo "ℹ️ '{$english_name}' already has Nepali name: '{$current_nepali}'<br>";
        } else {
            echo "⚠️ No translation available for '{$english_name}'<br>";
        }
    }
    
    echo "<br><h3>Summary:</h3>";
    echo "Updated {$updated} categories with Nepali names.<br>";
    
    if ($updated > 0) {
        echo "<br>🎉 <strong>Success!</strong> Your categories now have Nepali names.<br>";
        echo "Switch to Nepali language on your site to see the translated category names.<br>";
    }
    
} catch (mysqli_sql_exception $e) {
    if (strpos($e->getMessage(), "name_np") !== false) {
        echo "❌ <strong>Error:</strong> Nepali columns don't exist yet.<br>";
        echo "Please run <a href='setup_nepali_db.php'>setup_nepali_db.php</a> first to add the required database columns.<br>";
    } else {
        echo "❌ Database error: " . $e->getMessage() . "<br>";
    }
}

echo "<br><br>";
echo "<a href='admin/manage_categories.php'>Manage Categories</a> | ";
echo "<a href='debug_nepali.php'>Check Database Status</a> | ";
echo "<a href='index.php'>Go to Home</a>";
?>