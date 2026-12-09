<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class SmtpProvider implements OptionSourceInterface
{
    public function toOptionArray(): array
    {
        return [
            ['value' => 'custom',         'label' => __('── Custom SMTP ──')],

            // Google
            ['value' => 'gmail',          'label' => __('Gmail (smtp.gmail.com:587 TLS)')],
            ['value' => 'google_workspace','label' => __('Google Workspace / G Suite (smtp.gmail.com:587 TLS)')],

            // Microsoft
            ['value' => 'outlook',        'label' => __('Outlook / Office 365 (smtp.office365.com:587 TLS)')],
            ['value' => 'hotmail',        'label' => __('Hotmail / Live (smtp.live.com:587 TLS)')],

            // Transactional ESPs
            ['value' => 'sendgrid',       'label' => __('SendGrid (smtp.sendgrid.net:587 TLS)')],
            ['value' => 'mailgun',        'label' => __('Mailgun US (smtp.mailgun.org:587 TLS)')],
            ['value' => 'mailgun_eu',     'label' => __('Mailgun EU (smtp.eu.mailgun.org:587 TLS)')],
            ['value' => 'postmark',       'label' => __('Postmark (smtp.postmarkapp.com:587 TLS)')],
            ['value' => 'mandrill',       'label' => __('Mandrill / Mailchimp (smtp.mandrillapp.com:587 TLS)')],
            ['value' => 'sparkpost',      'label' => __('SparkPost (smtp.sparkpostmail.com:587 TLS)')],
            ['value' => 'brevo',          'label' => __('Brevo / Sendinblue (smtp-relay.brevo.com:587 TLS)')],
            ['value' => 'mailjet',        'label' => __('Mailjet (in-v3.mailjet.com:587 TLS)')],
            ['value' => 'mailersend',     'label' => __('MailerSend (smtp.mailersend.net:587 TLS)')],
            ['value' => 'elastic_email',  'label' => __('Elastic Email (smtp.elasticemail.com:2525 TLS)')],
            ['value' => 'pepipost',       'label' => __('Pepipost / Netcore (smtp.pepipost.com:587 TLS)')],

            // Amazon
            ['value' => 'ses_us_east',    'label' => __('Amazon SES — us-east-1 (email-smtp.us-east-1.amazonaws.com:587)')],
            ['value' => 'ses_us_west',    'label' => __('Amazon SES — us-west-2 (email-smtp.us-west-2.amazonaws.com:587)')],
            ['value' => 'ses_eu_west',    'label' => __('Amazon SES — eu-west-1 (email-smtp.eu-west-1.amazonaws.com:587)')],
            ['value' => 'ses_ap_south',   'label' => __('Amazon SES — ap-south-1 (email-smtp.ap-south-1.amazonaws.com:587)')],

            // Testing
            ['value' => 'mailtrap',       'label' => __('Mailtrap (sandbox.smtp.mailtrap.io:2525) [TESTING]')],

            // Consumer mail
            ['value' => 'yahoo',          'label' => __('Yahoo Mail (smtp.mail.yahoo.com:587 TLS)')],
            ['value' => 'aol',            'label' => __('AOL Mail (smtp.aol.com:587 TLS)')],
            ['value' => 'gmx',            'label' => __('GMX (mail.gmx.com:587 TLS)')],
            ['value' => 'mail_com',       'label' => __('Mail.com (smtp.mail.com:587 TLS)')],
            ['value' => 'icloud',         'label' => __('iCloud Mail (smtp.mail.me.com:587 TLS)')],
            ['value' => 'yandex',         'label' => __('Yandex Mail (smtp.yandex.com:587 TLS)')],
            ['value' => 'fastmail',       'label' => __('FastMail (smtp.fastmail.com:587 TLS)')],
            ['value' => 'protonmail',     'label' => __('ProtonMail Bridge (127.0.0.1:1025)')],
            ['value' => 'zoho',           'label' => __('Zoho Mail (smtp.zoho.com:587 TLS)')],
            ['value' => 'zoho_eu',        'label' => __('Zoho Mail EU (smtp.zoho.eu:587 TLS)')],

            // Hosting providers
            ['value' => 'ionos',          'label' => __('IONOS / 1&1 (smtp.ionos.com:587 TLS)')],
            ['value' => 'godaddy',        'label' => __('GoDaddy (smtpout.secureserver.net:465 SSL)')],
            ['value' => 'namecheap',      'label' => __('Namecheap (mail.privateemail.com:587 TLS)')],
            ['value' => 'rackspace',      'label' => __('Rackspace Email (secure.emailsrvr.com:587 TLS)')],
            ['value' => 'bluehost',       'label' => __('Bluehost (mail.bluehost.com:587 TLS)')],
        ];
    }
}
