<?php

namespace Modules\Contacts\Models;

use CodeIgniter\Model;

class Contacts_mdl extends Model
{
    /** SMTP account used to send the enquiry notification mails. */
    private const MAIL_HOST = 'ns11.groveus.org';
    private const MAIL_PORT = 465;
    private const MAIL_CRYPTO = 'ssl';
    private const MAIL_USER = 'Info@kukumukibc.in';
    private const MAIL_PASS = 'LZF8q:X;87CkIUAv';
    private const MAIL_FROM_NAME = 'Kukumuki Business Consulting';
    /** Every enquiry is mailed to this address. */
    private const MAIL_TO = 'kukumukibusinessconsulting@gmail.com';

    /** Forms allowed to tag an enquiry (hidden "source" field); anything else falls back to the default. */
    public const SOURCES = ['Quick Callback Form', 'Get a Quote Popup', 'Service Page', 'Contact Page'];

    /**
     * Every website form (callback box, quote popup, service page, contact page)
     * is saved into the one `bookings` table, tagged with the form it came from.
     */
    public function saveEnquiry(string $defaultSource): bool
    {
        $request = service('request');

        $source = trim((string) $request->getPost('source'));
        if (!in_array($source, self::SOURCES, true)) {
            $source = $defaultSource;
        }

        $name    = trim((string) $request->getPost('name'));
        $email   = trim((string) $request->getPost('email'));
        $phone   = trim((string) $request->getPost('phone'));
        $service = trim((string) $request->getPost('service'));
        $msg     = trim((string) $request->getPost('message'));
        $page    = (string) $request->getServer('HTTP_REFERER');

        $this->ensureColumns();

        $this->db->table('bookings')->insert([
            'name'     => $name,
            'email'    => $email,
            'phone'    => $phone,
            'service'  => $service,
            'msg'      => $msg,
            'source'   => $source,
            'page_url' => mb_substr($page, 0, 300),
        ]);

        // Admin notification email
        $adminMessage = $this->buildEmailHtml($source, [
            'Name'    => $name,
            'Phone'   => $phone,
            'Email'   => $email,
            'Service' => $service,
            'Message' => $msg,
            'Page'    => $page,
        ], $phone);
        $this->notifyAdmin($source, $adminMessage, $email, $name);
        return true;
    }

    /** Branded HTML for the enquiry notification (table layout + inline styles so mail apps render it properly). */
    private function buildEmailHtml(string $source, array $fields, string $phone): string
    {
        $company = (string) (config('Site')->getComp()['company3'] ?? 'Kukumuki Business Consulting');
        $icons   = ['Name' => '&#128100;', 'Phone' => '&#128222;', 'Email' => '&#9993;', 'Service' => '&#128188;', 'Message' => '&#128172;', 'Page' => '&#127760;'];
        $digits  = preg_replace('/\D+/', '', $phone);
        $waPhone = strlen($digits) === 10 ? '91' . $digits : $digits;

        $rows = '';
        foreach ($fields as $label => $value) {
            $value = trim((string) $value);
            if ($value === '') {
                continue;
            }
            $safe = esc($value);
            if ($label === 'Phone') {
                $safe = '<a href="tel:+' . esc($waPhone, 'attr') . '" style="color:#1d4ed8;text-decoration:none;font-weight:700;">' . $safe . '</a>';
            } elseif ($label === 'Email' && filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $safe = '<a href="mailto:' . esc($value, 'attr') . '" style="color:#1d4ed8;text-decoration:none;">' . $safe . '</a>';
            } elseif ($label === 'Page' && preg_match('#^https?://#i', $value)) {
                $safe = '<a href="' . esc($value, 'attr') . '" style="color:#1d4ed8;text-decoration:none;word-break:break-all;">' . $safe . '</a>';
            } else {
                $safe = nl2br($safe);
            }
            $rows .= '<tr>'
                . '<td width="34" valign="top" style="padding:12px 0 12px 20px;font-size:16px;">' . ($icons[$label] ?? '&#8226;') . '</td>'
                . '<td valign="top" style="padding:12px 20px 12px 8px;border-bottom:1px solid #eef2f7;">'
                . '<div style="font-size:11px;letter-spacing:.6px;text-transform:uppercase;color:#94a3b8;font-weight:700;">' . esc($label) . '</div>'
                . '<div style="font-size:15px;color:#0f172a;margin-top:2px;line-height:1.5;">' . $safe . '</div>'
                . '</td></tr>';
        }

        $buttons = '';
        if ($digits !== '') {
            $buttons = '<table role="presentation" cellpadding="0" cellspacing="0" style="margin:18px auto 4px;"><tr>'
                . '<td style="padding:0 5px;"><a href="tel:+' . esc($waPhone, 'attr') . '" style="display:inline-block;background:#1d4ed8;color:#ffffff;text-decoration:none;font-weight:700;font-size:14px;padding:11px 22px;border-radius:8px;">Call now</a></td>'
                . '<td style="padding:0 5px;"><a href="https://wa.me/' . esc($waPhone, 'attr') . '" style="display:inline-block;background:#16a34a;color:#ffffff;text-decoration:none;font-weight:700;font-size:14px;padding:11px 22px;border-radius:8px;">WhatsApp</a></td>'
                . '</tr></table>';
        }

        return '<!doctype html><html><body style="margin:0;padding:0;background:#f1f5f9;">'
            . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;padding:24px 10px;"><tr><td align="center">'
            . '<table role="presentation" width="560" cellpadding="0" cellspacing="0" style="width:100%;max-width:560px;background:#ffffff;border-radius:14px;overflow:hidden;font-family:Segoe UI,Helvetica,Arial,sans-serif;border:1px solid #e2e8f0;">'
            . '<tr><td style="background:#0d2a7a;padding:22px 24px;">'
            . '<div style="font-size:11px;letter-spacing:1px;text-transform:uppercase;color:#f6b100;font-weight:700;">New enquiry</div>'
            . '<div style="font-size:21px;color:#ffffff;font-weight:700;margin-top:4px;">' . esc($source) . '</div>'
            . '</td></tr>'
            . '<tr><td style="padding:6px 0 0;"><table role="presentation" width="100%" cellpadding="0" cellspacing="0">' . $rows . '</table></td></tr>'
            . '<tr><td align="center" style="padding:6px 20px 22px;">' . $buttons . '</td></tr>'
            . '<tr><td style="background:#f8fafc;padding:14px 24px;border-top:1px solid #e2e8f0;font-size:12px;color:#64748b;text-align:center;">'
            . 'Received ' . date('d M Y, h:i A') . ' &middot; ' . esc($company) . '<br>Reply to this email to answer the visitor (if they gave an email).'
            . '</td></tr>'
            . '</table></td></tr></table></body></html>';
    }
    /**
     * Mails the enquiry to MAIL_TO through the SMTP account defined at the top of this class.
     * A mail problem never blocks the visitor: the enquiry is already saved, the error goes to writable/logs.
     */
    private function notifyAdmin(string $source, string $html, string $visitorEmail, string $visitorName): bool
    {
        try {
            $mail = service('email');
            $mail->initialize([
                'protocol'    => 'smtp',
                'SMTPHost'    => self::MAIL_HOST,
                'SMTPPort'    => self::MAIL_PORT,
                'SMTPCrypto'  => self::MAIL_CRYPTO,
                'SMTPUser'    => self::MAIL_USER,
                'SMTPPass'    => self::MAIL_PASS,
                'SMTPTimeout' => 10,
                'mailType'    => 'html',
                'charset'     => 'utf-8',
                'newline'     => "\r\n",
                'CRLF'        => "\r\n",
            ]);
            $mail->setFrom(self::MAIL_USER, self::MAIL_FROM_NAME);
            $mail->setTo(self::MAIL_TO);
            if ($visitorEmail !== '' && filter_var($visitorEmail, FILTER_VALIDATE_EMAIL)) {
                $mail->setReplyTo($visitorEmail, $visitorName);
            }
            $mail->setSubject('New Enquiry Received - ' . $source);
            $mail->setMessage($html);

            if ($mail->send(false)) {
                return true;
            }
            log_message('error', 'Enquiry mail failed: ' . $mail->printDebugger(['headers']));
        } catch (\Throwable $e) {
            log_message('error', 'Enquiry mail error: ' . $e->getMessage());
        }

        return false;
    }
    /** Adds the source / service / page_url columns on databases that have not been migrated yet. */
    private function ensureColumns(): void
    {
        $have = $this->db->getFieldNames('bookings');
        foreach (['source', 'service', 'page_url'] as $col) {
            if (!in_array($col, $have, true)) {
                $this->db->query("ALTER TABLE bookings ADD COLUMN $col TEXT");
            }
        }
    }
}
