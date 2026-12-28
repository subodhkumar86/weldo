<?php
declare(strict_types=1);

namespace App\Services;

final class NotificationService
{
    private array $mailConfig;

    public function __construct(array $mailConfig = [])
    {
        $this->mailConfig = $mailConfig;
    }

    public function notifyNewLead(array $lead): void
    {
        if (empty($this->mailConfig['enabled'])) {
            return;
        }

        $adminEmail = (string)($this->mailConfig['admin_notify_email'] ?? '');
        $fromEmail = (string)($this->mailConfig['from_email'] ?? 'no-reply@weldo.in');
        $fromName = (string)($this->mailConfig['from_name'] ?? 'WELDO Software');

        if (!filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        $subject = '[WELDO Lead ' . ($lead['lead_code'] ?? '') . '] New ' . ucfirst((string)($lead['form_type'] ?? 'general')) . ' Enquiry';
        $body = "New enquiry received on WELDO.IN\n\n"
            . 'Lead Code: ' . ($lead['lead_code'] ?? '') . "\n"
            . 'Name: ' . ($lead['full_name'] ?? '') . "\n"
            . 'Business: ' . ($lead['business_name'] ?? '-') . "\n"
            . 'Phone: ' . ($lead['phone'] ?? '') . "\n"
            . 'Email: ' . ($lead['email'] ?? '') . "\n"
            . 'Requirements: ' . ($lead['requirements'] ?? '-') . "\n";

        $headers = "From: {$fromName} <{$fromEmail}>\r\nContent-Type: text/plain; charset=UTF-8\r\n";
        @mail($adminEmail, $subject, $body, $headers);

        if (!empty($lead['email']) && filter_var($lead['email'], FILTER_VALIDATE_EMAIL)) {
            $userSubj = 'Thank you for contacting WELDO (' . ($lead['lead_code'] ?? '') . ')';
            $userBody = "Hello " . ($lead['full_name'] ?? '') . ",\n\n"
                . "Thank you for reaching out to WELDO. Your request has been logged under Reference ID " . ($lead['lead_code'] ?? '') . ".\n"
                . "Our team will connect with you shortly.\n\n"
                . "Regards,\nWELDO Software Team\nhttps://weldo.in\n";
            @mail((string)$lead['email'], $userSubj, $userBody, $headers);
        }
    }
}
