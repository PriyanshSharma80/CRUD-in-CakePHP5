<?php
// Test script to verify password hashing and authentication
require_once 'vendor/autoload.php';

use Authentication\PasswordHasher\DefaultPasswordHasher;

echo "=== Password Hashing Test ===\n";

$hasher = new DefaultPasswordHasher();
$password = 'admin123';
$storedHash = '$2y$10$ntk/oD9I5PWaS.C0u0Nny.6nYqQAD2IrN5YOJhotICyoS7OzPSkpi';

// Test password verification
$result = $hasher->check($password, $storedHash);
echo "Password verification result: " . ($result ? "SUCCESS" : "FAILED") . "\n";

// Generate new hash
$newHash = $hasher->hash($password);
echo "New hash generated: " . $newHash . "\n";

// Verify new hash
$newResult = $hasher->check($password, $newHash);
echo "New hash verification: " . ($newResult ? "SUCCESS" : "FAILED") . "\n";

echo "\n=== Authentication Configuration Check ===\n";
echo "Make sure Application.php has:\n";
echo "- passwordHasher configured with Authentication.Default\n";
echo "- Fields mapped correctly (email => email, password => password)\n";
echo "- No finder that filters out admin users\n";

echo "\n=== Database Check ===\n";
echo "Run: SELECT email, password, status FROM users WHERE role = 'Admin';\n";
echo "Should return: admin@example.com with status = 1\n";
?>