# Email Setup Guide for Password Reset Functionality

## Overview
This guide explains how to set up email functionality for password reset in the Pastry Shop MVC application.

## Problem Solved
Previously, the password reset functionality was only logging reset links to the error log instead of actually sending emails to users. This has been fixed by implementing a proper email service.

## What Was Added

### 1. Email Configuration (`config/config.php`)
Added email configuration constants:
```php
// Email configuration
define('MAIL_MAILER', 'smtp'); // smtp, sendmail, or mail
define('MAIL_HOST', 'smtp.gmail.com'); // SMTP server host
define('MAIL_PORT', 587); // SMTP server port
define('MAIL_USERNAME', ''); // SMTP username (your email)
define('MAIL_PASSWORD', ''); // SMTP password or app password
define('MAIL_ENCRYPTION', 'tls'); // tls or ssl
define('MAIL_FROM_ADDRESS', 'noreply@pastryshop.com'); // From email address
define('MAIL_FROM_NAME', 'Pastry Shop'); // From name
```

### 2. Email Service Class (`core/EmailService.php`)
Created a new `EmailService` class that handles:
- SMTP email sending using PHP's built-in `mail()` function
- HTML email templates for password reset
- Email configuration management
- Connection testing

### 3. Updated AuthController
Modified the `sendPasswordResetEmail` method to actually send emails instead of just logging.

### 4. Admin Settings Page
Enhanced the admin settings page (`app/views/admin/settings.php`) with:
- Email configuration form
- Test email functionality
- Real-time email testing

## Setup Instructions

### Step 1: Configure Email Settings
1. Go to Admin Panel → Settings
2. Fill in your email configuration:
   - **SMTP Host**: `smtp.gmail.com` (for Gmail)
   - **SMTP Port**: `587` (for TLS) or `465` (for SSL)
   - **SMTP Username**: Your email address
   - **SMTP Password**: Your email password or app password
   - **Encryption**: `TLS` (recommended) or `SSL`
   - **From Email**: The email address that will appear as sender
   - **From Name**: The name that will appear as sender

### Step 2: Gmail Setup (Recommended)
If using Gmail:
1. Enable 2-Factor Authentication on your Google account
2. Generate an App Password:
   - Go to Google Account settings
   - Security → 2-Step Verification → App passwords
   - Generate a password for "Mail"
   - Use this password in the SMTP Password field

### Step 3: Test Email Configuration
1. In Admin Panel → Settings, click "Test Email Configuration"
2. Check the results to ensure emails can be sent
3. If successful, you'll see a green success message

### Step 4: Test Password Reset
1. Go to Login page → "Forgot Password?"
2. Enter a valid email address
3. Check if the password reset email is received
4. Verify the reset link works correctly

## Alternative Email Providers

### Outlook/Hotmail
- **SMTP Host**: `smtp-mail.outlook.com`
- **Port**: `587`
- **Encryption**: `TLS`

### Yahoo Mail
- **SMTP Host**: `smtp.mail.yahoo.com`
- **Port**: `587`
- **Encryption**: `TLS`

### Custom SMTP Server
- Use your hosting provider's SMTP settings
- Contact your hosting provider for correct configuration

## Troubleshooting

### Common Issues

#### 1. "PHP mail function is not available"
- Contact your hosting provider to enable the `mail()` function
- Consider using a third-party email service like SendGrid or Mailgun

#### 2. "Failed to send test email"
- Check your SMTP credentials
- Verify port and encryption settings
- Ensure your email provider allows SMTP access
- Check if your hosting provider blocks outgoing SMTP connections

#### 3. Emails not received
- Check spam/junk folder
- Verify the "From" email address is correct
- Test with different email addresses

#### 4. Gmail "Less secure app access" error
- Use App Passwords instead of regular passwords
- Enable 2-Factor Authentication

### Debug Mode
If `APP_DEBUG` is enabled in `config/config.php`, error messages will be displayed to help troubleshoot issues.

## Security Considerations

1. **App Passwords**: Use app-specific passwords for email services
2. **Environment Variables**: In production, consider using environment variables for sensitive email credentials
3. **Rate Limiting**: Implement rate limiting for password reset requests
4. **Token Expiration**: Password reset tokens expire after 1 hour for security

## File Structure
```
core/
├── EmailService.php          # Email service class
├── Controller.php            # Base controller
└── Router.php               # Routing system

app/
├── controllers/
│   ├── AuthController.php    # Updated with email functionality
│   └── AdminController.php   # Added email testing endpoint
└── views/
    └── admin/
        └── settings.php      # Enhanced with email configuration

config/
└── config.php               # Added email configuration constants

public/
└── index.php                # Added email test route
```

## Testing Checklist
- [ ] Email configuration saved successfully
- [ ] Test email configuration passes
- [ ] Password reset email is sent when requested
- [ ] Password reset email contains correct reset link
- [ ] Reset link works and allows password change
- [ ] Old reset tokens are properly invalidated

## Support
If you encounter issues:
1. Check the error logs in `public/debug_log.txt`
2. Verify email configuration settings
3. Test with different email providers
4. Ensure your hosting environment supports SMTP

## Future Enhancements
- Add email templates for other notifications
- Implement email queuing for better performance
- Add support for multiple email providers
- Include email delivery tracking
