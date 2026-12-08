<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Model\Protocol\Smtp\Auth;

/**
 * XOAUTH2 SASL mechanism marker class.
 * Actual OAuth2 token injection is handled via Symfony Mailer DSN in Model\Transport\Smtp.
 */
class Xoauth2
{
    public function __construct(private readonly string $accessToken = '') {}

    public function getAccessToken(): string
    {
        return $this->accessToken;
    }
}
