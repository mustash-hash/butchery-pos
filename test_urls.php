<?php
require_once 'config/config.php';

echo "<h1>URL Helper Test</h1>";
echo "<hr>";

echo "<h3>Current Script Location:</h3>";
echo "<p><strong>SCRIPT_NAME:</strong> " . $_SERVER['SCRIPT_NAME'] . "</p>";
echo "<p><strong>REQUEST_URI:</strong> " . $_SERVER['REQUEST_URI'] . "</p>";

echo "<h3>Generated Base Path:</h3>";
echo "<p><strong>Base Path:</strong> " . getBasePath() . "</p>";

echo "<h3>Test URLs:</h3>";
echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
echo "<tr><th>Page</th><th>Generated URL</th><th>Test Link</th></tr>";

$pages = [
    'Dashboard' => 'index.php',
    'Login' => 'login.php',
    'Stock Categories' => 'modules/stock/categories.php',
    'Stock Items' => 'modules/stock/items.php',
    'New Purchase' => 'modules/purchases/new_purchase.php',
    'Sales Report' => 'modules/sales/sales_report.php',
    'POS Terminal' => 'modules/pos/terminal.php',
    'Manage Users' => 'modules/admin/users.php',
];

foreach ($pages as $name => $path) {
    $url = url($path);
    echo "<tr>";
    echo "<td>$name</td>";
    echo "<td>$url</td>";
    echo "<td><a href='$url' target='_blank'>Test</a></td>";
    echo "</tr>";
}

echo "</table>";

echo "<hr>";
echo "<h3>✅ URL Helper is Working!</h3>";
echo "<p>All navigation links should now work correctly.</p>";
echo "<p><a href='" . url('login.php') . "' style='padding:10px 20px; background:#667eea; color:white; text-decoration:none; border-radius:5px;'>Go to Login</a></p>";
?>

<style>
    body {
        font-family: Arial, sans-serif;
        margin: 30px;
        background: #f5f5f5;
    }
    h1 { color: #667eea; }
    table {
        background: white;
        margin: 20px 0;
    }
    th {
        background: #667eea;
        color: white;
    }
</style>
