<?php
// Simple Login Test - Verify credentials work
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🔐 Login Test & Verification</h1>";
echo "<hr>";

require_once 'config/database.php';

// Test database connection
echo "<h3>1. Database Connection Test</h3>";
try {
    $conn = getConnection();
    echo "✅ <span style='color:green;'>Connected to database successfully</span><br><br>";
} catch (Exception $e) {
    echo "❌ <span style='color:red;'>Database connection failed: " . $e->getMessage() . "</span><br>";
    exit;
}

// Check admin user
echo "<h3>2. Admin User Status</h3>";
$result = $conn->query("SELECT id, username, full_name, role, status, password FROM users WHERE username='admin'");

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo "✅ <span style='color:green;'>Admin user found</span><br>";
    echo "<table border='1' cellpadding='8' style='margin:10px 0;'>";
    echo "<tr><th>ID</th><td>" . $user['id'] . "</td></tr>";
    echo "<tr><th>Username</th><td>" . $user['username'] . "</td></tr>";
    echo "<tr><th>Full Name</th><td>" . $user['full_name'] . "</td></tr>";
    echo "<tr><th>Role</th><td>" . $user['role'] . "</td></tr>";
    echo "<tr><th>Status</th><td>" . $user['status'] . "</td></tr>";
    echo "</table><br>";
    
    // Test password
    echo "<h3>3. Password Verification Test</h3>";
    $testPassword = 'admin123';
    
    if (password_verify($testPassword, $user['password'])) {
        echo "✅ <span style='color:green; font-weight:bold;'>PASSWORD CORRECT! 'admin123' verified successfully</span><br><br>";
    } else {
        echo "❌ <span style='color:red; font-weight:bold;'>PASSWORD INCORRECT! Hash doesn't match 'admin123'</span><br>";
        echo "<p>Stored hash: " . substr($user['password'], 0, 50) . "...</p>";
        echo "<p><strong>Fix needed!</strong></p><br>";
    }
} else {
    echo "❌ <span style='color:red;'>Admin user not found!</span><br><br>";
}

// Test session
echo "<h3>4. Session Test</h3>";
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (session_status() == PHP_SESSION_ACTIVE) {
    echo "✅ <span style='color:green;'>PHP sessions working</span><br>";
    echo "Session ID: " . session_id() . "<br><br>";
} else {
    echo "❌ <span style='color:red;'>Session problem detected</span><br><br>";
}

// Simulate login
echo "<h3>5. Login Simulation Test</h3>";
if (isset($user) && password_verify('admin123', $user['password'])) {
    echo "✅ <span style='color:green; font-weight:bold;'>LOGIN WOULD SUCCEED</span><br>";
    echo "<p>When you enter 'admin' and 'admin123', the login should work.</p>";
    
    // Test actual login
    echo "<h3>6. Live Login Test</h3>";
    echo "<p>Try logging in below:</p>";
    echo "<form method='POST' action='login.php' style='background:#f0f0f0; padding:20px; border-radius:8px; max-width:400px;'>";
    echo "<div style='margin-bottom:15px;'>";
    echo "<label style='display:block; margin-bottom:5px;'><strong>Username:</strong></label>";
    echo "<input type='text' name='username' value='admin' style='width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;' required>";
    echo "</div>";
    echo "<div style='margin-bottom:15px;'>";
    echo "<label style='display:block; margin-bottom:5px;'><strong>Password:</strong></label>";
    echo "<input type='password' name='password' value='admin123' style='width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;' required>";
    echo "</div>";
    echo "<button type='submit' name='login' style='background:#667eea; color:white; padding:10px 20px; border:none; border-radius:4px; cursor:pointer; font-size:16px;'>Login Now</button>";
    echo "</form>";
    
} else {
    echo "❌ <span style='color:red; font-weight:bold;'>LOGIN WOULD FAIL</span><br>";
    echo "<p>There's still an issue with the password.</p>";
}

// Summary
echo "<hr>";
echo "<h3>📋 Summary</h3>";
if (isset($user) && password_verify('admin123', $user['password'])) {
    echo "<div style='background:#d4edda; border:2px solid #28a745; padding:20px; border-radius:8px;'>";
    echo "<h2 style='color:#155724; margin:0 0 10px 0;'>✅ ALL TESTS PASSED!</h2>";
    echo "<p style='color:#155724; margin:0;'><strong>Your login credentials are working correctly.</strong></p>";
    echo "<p style='color:#155724;'>Username: <code>admin</code><br>Password: <code>admin123</code></p>";
    echo "<p style='margin-top:15px;'><a href='login.php' style='display:inline-block; background:#667eea; color:white; padding:12px 24px; text-decoration:none; border-radius:5px; font-weight:bold;'>🔑 Go to Login Page</a></p>";
    echo "</div>";
} else {
    echo "<div style='background:#f8d7da; border:2px solid #dc3545; padding:20px; border-radius:8px;'>";
    echo "<h2 style='color:#721c24; margin:0 0 10px 0;'>❌ ISSUES DETECTED</h2>";
    echo "<p style='color:#721c24;'>Please run the fix script.</p>";
    echo "<p><a href='fix_admin_login.php' style='display:inline-block; background:#dc3545; color:white; padding:12px 24px; text-decoration:none; border-radius:5px; font-weight:bold;'>Run Fix Script</a></p>";
    echo "</div>";
}

$conn->close();
?>

<style>
    body { 
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        margin: 30px; 
        background: #f5f5f5;
    }
    h1 { color: #667eea; }
    h3 { color: #333; border-bottom: 2px solid #667eea; padding-bottom: 8px; margin-top: 25px; }
    table { 
        border-collapse: collapse; 
        background: white; 
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    th { 
        background: #667eea; 
        color: white; 
        text-align: left;
        padding: 10px;
    }
    td { 
        padding: 10px; 
    }
    code {
        background: #f0f0f0;
        padding: 2px 6px;
        border-radius: 3px;
        font-family: monospace;
    }
</style>
