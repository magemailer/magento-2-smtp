<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Model\Config;

class ProviderPresets
{
    /**
     * Returns host/port/ssl/auth presets keyed by provider slug.
     * Used by the admin JS auto-fill and by unit tests.
     */
    public static function all(): array
    {
        return [
            'gmail'           => ['host' => 'smtp.gmail.com',                          'port' => 587,  'ssl' => 'tls', 'auth' => 'login'],
            'google_workspace'=> ['host' => 'smtp.gmail.com',                          'port' => 587,  'ssl' => 'tls', 'auth' => 'login'],
            'outlook'         => ['host' => 'smtp.office365.com',                      'port' => 587,  'ssl' => 'tls', 'auth' => 'login'],
            'hotmail'         => ['host' => 'smtp.live.com',                           'port' => 587,  'ssl' => 'tls', 'auth' => 'login'],
            'sendgrid'        => ['host' => 'smtp.sendgrid.net',                       'port' => 587,  'ssl' => 'tls', 'auth' => 'plain'],
            'mailgun'         => ['host' => 'smtp.mailgun.org',                        'port' => 587,  'ssl' => 'tls', 'auth' => 'plain'],
            'mailgun_eu'      => ['host' => 'smtp.eu.mailgun.org',                     'port' => 587,  'ssl' => 'tls', 'auth' => 'plain'],
            'postmark'        => ['host' => 'smtp.postmarkapp.com',                    'port' => 587,  'ssl' => 'tls', 'auth' => 'plain'],
            'mandrill'        => ['host' => 'smtp.mandrillapp.com',                    'port' => 587,  'ssl' => 'tls', 'auth' => 'plain'],
            'sparkpost'       => ['host' => 'smtp.sparkpostmail.com',                  'port' => 587,  'ssl' => 'tls', 'auth' => 'plain'],
            'brevo'           => ['host' => 'smtp-relay.brevo.com',                    'port' => 587,  'ssl' => 'tls', 'auth' => 'login'],
            'mailjet'         => ['host' => 'in-v3.mailjet.com',                       'port' => 587,  'ssl' => 'tls', 'auth' => 'plain'],
            'mailersend'      => ['host' => 'smtp.mailersend.net',                     'port' => 587,  'ssl' => 'tls', 'auth' => 'login'],
            'elastic_email'   => ['host' => 'smtp.elasticemail.com',                   'port' => 2525, 'ssl' => 'tls', 'auth' => 'login'],
            'pepipost'        => ['host' => 'smtp.pepipost.com',                       'port' => 587,  'ssl' => 'tls', 'auth' => 'login'],
            'ses_us_east'     => ['host' => 'email-smtp.us-east-1.amazonaws.com',      'port' => 587,  'ssl' => 'tls', 'auth' => 'login'],
            'ses_us_west'     => ['host' => 'email-smtp.us-west-2.amazonaws.com',      'port' => 587,  'ssl' => 'tls', 'auth' => 'login'],
            'ses_eu_west'     => ['host' => 'email-smtp.eu-west-1.amazonaws.com',      'port' => 587,  'ssl' => 'tls', 'auth' => 'login'],
            'ses_ap_south'    => ['host' => 'email-smtp.ap-south-1.amazonaws.com',     'port' => 587,  'ssl' => 'tls', 'auth' => 'login'],
            'mailtrap'        => ['host' => 'sandbox.smtp.mailtrap.io',                'port' => 2525, 'ssl' => '',    'auth' => 'plain'],
            'yahoo'           => ['host' => 'smtp.mail.yahoo.com',                     'port' => 587,  'ssl' => 'tls', 'auth' => 'login'],
            'aol'             => ['host' => 'smtp.aol.com',                            'port' => 587,  'ssl' => 'tls', 'auth' => 'login'],
            'gmx'             => ['host' => 'mail.gmx.com',                            'port' => 587,  'ssl' => 'tls', 'auth' => 'login'],
            'mail_com'        => ['host' => 'smtp.mail.com',                           'port' => 587,  'ssl' => 'tls', 'auth' => 'login'],
            'icloud'          => ['host' => 'smtp.mail.me.com',                        'port' => 587,  'ssl' => 'tls', 'auth' => 'login'],
            'yandex'          => ['host' => 'smtp.yandex.com',                         'port' => 587,  'ssl' => 'tls', 'auth' => 'login'],
            'fastmail'        => ['host' => 'smtp.fastmail.com',                       'port' => 587,  'ssl' => 'tls', 'auth' => 'login'],
            'protonmail'      => ['host' => '127.0.0.1',                               'port' => 1025, 'ssl' => '',    'auth' => 'login'],
            'zoho'            => ['host' => 'smtp.zoho.com',                           'port' => 587,  'ssl' => 'tls', 'auth' => 'login'],
            'zoho_eu'         => ['host' => 'smtp.zoho.eu',                            'port' => 587,  'ssl' => 'tls', 'auth' => 'login'],
            'ionos'           => ['host' => 'smtp.ionos.com',                          'port' => 587,  'ssl' => 'tls', 'auth' => 'login'],
            'godaddy'         => ['host' => 'smtpout.secureserver.net',                'port' => 465,  'ssl' => 'ssl', 'auth' => 'login'],
            'namecheap'       => ['host' => 'mail.privateemail.com',                   'port' => 587,  'ssl' => 'tls', 'auth' => 'login'],
            'rackspace'       => ['host' => 'secure.emailsrvr.com',                    'port' => 587,  'ssl' => 'tls', 'auth' => 'login'],
            'bluehost'        => ['host' => 'mail.bluehost.com',                       'port' => 587,  'ssl' => 'tls', 'auth' => 'login'],
        ];
    }

    public static function get(string $provider): ?array
    {
        return self::all()[$provider] ?? null;
    }
}
