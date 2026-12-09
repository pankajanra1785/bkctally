<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/Db.php';
require_once dirname(__DIR__) . '/helpers.php';
require_once dirname(__DIR__) . '/Auth.php';

class MailService
{
    public static function send(string $to, string $subject, string $body, string $cc = ''): bool
    {
        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=utf-8',
            'From: ' . (setting('mail_from', 'noreply@auctionportal.local')),
        ];
        if ($cc !== '') {
            $headers[] = 'Cc: ' . $cc;
        }
        $ok = @mail($to, $subject, $body, implode("\r\n", $headers));
        Db::insert('communication_logs', [
            'participant_id' => null,
            'vehicle_id' => null,
            'channel' => 'email',
            'subject' => $subject,
            'body' => $body,
            'status' => $ok ? 'sent' : 'failed',
            'created_by' => Auth::admin()['id'] ?? null,
        ]);
        return $ok;
    }

    public static function processDueAcr(): int
    {
        $rows = Db::fetchAll(
            "SELECT * FROM post_auction_actions WHERE action_type = 'Schedule ACR' AND mail_status = 'pending' AND acr_scheduled_at IS NOT NULL AND acr_scheduled_at <= NOW()"
        );
        $n = 0;
        foreach ($rows as $r) {
            $vehicle = Db::fetch('SELECT * FROM vehicles WHERE id = ?', [$r['vehicle_id']]);
            $body = '<p>ACR / Quote notification</p><p>Vehicle: ' . htmlspecialchars(vehicle_title($vehicle ?: [])) .
                '</p><p>Reg: ' . htmlspecialchars((string) ($vehicle['reg_no'] ?? '')) .
                '</p><p>Final Bid: ' . htmlspecialchars((string) $r['final_bid']) . '</p>';
            self::send((string) $r['email_to'], (string) $r['email_subject'], $body, (string) ($r['email_cc'] ?? ''));
            Db::update('post_auction_actions', ['mail_status' => 'sent'], 'id = :id', ['id' => $r['id']]);
            $n++;
        }
        return $n;
    }
}
