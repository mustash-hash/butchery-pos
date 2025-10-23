<?php
// Database Diagnostic Script - Check Admin Login
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Butchery POS - Login Troubleshoot Diagnostic</h2>";
echo "<hr>";

// Step 1: Check PHP version
echo "<h3>1. PHP Version Check</h3>";
echo "PHP Version: " . phpversion() . "<br>";
echo "✓ PHP is working<br><br>";

// Step 2: Check database connection
echo "<h3>2. Database Connection Test</h3>";
require_once 'config/database.php';

try {
    $conn = getConnection();
    echo "✓ Database connection successful!<br>";
    echo "Connected to database: butchery_pos<br><br>";
} catch (Exception $e) {
    echo "✗ Database connection FAILED!<br>";
    echo "Error: " . $e->getMessage() . "<br>";
    echo "<strong>Solution:</strong> Make sure MySQL is running in XAMPP and database 'butchery_pos' exists.<br><br>";
    exit;
}

// Step 3: Check if users table exists
echo "<h3>3. Users Table Check</h3>";
$tableCheck = $conn->query("SHOW TABLES LIKE 'users'");
if ($tableCheck->num_rows > 0) {
    echo "✓ Users table exists<br><br>";
} else {
    echo "✗ Users table NOT found!<br>";
    echo "<strong>Solution:</strong> Run the database installation script.<br><br>";
    exit;
}

// Step 4: Check for admin user
echo "<h3>4. Admin User Check</h3>";
$result = $conn->query("SELECT id, username, full_name, role, status FROM users WHERE username = 'admin'");

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo "✓ Admin user found!<br>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Value</th></tr>";
    echo "<tr><td>ID</td><td>" . $user['id'] . "</td></tr>";
    echo "<tr><td>Username</td><td>" . $user['username'] . "</td></tr>";
    echo "<tr><td>Full Name</td><td>" . $user['full_name'] . "</td></tr>";
    echo "<tr><td>Role</td><td>" . $user['role'] . "</td></tr>";
    echo "<tr><td>Status</td><td>" . $user['status'] . "</td></tr>";
    echo "</table><br>";
    
    if ($user['status'] != 'active') {
        echo "⚠ WARNING: User status is '" . $user['status'] . "' (should be 'active')<br><br>";
    }
} else {
    echo "✗ Admin user NOT found!<br>";
    echo "<strong>Solution:</strong> Admin user needs to be created.<br><br>";
}

// Step 5: Check password hash
echo "<h3>5. Password Hash Check</h3>";
$passResult = $conn->query("SELECT password FROM users WHERE username = 'admin'");
if ($passResult->num_rows > 0) {
    $passData = $passResult->fetch_assoc();
    $storedHash = $passData['password'];
    
    echo "Stored password hash: " . substr($storedHash, 0, 30) . "...<br>";
    echo "Hash length: " . strlen($storedHash) . " characters<br>";
    
    // Test password verification
    $testPassword = 'admin123';
    if (password_verify($testPassword, $storedHash)) {
        echo "✓ Password 'admin123' verification: <strong style='color:green'>SUCCESS</strong><br>";
        echo "The password is correct!<br><br>";
    } else {
        echo "✗ Password 'admin123' verification: <strong style='color:red'>FAILED</strong><br>";
        echo "The stored password hash doesn't match 'admin123'<br>";
        echo "<strong>Solution:</strong> Password needs to be reset.<br><br>";
    }
} else {
    echo "✗ Could not retrieve password hash<br><br>";
}

// Step 6: Session test
echo "<h3>6. Session Test</h3>";
session_start();
if (session_status() == PHP_SESSION_ACTIVE) {
    echo "✓ Sessions are working<br>";
    echo "Session ID: " . session_id() . "<br><br>";
} else {
    echo "✗ Session not active<br><br>";
}

// Step 7: All users list
echo "<h3>7. All Users in Database</h3>";
$allUsers = $conn->query("SELECT id, username, full_name, role, status, created_at FROM users");
if ($allUsers->num_rows > 0) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Username</th><th>Full Name</th><th>Role</th><th>Status</th><th>Created</th></tr>";
    while ($u = $allUsers->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $u['id'] . "</td>";
        echo "<td>" . $u['username'] . "</td>";
        echo "<td>" . $u['full_name'] . "</td>";
        echo "<td>" . $u['role'] . "</td>";
        echo "<td>" . $u['status'] . "</td>";
        echo "<td>" . $u['created_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table><br>";
} else {
    echo "No users found in database!<br><br>";
}

// Summary
echo "<hr>";
echo "<h3>Summary & Recommendations</h3>";

$issues = [];
$solutions = [];

// Check all issues
if (!isset($user) || $user === null) {
    $issues[] = "Admin user doesn't exist";
    $solutions[] = "Create admin user by running fix script below";
}

if (isset($storedHash) && !password_verify('admin123', $storedHash)) {
    $issues[] = "Password hash is incorrect";
    $solutions[] = "Reset password using fix script below";
}

if (empty($issues)) {
    echo "<p style='color:green; font-weight:bold;'>✓ All checks passed! Login should work.</p>";
    echo "<p><strong>Try logging in again at:</strong> <a href='login.php'>login.php</a></p>";
    echo "<p><strong>Credentials:</strong><br>Username: admin<br>Password: admin123</p>";
} else {
    echo "<p style='color:red; font-weight:bold;'>✗ Issues found:</p>";
    echo "<ul>";
    foreach ($issues as $issue) {
        echo "<li>" . $issue . "</li>";
    }
    echo "</ul>";
    
    echo "<p><strong>Solutions:</strong></p>";
    echo "<ul>";
    foreach ($solutions as $solution) {
        echo "<li>" . $solution . "</li>";
    }
    echo "</ul>";
    
    // Auto-fix button
    echo "<hr>";
    echo "<h3>Quick Fix</h3>";
    echo "<p>Click the button below to automatically fix the admin user:</p>";
    echo "<form method='POST' action='fix_admin_login.php'>";
    echo "<button type='submit' style='padding:10px 20px; background:#28a745; color:white; border:none; border-radius:5px; cursor:pointer;'>Fix Admin Login Now</button>";
    echo "</form>";
}

$conn->close();
?>

<style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    h2 { color: #667eea; }
    h3 { color: #333; border-bottom: 2px solid #667eea; padding-bottom: 5px; }
    table { border-collapse: collapse; margin: 10px 0; }
    th { background: #667eea; color: white; }
    tr:nth-child(even) { background: #f2f2f2; }
</style>
