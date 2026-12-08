<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Model\OAuth2;

interface TokenProviderInterface
{
    /**
     * Returns a valid OAuth2 Bearer access token.
     * Implementations must refresh expired tokens transparently.
     *
     * @throws \RuntimeException on network or credential failure
     */
    public function getAccessToken(?int $storeId = null): string;
}
