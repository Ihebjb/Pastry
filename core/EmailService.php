<?php

namespace Core;

class EmailService
{
    private $config;
    
    public function __construct()
    {
        $this->config = [
            'mailer' => MAIL_MAILER ?? 'smtp',
            'host' => MAIL_HOST ?? 'smtp.gmail.com',
            'port' => MAIL_PORT ?? 587,
            'username' => MAIL_USERNAME ?? '',
            'password' => MAIL_PASSWORD ?? '',
            'encryption' => MAIL_ENCRYPTION ?? 'tls',
            'from_address' => MAIL_FROM_ADDRESS ?? 'noreply@pastryshop.com',
            'from_name' => MAIL_FROM_NAME ?? 'Pastry Shop'
        ];
    }
    
    /**
     * Send an email using PHP's built-in mail function
     */
    public function sendMail(string $to, string $subject, string $message, array $headers = []): bool
    {
        // Set default headers
        $defaultHeaders = [
            'From: ' . $this->config['from_name'] . ' <' . $this->config['from_address'] . '>',
            'Reply-To: ' . $this->config['from_address'],
            'MIME-Version: 1.0',
            'Content-Type: text/html; charset=UTF-8',
            'X-Mailer: PHP/' . phpversion()
        ];
        
        // Merge custom headers with defaults
        $allHeaders = array_merge($defaultHeaders, $headers);
        
        // Convert headers array to string
        $headerString = implode("\r\n", $allHeaders);
        
        // Send email
        return mail($to, $subject, $message, $headerString);
    }
    
    /**
     * Send password reset email
     */
    public function sendPasswordResetEmail(string $email, string $token, string $userName = ''): bool
    {
        $resetLink = APP_URL . '/auth/reset-password?token=' . $token;
        
        $subject = 'Password Reset Request - ' . APP_NAME;
        
        $message = $this->getPasswordResetEmailTemplate($userName, $resetLink);
        
        return $this->sendMail($email, $subject, $message);
    }
    
    /**
     * Get password reset email HTML template
     */
    private function getPasswordResetEmailTemplate(string $userName, string $resetLink): string
    {
        $userDisplayName = !empty($userName) ? $userName : 'there';
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Password Reset</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #f8f9fa; padding: 20px; text-align: center; border-radius: 5px; }
                .content { padding: 20px; background-color: #ffffff; border-radius: 5px; margin-top: 20px; }
                .button { display: inline-block; padding: 12px 24px; background-color: #007bff; color: #ffffff; text-decoration: none; border-radius: 5px; margin: 20px 0; }
                .footer { text-align: center; margin-top: 20px; padding: 20px; color: #666; font-size: 14px; }
                .warning { background-color: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 5px; margin: 20px 0; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>" . APP_NAME . "</h1>
                </div>
                
                <div class='content'>
                    <h2>Password Reset Request</h2>
                    <p>Hello {$userDisplayName},</p>
                    
                    <p>We received a request to reset your password for your account. If you made this request, please click the button below to reset your password:</p>
                    
                    <div style='text-align: center;'>
                        <a href='{$resetLink}' class='button'>Reset Password</a>
                    </div>
                    
                    <p>If the button doesn't work, you can copy and paste this link into your browser:</p>
                    <p><a href='{$resetLink}'>{$resetLink}</a></p>
                    
                    <div class='warning'>
                        <strong>Important:</strong> This link will expire in 1 hour for security reasons.
                    </div>
                    
                    <p>If you didn't request a password reset, please ignore this email. Your password will remain unchanged.</p>
                    
                    <p>Best regards,<br>The " . APP_NAME . " Team</p>
                </div>
                
                <div class='footer'>
                    <p>This is an automated message, please do not reply to this email.</p>
                    <p>&copy; " . date('Y') . " " . APP_NAME . ". All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>";
    }
    
    /**
     * Test email configuration
     */
    public function testConnection(): array
    {
        $result = [
            'success' => false,
            'message' => '',
            'details' => []
        ];
        
        try {
            // Check if mail function is available
            if (!function_exists('mail')) {
                $result['message'] = 'PHP mail function is not available';
                return $result;
            }
            
            // Check configuration
            $result['details']['mailer'] = $this->config['mailer'];
            $result['details']['host'] = $this->config['host'];
            $result['details']['port'] = $this->config['port'];
            $result['details']['from_address'] = $this->config['from_address'];
            
            // Try to send a test email to a non-existent address to test configuration
            $testResult = $this->sendMail(
                'test@example.com',
                'Test Email - ' . APP_NAME,
                'This is a test email to verify email configuration.',
                ['X-Test: true']
            );
            
            if ($testResult) {
                $result['success'] = true;
                $result['message'] = 'Email configuration appears to be working';
            } else {
                $result['message'] = 'Failed to send test email';
            }
            
        } catch (\Exception $e) {
            $result['message'] = 'Error testing email configuration: ' . $e->getMessage();
        }
        
        return $result;
    }
}
