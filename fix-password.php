<?php
// Admin Password Fix Tool
require_once 'config.php';

$conn = getConnection();
$newPassword = password_hash('admin123', PASSWORD_DEFAULT);

$conn->query("DELETE FROM admin_users");
$stmt = $conn->prepare("INSERT INTO admin_users (email, password) VALUES ('admin@tempsense.com', ?)");
$stmt->bind_param("s", $newPassword);

if ($stmt->execute()) {
    echo "<h2 style='color: green;'>✅ SUCCESS!</h2>";
    echo "<p>Admin password has been reset to: <strong>admin123</strong></p>";
    echo "<p><a href='index.html'>Go to Login</a></p>";
} else {
    echo "<h2 style='color: red;'>❌ ERROR!</h2>";
    echo "<p>" . $conn->error . "</p>";
}

$stmt->close();
$conn->close();
?>