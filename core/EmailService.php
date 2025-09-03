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
        
        // Configure PHP mail settings to use our SMTP configuration
        $this->configurePHPMail();
    }
    
    /**
     * Configure PHP mail settings to use our SMTP configuration
     */
    private function configurePHPMail(): void
    {
        // Set SMTP server and port
        ini_set('SMTP', $this->config['host']);
        ini_set('smtp_port', $this->config['port']);
        
        // Set sendmail path if available
        if (function_exists('ini_set')) {
            // For Windows/XAMPP, try to use sendmail
            $sendmailPath = 'C:\xampp\sendmail\sendmail.exe';
            if (file_exists($sendmailPath)) {
                ini_set('sendmail_path', $sendmailPath);
            }
        }
    }
    
    /**
     * Send an email using PHP's built-in mail function or custom SMTP
     */
    public function sendMail(string $to, string $subject, string $message, array $headers = []): bool
    {
        // Try custom SMTP first, fallback to PHP mail function
        if ($this->sendViaCustomSMTP($to, $subject, $message, $headers)) {
            return true;
        }
        
        // Fallback to PHP mail function
        return $this->sendViaPHPMail($to, $subject, $message, $headers);
    }
    
    /**
     * Send email using custom SMTP implementation
     */
    private function sendViaCustomSMTP(string $to, string $subject, string $message, array $headers): bool
    {
        try {
            // Create socket connection to SMTP server
            $socket = fsockopen($this->config['host'], $this->config['port'], $errno, $errstr, 30);
            
            if (!$socket) {
                error_log("SMTP Connection failed: $errstr ($errno)");
                return false;
            }
            
            // Read server greeting
            $response = fgets($socket, 515);
            error_log("SMTP Server greeting: " . trim($response));
            if (substr($response, 0, 3) != '220') {
                error_log("SMTP Server error: $response");
                fclose($socket);
                return false;
            }
            
            // Send EHLO
            fputs($socket, "EHLO " . ($_SERVER['SERVER_NAME'] ?? 'localhost') . "\r\n");
            
            // Read complete EHLO response (may be multiple lines)
            $ehloResponse = '';
            do {
                $response = fgets($socket, 515);
                $ehloResponse .= $response;
                error_log("SMTP EHLO response line: " . trim($response));
            } while (substr($response, 3, 1) === '-'); // Continue reading if line starts with "250-"
            
            error_log("Complete EHLO response: " . trim($ehloResponse));
            
            // Start TLS if required
            if ($this->config['encryption'] === 'tls') {
                error_log("Starting TLS encryption...");
                fputs($socket, "STARTTLS\r\n");
                $response = fgets($socket, 515);
                error_log("STARTTLS response: " . trim($response));
                
                if (substr($response, 0, 3) == '220') {
                    // Enable TLS encryption
                    error_log("Enabling TLS encryption...");
                    if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                        error_log("Failed to enable TLS encryption");
                        fclose($socket);
                        return false;
                    }
                    error_log("TLS encryption enabled successfully");
                    
                    // Send EHLO again after TLS
                    fputs($socket, "EHLO " . ($_SERVER['SERVER_NAME'] ?? 'localhost') . "\r\n");
                    
                    // Read complete EHLO response after TLS (may be multiple lines)
                    $ehloResponseAfterTls = '';
                    do {
                        $response = fgets($socket, 515);
                        $ehloResponseAfterTls .= $response;
                        error_log("SMTP EHLO after TLS line: " . trim($response));
                    } while (substr($response, 3, 1) === '-'); // Continue reading if line starts with "250-"
                    
                    error_log("Complete EHLO response after TLS: " . trim($ehloResponseAfterTls));
                } else {
                    error_log("STARTTLS failed: $response");
                    fclose($socket);
                    return false;
                }
            }
            
            // Authentication if username/password provided
            if (!empty($this->config['username']) && !empty($this->config['password'])) {
                error_log("Starting SMTP authentication...");
                fputs($socket, "AUTH LOGIN\r\n");
                $response = $this->readSMTPResponse($socket);
                error_log("AUTH LOGIN response: " . trim($response));
                
                if (substr($response, 0, 3) == '334') {
                    fputs($socket, base64_encode($this->config['username']) . "\r\n");
                    $response = $this->readSMTPResponse($socket);
                    error_log("Username response: " . trim($response));
                    
                    if (substr($response, 0, 3) == '334') {
                        fputs($socket, base64_encode($this->config['password']) . "\r\n");
                        $response = $this->readSMTPResponse($socket);
                        error_log("Password response: " . trim($response));
                        
                        if (substr($response, 0, 3) != '235') {
                            error_log("SMTP Authentication failed: $response");
                            fclose($socket);
                            return false;
                        }
                        error_log("SMTP Authentication successful");
                    }
                }
            }
            
            // Send MAIL FROM
            fputs($socket, "MAIL FROM: <" . $this->config['from_address'] . ">\r\n");
            $response = fgets($socket, 515);
            if (substr($response, 0, 3) != '250') {
                error_log("SMTP MAIL FROM failed: $response");
                fclose($socket);
                return false;
            }
            
            // Send RCPT TO
            fputs($socket, "RCPT TO: <$to>\r\n");
            $response = fgets($socket, 515);
            if (substr($response, 0, 3) != '250') {
                error_log("SMTP RCPT TO failed: $response");
                fclose($socket);
                return false;
            }
            
            // Send DATA
            fputs($socket, "DATA\r\n");
            $response = fgets($socket, 515);
            if (substr($response, 0, 3) != '354') {
                error_log("SMTP DATA failed: $response");
                fclose($socket);
                return false;
            }
            
            // Prepare email content
            $defaultHeaders = [
                'From: ' . $this->config['from_name'] . ' <' . $this->config['from_address'] . '>',
                'Reply-To: ' . $this->config['from_address'],
                'To: ' . $to,
                'Subject: ' . $subject,
                'MIME-Version: 1.0',
                'Content-Type: text/html; charset=UTF-8',
                'X-Mailer: PHP/' . phpversion()
            ];
            
            $allHeaders = array_merge($defaultHeaders, $headers);
            $emailContent = implode("\r\n", $allHeaders) . "\r\n\r\n" . $message . "\r\n.\r\n";
            
            // Send email content
            fputs($socket, $emailContent);
            $response = fgets($socket, 515);
            if (substr($response, 0, 3) != '250') {
                error_log("SMTP Send failed: $response");
                fclose($socket);
                return false;
            }
            
            // Send QUIT
            fputs($socket, "QUIT\r\n");
            fclose($socket);
            
            return true;
            
        } catch (\Exception $e) {
            error_log("SMTP Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Read complete SMTP response (handles multi-line responses)
     */
    private function readSMTPResponse($socket): string
    {
        $response = '';
        do {
            $line = fgets($socket, 515);
            $response .= $line;
        } while (substr($line, 3, 1) === '-'); // Continue reading if line starts with "XXX-"
        
        return $response;
    }
    
    /**
     * Send email using PHP mail function (fallback)
     */
    private function sendViaPHPMail(string $to, string $subject, string $message, array $headers): bool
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
            // Check configuration
            $result['details']['mailer'] = $this->config['mailer'];
            $result['details']['host'] = $this->config['host'];
            $result['details']['port'] = $this->config['port'];
            $result['details']['username'] = $this->config['username'];
            $result['details']['encryption'] = $this->config['encryption'];
            $result['details']['from_address'] = $this->config['from_address'];
            
            // Test SMTP connection first
            $smtpTest = $this->testSMTPConnection();
            if ($smtpTest['success']) {
                $result['success'] = true;
                $result['message'] = 'SMTP connection successful. Email configuration appears to be working.';
                $result['details']['smtp_test'] = $smtpTest;
            } else {
                $result['message'] = 'SMTP connection failed: ' . $smtpTest['message'];
                $result['details']['smtp_test'] = $smtpTest;
                
                // Fallback to PHP mail function test
                if (function_exists('mail')) {
                    $result['details']['fallback'] = 'PHP mail function available as fallback';
                } else {
                    $result['details']['fallback'] = 'PHP mail function not available';
                }
            }
            
        } catch (\Exception $e) {
            $result['message'] = 'Error testing email configuration: ' . $e->getMessage();
            $result['details']['error'] = [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ];
        }
        
        return $result;
    }
    
    /**
     * Test SMTP connection specifically
     */
    private function testSMTPConnection(): array
    {
        $result = [
            'success' => false,
            'message' => '',
            'details' => []
        ];
        
        try {
            // Test basic connection
            $socket = @fsockopen($this->config['host'], $this->config['port'], $errno, $errstr, 10);
            
            if (!$socket) {
                $result['message'] = "Connection failed: $errstr ($errno)";
                $result['details']['connection_error'] = "$errstr ($errno)";
                return $result;
            }
            
            // Read server greeting
            $response = fgets($socket, 515);
            $result['details']['server_greeting'] = trim($response);
            
            if (substr($response, 0, 3) != '220') {
                $result['message'] = 'Server greeting failed: ' . trim($response);
                fclose($socket);
                return $result;
            }
            
            // Send EHLO
            fputs($socket, "EHLO " . ($_SERVER['SERVER_NAME'] ?? 'localhost') . "\r\n");
            $response = fgets($socket, 515);
            $result['details']['ehlo_response'] = trim($response);
            
            // Test STARTTLS if required
            if ($this->config['encryption'] === 'tls') {
                fputs($socket, "STARTTLS\r\n");
                $response = fgets($socket, 515);
                $result['details']['starttls_response'] = trim($response);
                
                if (substr($response, 0, 3) == '220') {
                    $result['details']['tls_supported'] = true;
                } else {
                    $result['details']['tls_supported'] = false;
                }
            }
            
            // Close connection
            fputs($socket, "QUIT\r\n");
            fclose($socket);
            
            $result['success'] = true;
            $result['message'] = 'SMTP connection test successful';
            
        } catch (\Exception $e) {
            $result['message'] = 'SMTP test error: ' . $e->getMessage();
            $result['details']['exception'] = $e->getMessage();
        }
        
        return $result;
    }
}
