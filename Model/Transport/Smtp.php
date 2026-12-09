<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Model\Transport;

use MageMailer\Smtp\Helper\Config;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport as SymfonyTransport;
use Symfony\Component\Mime\RawMessage;

class Smtp
{
    public function __construct(private readonly Config $config) {}

    public function send(RawMessage $message, ?int $storeId = null): void
    {
        try {
            $mailer = new Mailer(SymfonyTransport::fromDsn($this->buildDsn($storeId)));
            $mailer->send($message);
        } catch (\Exception $primaryException) {
            if (!$this->config->isFallbackSmtpEnabled($storeId)) {
                throw $primaryException;
            }
            try {
                $mailer = new Mailer(SymfonyTransport::fromDsn($this->buildFallbackDsn($storeId)));
                $mailer->send($message);
            } catch (\Exception $fallbackException) {
                throw new \RuntimeException(sprintf(
                    '[MageMailer] Primary SMTP failed (%s) and fallback SMTP also failed (%s).',
                    $primaryException->getMessage(),
                    $fallbackException->getMessage()
                ));
            }
        }
    }

    private function buildDsn(?int $storeId): string
    {
        $ssl  = $this->config->getSmtpSsl($storeId);
        $user = rawurlencode((string)$this->config->getSmtpUsername($storeId));
        $pass = rawurlencode((string)$this->config->getSmtpPassword($storeId));
        $host = $this->config->getSmtpHost($storeId);
        $port = $this->config->getSmtpPort($storeId);

        $scheme = ($ssl === 'ssl') ? 'smtps' : 'smtp';

        if ($user && $pass) {
            return sprintf('%s://%s:%s@%s:%s', $scheme, $user, $pass, $host, $port);
        }
        return sprintf('%s://%s:%s', $scheme, $host, $port);
    }

    private function buildFallbackDsn(?int $storeId): string
    {
        $ssl  = $this->config->getFallbackSmtpSsl($storeId);
        $user = rawurlencode((string)$this->config->getFallbackSmtpUsername($storeId));
        $pass = rawurlencode((string)$this->config->getFallbackSmtpPassword($storeId));
        $host = $this->config->getFallbackSmtpHost($storeId);
        $port = $this->config->getFallbackSmtpPort($storeId);

        $scheme = ($ssl === 'ssl') ? 'smtps' : 'smtp';

        if ($user && $pass) {
            return sprintf('%s://%s:%s@%s:%s', $scheme, $user, $pass, $host, $port);
        }
        return sprintf('%s://%s:%s', $scheme, $host, $port);
    }
}
