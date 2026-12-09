<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\Encryption\EncryptorInterface;
use Magento\Store\Model\ScopeInterface;

class Config extends AbstractHelper
{
    private const XML_GENERAL_ENABLED   = 'magemailer/general/enabled';
    private const XML_LOG_ENABLED       = 'magemailer/general/log_enabled';
    private const XML_LOG_RETENTION     = 'magemailer/general/log_retention_days';
    private const XML_SMTP_ENABLED      = 'magemailer/smtp/enabled';
    private const XML_SMTP_HOST         = 'magemailer/smtp/host';
    private const XML_SMTP_PORT         = 'magemailer/smtp/port';
    private const XML_SMTP_AUTH         = 'magemailer/smtp/auth';
    private const XML_SMTP_SSL          = 'magemailer/smtp/ssl';
    private const XML_SMTP_USERNAME     = 'magemailer/smtp/username';
    private const XML_SMTP_PASSWORD     = 'magemailer/smtp/password';
    private const XML_SMTP_FROM_NAME    = 'magemailer/smtp/from_name';
    private const XML_SMTP_FROM_EMAIL   = 'magemailer/smtp/from_email';
    private const XML_SMTP_TIMEOUT      = 'magemailer/smtp/timeout';
    private const XML_DEV_MODE              = 'magemailer/developer/mode_enabled';
    private const XML_DEV_WHITELIST         = 'magemailer/developer/whitelist';
    private const XML_BCC_ARCHIVE               = 'magemailer/general/bcc_archive';
    private const XML_QUEUE_ENABLED             = 'magemailer/queue/enabled';
    private const XML_QUEUE_MAX_ATTEMPTS        = 'magemailer/queue/max_attempts';
    private const XML_SMTP_FALLBACK_ENABLED     = 'magemailer/smtp_fallback/enabled';
    private const XML_SMTP_FALLBACK_HOST        = 'magemailer/smtp_fallback/host';
    private const XML_SMTP_FALLBACK_PORT        = 'magemailer/smtp_fallback/port';
    private const XML_SMTP_FALLBACK_AUTH        = 'magemailer/smtp_fallback/auth';
    private const XML_SMTP_FALLBACK_SSL         = 'magemailer/smtp_fallback/ssl';
    private const XML_SMTP_FALLBACK_USERNAME    = 'magemailer/smtp_fallback/username';
    private const XML_SMTP_FALLBACK_PASSWORD    = 'magemailer/smtp_fallback/password';
    private const XML_SMTP_FALLBACK_TIMEOUT     = 'magemailer/smtp_fallback/timeout';

    // OAuth2
    private const XML_OAUTH2_ENABLED        = 'magemailer/oauth2/enabled';
    private const XML_OAUTH2_PROVIDER       = 'magemailer/oauth2/provider';
    private const XML_OAUTH2_GOOGLE_CLIENT_ID     = 'magemailer/oauth2/google_client_id';
    private const XML_OAUTH2_GOOGLE_CLIENT_SECRET = 'magemailer/oauth2/google_client_secret';
    private const XML_OAUTH2_GOOGLE_REFRESH_TOKEN = 'magemailer/oauth2/google_refresh_token';
    private const XML_OAUTH2_GOOGLE_EMAIL         = 'magemailer/oauth2/google_email';
    private const XML_OAUTH2_MS_TENANT_ID         = 'magemailer/oauth2/ms_tenant_id';
    private const XML_OAUTH2_MS_CLIENT_ID         = 'magemailer/oauth2/ms_client_id';
    private const XML_OAUTH2_MS_CLIENT_SECRET     = 'magemailer/oauth2/ms_client_secret';
    private const XML_OAUTH2_MS_EMAIL             = 'magemailer/oauth2/ms_email';

    public function __construct(
        Context $context,
        private readonly EncryptorInterface $encryptor
    ) {
        parent::__construct($context);
    }

    private function flag(string $path, ?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag($path, ScopeInterface::SCOPE_STORE, $storeId);
    }

    private function val(string $path, ?int $storeId = null): string
    {
        return (string) $this->scopeConfig->getValue($path, ScopeInterface::SCOPE_STORE, $storeId);
    }

    public function isEnabled(?int $storeId = null): bool
    {
        return $this->flag(self::XML_GENERAL_ENABLED, $storeId);
    }

    public function isLogEnabled(?int $storeId = null): bool
    {
        return $this->isEnabled($storeId) && $this->flag(self::XML_LOG_ENABLED, $storeId);
    }

    public function getLogRetentionDays(): int
    {
        return (int) $this->val(self::XML_LOG_RETENTION) ?: 30;
    }

    public function isSmtpEnabled(?int $storeId = null): bool
    {
        return $this->isEnabled($storeId) && $this->flag(self::XML_SMTP_ENABLED, $storeId);
    }

    public function getSmtpHost(?int $storeId = null): string
    {
        return $this->val(self::XML_SMTP_HOST, $storeId);
    }

    public function getSmtpPort(?int $storeId = null): int
    {
        return (int) $this->val(self::XML_SMTP_PORT, $storeId) ?: 587;
    }

    public function getSmtpAuth(?int $storeId = null): string
    {
        return $this->val(self::XML_SMTP_AUTH, $storeId) ?: 'login';
    }

    public function getSmtpSsl(?int $storeId = null): string
    {
        return $this->val(self::XML_SMTP_SSL, $storeId) ?: 'tls';
    }

    public function getSmtpUsername(?int $storeId = null): string
    {
        return $this->val(self::XML_SMTP_USERNAME, $storeId);
    }

    public function getSmtpPassword(?int $storeId = null): string
    {
        $encrypted = $this->val(self::XML_SMTP_PASSWORD, $storeId);
        return $encrypted ? $this->encryptor->decrypt($encrypted) : '';
    }

    public function getFromName(?int $storeId = null): string
    {
        return $this->val(self::XML_SMTP_FROM_NAME, $storeId);
    }

    public function getFromEmail(?int $storeId = null): string
    {
        return $this->val(self::XML_SMTP_FROM_EMAIL, $storeId);
    }

    public function getSmtpTimeout(?int $storeId = null): int
    {
        return (int) $this->val(self::XML_SMTP_TIMEOUT, $storeId) ?: 30;
    }

    // ── Developer mode ───────────────────────────────────────────────────────

    public function isDevModeEnabled(?int $storeId = null): bool
    {
        return $this->isEnabled($storeId) && $this->flag(self::XML_DEV_MODE, $storeId);
    }

    /**
     * Returns the whitelist as a flat array of lowercase trimmed addresses.
     */
    public function getDevWhitelist(?int $storeId = null): array
    {
        $raw = $this->val(self::XML_DEV_WHITELIST, $storeId);
        if (trim($raw) === '') {
            return [];
        }
        return array_values(array_filter(array_map(
            fn(string $line) => strtolower(trim($line)),
            explode("\n", $raw)
        )));
    }

    /**
     * Returns true if the given email address is allowed to receive mail
     * in developer mode (i.e. it is on the whitelist).
     */
    public function isWhitelisted(string $email, ?int $storeId = null): bool
    {
        $whitelist = $this->getDevWhitelist($storeId);
        if (empty($whitelist)) {
            return false;
        }
        return in_array(strtolower(trim($email)), $whitelist, true);
    }

    // ── BCC Archive + Queue ──────────────────────────────────────────────────

    public function getBccArchive(?int $storeId = null): string
    {
        return trim($this->val(self::XML_BCC_ARCHIVE, $storeId));
    }

    public function isQueueEnabled(): bool
    {
        return $this->flag(self::XML_QUEUE_ENABLED);
    }

    public function getQueueMaxAttempts(): int
    {
        return (int) $this->val(self::XML_QUEUE_MAX_ATTEMPTS) ?: 5;
    }

    // ── SMTP Fallback ────────────────────────────────────────────────────────

    public function isFallbackSmtpEnabled(?int $storeId = null): bool
    {
        return $this->isSmtpEnabled($storeId) && $this->flag(self::XML_SMTP_FALLBACK_ENABLED, $storeId);
    }

    public function getFallbackSmtpHost(?int $storeId = null): string
    {
        return $this->val(self::XML_SMTP_FALLBACK_HOST, $storeId);
    }

    public function getFallbackSmtpPort(?int $storeId = null): int
    {
        return (int) $this->val(self::XML_SMTP_FALLBACK_PORT, $storeId) ?: 587;
    }

    public function getFallbackSmtpAuth(?int $storeId = null): string
    {
        return $this->val(self::XML_SMTP_FALLBACK_AUTH, $storeId) ?: 'login';
    }

    public function getFallbackSmtpSsl(?int $storeId = null): string
    {
        return $this->val(self::XML_SMTP_FALLBACK_SSL, $storeId) ?: 'tls';
    }

    public function getFallbackSmtpUsername(?int $storeId = null): string
    {
        return $this->val(self::XML_SMTP_FALLBACK_USERNAME, $storeId);
    }

    public function getFallbackSmtpPassword(?int $storeId = null): string
    {
        $encrypted = $this->val(self::XML_SMTP_FALLBACK_PASSWORD, $storeId);
        return $encrypted ? $this->encryptor->decrypt($encrypted) : '';
    }

    public function getFallbackSmtpTimeout(?int $storeId = null): int
    {
        return (int) $this->val(self::XML_SMTP_FALLBACK_TIMEOUT, $storeId) ?: 30;
    }

    // ── OAuth2 ───────────────────────────────────────────────────────────────

    public function isOauth2Enabled(?int $storeId = null): bool
    {
        return $this->isEnabled($storeId) && $this->flag(self::XML_OAUTH2_ENABLED, $storeId);
    }

    public function getOauth2Provider(?int $storeId = null): string
    {
        return $this->val(self::XML_OAUTH2_PROVIDER, $storeId) ?: 'none';
    }

    public function getOauth2GoogleClientId(?int $storeId = null): string
    {
        return $this->val(self::XML_OAUTH2_GOOGLE_CLIENT_ID, $storeId);
    }

    public function getOauth2GoogleClientSecret(?int $storeId = null): string
    {
        $v = $this->val(self::XML_OAUTH2_GOOGLE_CLIENT_SECRET, $storeId);
        return $v ? $this->encryptor->decrypt($v) : '';
    }

    public function getOauth2GoogleRefreshToken(?int $storeId = null): string
    {
        $v = $this->val(self::XML_OAUTH2_GOOGLE_REFRESH_TOKEN, $storeId);
        return $v ? $this->encryptor->decrypt($v) : '';
    }

    public function getOauth2GoogleEmail(?int $storeId = null): string
    {
        return $this->val(self::XML_OAUTH2_GOOGLE_EMAIL, $storeId);
    }

    public function getOauth2MsTenantId(?int $storeId = null): string
    {
        return $this->val(self::XML_OAUTH2_MS_TENANT_ID, $storeId);
    }

    public function getOauth2MsClientId(?int $storeId = null): string
    {
        return $this->val(self::XML_OAUTH2_MS_CLIENT_ID, $storeId);
    }

    public function getOauth2MsClientSecret(?int $storeId = null): string
    {
        $v = $this->val(self::XML_OAUTH2_MS_CLIENT_SECRET, $storeId);
        return $v ? $this->encryptor->decrypt($v) : '';
    }

    public function getOauth2MsEmail(?int $storeId = null): string
    {
        return $this->val(self::XML_OAUTH2_MS_EMAIL, $storeId);
    }
}
