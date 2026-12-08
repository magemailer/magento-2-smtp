<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Model\OAuth2;

use MageMailer\Smtp\Helper\Config;
use Magento\Framework\HTTP\Client\Curl;

class GoogleTokenProvider implements TokenProviderInterface
{
    private const TOKEN_ENDPOINT = 'https://oauth2.googleapis.com/token';

    public function __construct(
        private readonly Config $config,
        private readonly Curl   $curl
    ) {}

    public function getAccessToken(?int $storeId = null): string
    {
        $params = http_build_query([
            'client_id'     => $this->config->getOauth2GoogleClientId($storeId),
            'client_secret' => $this->config->getOauth2GoogleClientSecret($storeId),
            'refresh_token' => $this->config->getOauth2GoogleRefreshToken($storeId),
            'grant_type'    => 'refresh_token',
        ]);

        $this->curl->setOption(CURLOPT_RETURNTRANSFER, true);
        $this->curl->setOption(CURLOPT_TIMEOUT, 10);
        $this->curl->post(self::TOKEN_ENDPOINT, $params);

        $body   = $this->curl->getBody();
        $status = $this->curl->getStatus();

        if ($status !== 200) {
            throw new \RuntimeException(
                sprintf('[MageMailer] Google OAuth2 token request failed (HTTP %d): %s', $status, $body)
            );
        }

        $data = json_decode($body, true);
        if (empty($data['access_token'])) {
            throw new \RuntimeException(
                sprintf('[MageMailer] Google OAuth2: no access_token in response: %s', $body)
            );
        }

        return $data['access_token'];
    }
}
