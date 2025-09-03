<?php
/**
 * Email Test Script
 * 
 * This script tests the email functionality for password reset.
 * Run this from the command line or browser to test email configuration.
 */

// Load configuration
require_once 'config/config.php';
require_once 'vendor/autoload.php';

echo "=== Email Functionality Test ===\n\n";

// Test 1: Check if mail function is available
echo "1. Checking PHP mail function...\n";
if (function_exists('mail')) {
    echo "   ✓ PHP mail function is available\n";
} else {
    echo "   ✗ PHP mail function is NOT available\n";
    echo "   This will prevent emails from being sent.\n";
    exit(1);
}

// Test 2: Check email configuration
echo "\n2. Checking email configuration...\n";
$configs = [
    'MAIL_HOST' => MAIL_HOST ?? 'NOT SET',
    'MAIL_PORT' => MAIL_PORT ?? 'NOT SET',
    'MAIL_USERNAME' => MAIL_USERNAME ?? 'NOT SET',
    'MAIL_PASSWORD' => MAIL_PASSWORD ? 'SET' : 'NOT SET',
    'MAIL_ENCRYPTION' => MAIL_ENCRYPTION ?? 'NOT SET',
    'MAIL_FROM_ADDRESS' => MAIL_FROM_ADDRESS ?? 'NOT SET',
    'MAIL_FROM_NAME' => MAIL_FROM_NAME ?? 'NOT SET'
];

foreach ($configs as $key => $value) {
    if ($value === 'NOT SET') {
        echo "   ✗ {$key}: {$value}\n";
    } else {
        echo "   ✓ {$key}: {$value}\n";
    }
}

// Test 3: Test EmailService class
echo "\n3. Testing EmailService class...\n";
try {
    $emailService = new \Core\EmailService();
    echo "   ✓ EmailService class loaded successfully\n";
    
    // Test connection
    $result = $emailService->testConnection();
    if ($result['success']) {
        echo "   ✓ Email configuration test passed\n";
        echo "   Message: {$result['message']}\n";
    } else {
        echo "   ✗ Email configuration test failed\n";
        echo "   Message: {$result['message']}\n";
    }
    
    // Show configuration details
    if (!empty($result['details'])) {
        echo "   Configuration details:\n";
        foreach ($result['details'] as $key => $value) {
            echo "     {$key}: {$value}\n";
        }
    }
    
} catch (Exception $e) {
    echo "   ✗ Error loading EmailService: " . $e->getMessage() . "\n";
}

// Test 4: Test password reset email template
echo "\n4. Testing password reset email template...\n";
try {
    $testToken = 'test_token_123456';
    $testEmail = 'test@example.com';
    $testUserName = 'Test User';
    
    $emailService = new \Core\EmailService();
    $emailSent = $emailService->sendPasswordResetEmail($testEmail, $testToken, $testUserName);
    
    if ($emailSent) {
        echo "   ✓ Test email sent successfully\n";
        echo "   Note: This was sent to {$testEmail} (check your mail server logs)\n";
    } else {
        echo "   ✗ Failed to send test email\n";
    }
    
} catch (Exception $e) {
    echo "   ✗ Error testing email template: " . $e->getMessage() . "\n";
}

// Test 5: Check database connection for password resets
echo "\n5. Checking database connection...\n";
try {
    $db = \Core\Database::getInstance();
    echo "   ✓ Database connection successful\n";
    
    // Check if password_resets table exists
    $result = $db->fetch("SHOW TABLES LIKE 'password_resets'");
    if ($result) {
        echo "   ✓ password_resets table exists\n";
    } else {
        echo "   ✗ password_resets table does NOT exist\n";
        echo "   Run the database schema to create it.\n";
    }
    
} catch (Exception $e) {
    echo "   ✗ Database connection failed: " . $e->getMessage() . "\n";
}

echo "\n=== Test Complete ===\n\n";

// Recommendations
echo "RECOMMENDATIONS:\n";
echo "1. If using Gmail, enable 2-Factor Authentication and use App Passwords\n";
echo "2. Ensure your hosting provider allows outgoing SMTP connections\n";
echo "3. Check spam/junk folders when testing\n";
echo "4. Use the admin panel to test email configuration\n";
echo "5. Verify all email settings are configured before testing password reset\n\n";

echo "Next steps:\n";
echo "1. Configure email settings in Admin Panel → Settings\n";
echo "2. Test email configuration using the 'Test Email Configuration' button\n";
echo "3. Try the password reset functionality from the login page\n";
echo "4. Check if password reset emails are received\n";
