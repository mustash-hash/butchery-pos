<?php
// Admin Login Fix Script
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/database.php';

echo "<h2>Fixing Admin Login...</h2>";
echo "<hr>";

$conn = getConnection();

// Generate correct password hash for 'admin123'
$correctPassword = 'admin123';
$newHash = password_hash($correctPassword, PASSWORD_DEFAULT);

echo "<p>Generated new password hash for 'admin123'</p>";
echo "<p>Hash: " . substr($newHash, 0, 30) . "...</p><br>";

// Check if admin user exists
$checkUser = $conn->query("SELECT id FROM users WHERE username = 'admin'");

if ($checkUser->num_rows > 0) {
    // Update existing admin user
    echo "<h3>Step 1: Updating existing admin user...</h3>";
    
    $stmt = $conn->prepare("UPDATE users SET password = ?, full_name = 'System Administrator', role = 'admin', status = 'active' WHERE username = 'admin'");
    $stmt->bind_param("s", $newHash);
    
    if ($stmt->execute()) {
        echo "✓ Admin user updated successfully!<br><br>";
    } else {
        echo "✗ Error updating admin user: " . $conn->error . "<br><br>";
    }
    $stmt->close();
    
} else {
    // Create new admin user
    echo "<h3>Step 1: Creating new admin user...</h3>";
    
    $stmt = $conn->prepare("INSERT INTO users (username, password, full_name, email, role, status) VALUES ('admin', ?, 'System Administrator', 'admin@butchery.com', 'admin', 'active')");
    $stmt->bind_param("s", $newHash);
    
    if ($stmt->execute()) {
        echo "✓ Admin user created successfully!<br><br>";
    } else {
        echo "✗ Error creating admin user: " . $conn->error . "<br><br>";
    }
    $stmt->close();
}

// Verify the fix
echo "<h3>Step 2: Verifying login credentials...</h3>";

$verifyResult = $conn->query("SELECT username, password, full_name, role, status FROM users WHERE username = 'admin'");

if ($verifyResult->num_rows > 0) {
    $user = $verifyResult->fetch_assoc();
    
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Value</th><th>Status</th></tr>";
    echo "<tr><td>Username</td><td>" . $user['username'] . "</td><td style='color:green;'>✓</td></tr>";
    echo "<tr><td>Full Name</td><td>" . $user['full_name'] . "</td><td style='color:green;'>✓</td></tr>";
    echo "<tr><td>Role</td><td>" . $user['role'] . "</td><td style='color:green;'>✓</td></tr>";
    echo "<tr><td>Status</td><td>" . $user['status'] . "</td><td style='color:green;'>✓</td></tr>";
    
    // Test password
    if (password_verify('admin123', $user['password'])) {
        echo "<tr><td>Password Test</td><td>admin123</td><td style='color:green;'><strong>✓ VERIFIED</strong></td></tr>";
    } else {
        echo "<tr><td>Password Test</td><td>admin123</td><td style='color:red;'><strong>✗ FAILED</strong></td></tr>";
    }
    
    echo "</table><br>";
    
    // Final verification
    if (password_verify('admin123', $user['password'])) {
        echo "<hr>";
        echo "<div style='background:#d4edda; border:1px solid #c3e6cb; padding:15px; border-radius:5px;'>";
        echo "<h3 style='color:#155724; margin-top:0;'>✓ SUCCESS! Admin login has been fixed!</h3>";
        echo "<p style='color:#155724;'><strong>You can now login with:</strong></p>";
        echo "<ul style='color:#155724;'>";
        echo "<li><strong>Username:</strong> admin</li>";
        echo "<li><strong>Password:</strong> admin123</li>";
        echo "</ul>";
        echo "<p><a href='login.php' style='display:inline-block; padding:10px 20px; background:#667eea; color:white; text-decoration:none; border-radius:5px;'>Go to Login Page</a></p>";
        echo "</div>";
    } else {
        echo "<hr>";
        echo "<div style='background:#f8d7da; border:1px solid #f5c6cb; padding:15px; border-radius:5px;'>";
        echo "<h3 style='color:#721c24; margin-top:0;'>✗ Fix failed - Password verification still failing</h3>";
        echo "<p style='color:#721c24;'>Please contact support or check PHP password functions.</p>";
        echo "</div>";
    }
} else {
    echo "<hr>";
    echo "<div style='background:#f8d7da; border:1px solid #f5c6cb; padding:15px; border-radius:5px;'>";
    echo "<h3 style='color:#721c24; margin-top:0;'>✗ Admin user not found after fix attempt</h3>";
    echo "<p style='color:#721c24;'>There may be a database issue. Please check MySQL connection.</p>";
    echo "</div>";
}

$conn->close();
?>

<style>
    body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
    h2 { color: #667eea; }
    h3 { color: #333; }
    table { border-collapse: collapse; margin: 10px 0; background: white; }
    th { background: #667eea; color: white; padding: 10px; }
    td { padding: 8px; }
    tr:nth-child(even) { background: #f9f9f9; }
</style>
