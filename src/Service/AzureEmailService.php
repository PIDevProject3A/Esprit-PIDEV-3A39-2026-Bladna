<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class AzureEmailService
{
    private string $endpoint;
    private string $accessKey;

    public function __construct(
        private HttpClientInterface $httpClient,
        string $azureEndpoint,
        string $azureAccessKey
    ) {
        $this->endpoint = rtrim($azureEndpoint, '/');
        $this->accessKey = $azureAccessKey;
    }

    public function sendEmail(string $to, string $subject, string $htmlContent, string $senderAddress): bool
    {
        $apiVersion = '2023-03-31';
        $url = $this->endpoint . '/emails:send?api-version=' . $apiVersion;
        
        $payload = [
            'senderAddress' => $senderAddress,
            'recipients' => [
                'to' => [
                    ['address' => $to]
                ]
            ],
            'content' => [
                'subject' => $subject,
                'html' => $htmlContent
            ]
        ];

        $bodyContent = json_encode($payload);
        $contentHash = base64_encode(hash('sha256', $bodyContent, true));
        
        $date = gmdate('D, d M Y H:i:s') . ' GMT';
        $host = parse_url($this->endpoint, PHP_URL_HOST);
        $pathAndQuery = '/emails:send?api-version=' . $apiVersion;
        
        $stringToSign = "POST\n{$pathAndQuery}\n{$date};{$host};{$contentHash}";
        $signature = base64_encode(hash_hmac('sha256', $stringToSign, base64_decode($this->accessKey), true));

        try {
            $response = $this->httpClient->request('POST', $url, [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'x-ms-date' => $date,
                    'x-ms-content-sha256' => $contentHash,
                    'Authorization' => "HMAC-SHA256 SignedHeaders=x-ms-date;host;x-ms-content-sha256&Signature={$signature}",
                    'Host' => $host,
                ],
                'body' => $bodyContent,
            ]);

            $statusCode = $response->getStatusCode();
            
            // Log response for debugging
            if ($statusCode >= 400) {
                $errorContent = $response->getContent(false);
                error_log("Azure Email API Error ({$statusCode}): {$errorContent}");
            }
            
            return $statusCode >= 200 && $statusCode < 300;
        } catch (\Exception $e) {
            error_log("Azure Email API Exception: " . $e->getMessage());
            return false;
        }
    }

    public function sendEmailWithDebug(string $to, string $subject, string $htmlContent, string $senderAddress): array
    {
        $apiVersion = '2023-03-31';
        $url = $this->endpoint . '/emails:send?api-version=' . $apiVersion;
        
        $payload = [
            'senderAddress' => $senderAddress,
            'recipients' => [
                'to' => [
                    ['address' => $to]
                ]
            ],
            'content' => [
                'subject' => $subject,
                'html' => $htmlContent
            ]
        ];

        $bodyContent = json_encode($payload);
        $contentHash = base64_encode(hash('sha256', $bodyContent, true));
        
        $date = gmdate('D, d M Y H:i:s') . ' GMT';
        $host = parse_url($this->endpoint, PHP_URL_HOST);
        $pathAndQuery = '/emails:send?api-version=' . $apiVersion;
        
        $stringToSign = "POST\n{$pathAndQuery}\n{$date};{$host};{$contentHash}";
        $signature = base64_encode(hash_hmac('sha256', $stringToSign, base64_decode($this->accessKey), true));

        try {
            $response = $this->httpClient->request('POST', $url, [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'x-ms-date' => $date,
                    'x-ms-content-sha256' => $contentHash,
                    'Authorization' => "HMAC-SHA256 SignedHeaders=x-ms-date;host;x-ms-content-sha256&Signature={$signature}",
                    'Host' => $host,
                ],
                'body' => $bodyContent,
            ]);

            $statusCode = $response->getStatusCode();
            $content = $response->getContent(false);
            
            return [
                'success' => $statusCode >= 200 && $statusCode < 300,
                'status_code' => $statusCode,
                'response' => $content,
                'url' => $url,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'status_code' => 0,
                'response' => $e->getMessage(),
                'url' => $url,
            ];
        }
    }

    public function sendPasswordResetEmail(string $to, string $resetUrl, string $senderAddress): bool
    {
        $subject = 'Reset Your Password - Bladna';
        $htmlContent = $this->getPasswordResetEmailTemplate($resetUrl);

        return $this->sendEmail($to, $subject, $htmlContent, $senderAddress);
    }

    /**
     * Envoie un email de rappel pour un événement (J-1).
     */
    public function sendEventReminderEmail(
        string $to,
        string $recipientName,
        string $eventName,
        string $eventDateFormatted,
        string $eventLocation,
        ?string $eventDescription,
        string $senderAddress
    ): bool {
        $subject = 'Reminder: ' . $eventName . ' — tomorrow — Bladna';
        $htmlContent = $this->getEventReminderEmailTemplate(
            $recipientName,
            $eventName,
            $eventDateFormatted,
            $eventLocation,
            $eventDescription ?? ''
        );

        return $this->sendEmail($to, $subject, $htmlContent, $senderAddress);
    }

    private function getEventReminderEmailTemplate(
        string $recipientName,
        string $eventName,
        string $eventDateFormatted,
        string $eventLocation,
        string $eventDescription
    ): string {
        $name = htmlspecialchars($recipientName, \ENT_QUOTES, 'UTF-8');
        $evName = htmlspecialchars($eventName, \ENT_QUOTES, 'UTF-8');
        $evDate = htmlspecialchars($eventDateFormatted, \ENT_QUOTES, 'UTF-8');
        $evLocation = htmlspecialchars($eventLocation, \ENT_QUOTES, 'UTF-8');
        $descBlock = $eventDescription !== ''
            ? '<p style="color: #666666; font-size: 16px; line-height: 1.5; margin: 0 0 20px 0;">' . htmlspecialchars($eventDescription, \ENT_QUOTES, 'UTF-8') . '</p>'
            : '';

        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f4;">
    <table role="presentation" style="width: 100%; border-collapse: collapse;">
        <tr>
            <td align="center" style="padding: 40px 0;">
                <table role="presentation" style="width: 600px; border-collapse: collapse; background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    <tr>
                        <td style="padding: 40px 40px 20px 40px; text-align: center;">
                            <h1 style="color: #2e7d32; margin: 0; font-size: 28px;">🌿 Bladna</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 20px 40px;">
                            <h2 style="color: #333333; margin: 0 0 20px 0;">Event reminder</h2>
                            <p style="color: #666666; font-size: 16px; line-height: 1.5; margin: 0 0 20px 0;">
                                Hello <strong>{$name}</strong>,
                            </p>
                            <p style="color: #666666; font-size: 16px; line-height: 1.5; margin: 0 0 20px 0;">
                                This is a reminder that you are registered for the following event <strong>tomorrow</strong>:
                            </p>
                            <table role="presentation" style="width: 100%; border: 1px solid #eeeeee; border-radius: 8px; margin: 20px 0;">
                                <tr><td style="padding: 16px; background: #f8f9fa;"><strong>Event</strong></td><td style="padding: 16px;">{$evName}</td></tr>
                                <tr><td style="padding: 16px; background: #f8f9fa;"><strong>Date & time</strong></td><td style="padding: 16px;">{$evDate}</td></tr>
                                <tr><td style="padding: 16px; background: #f8f9fa;"><strong>Location</strong></td><td style="padding: 16px;">{$evLocation}</td></tr>
                            </table>
                            {$descBlock}
                            <p style="color: #666666; font-size: 16px; line-height: 1.5; margin: 0;">
                                See you there!
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 20px 40px 40px 40px; text-align: center; border-top: 1px solid #eeeeee;">
                            <p style="color: #999999; font-size: 12px; margin: 0;">© 2026 Bladna. All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML;
    }

    private function getPasswordResetEmailTemplate(string $resetUrl): string
    {
        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f4;">
    <table role="presentation" style="width: 100%; border-collapse: collapse;">
        <tr>
            <td align="center" style="padding: 40px 0;">
                <table role="presentation" style="width: 600px; border-collapse: collapse; background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    <tr>
                        <td style="padding: 40px 40px 20px 40px; text-align: center;">
                            <h1 style="color: #2e7d32; margin: 0; font-size: 28px;">🌿 Bladna</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 20px 40px;">
                            <h2 style="color: #333333; margin: 0 0 20px 0;">Reset Your Password</h2>
                            <p style="color: #666666; font-size: 16px; line-height: 1.5; margin: 0 0 20px 0;">
                                We received a request to reset your password. Click the button below to create a new password.
                            </p>
                            <p style="color: #666666; font-size: 16px; line-height: 1.5; margin: 0 0 30px 0;">
                                This link will expire in <strong>1 hour</strong>.
                            </p>
                            <table role="presentation" style="margin: 0 auto;">
                                <tr>
                                    <td style="border-radius: 4px; background-color: #2e7d32;">
                                        <a href="{$resetUrl}" style="display: inline-block; padding: 16px 36px; font-size: 16px; color: #ffffff; text-decoration: none; border-radius: 4px; font-weight: bold;">
                                            Reset Password
                                        </a>
                                    </td>
                                </tr>
                            </table>
                            <p style="color: #999999; font-size: 14px; line-height: 1.5; margin: 30px 0 0 0;">
                                If you didn't request a password reset, you can safely ignore this email.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 20px 40px 40px 40px; text-align: center; border-top: 1px solid #eeeeee;">
                            <p style="color: #999999; font-size: 12px; margin: 0;">
                                © 2026 Bladna. All rights reserved.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML;
    }
}
