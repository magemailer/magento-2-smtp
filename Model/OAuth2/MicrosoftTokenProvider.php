<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Model\OAuth2;

use MageMailer\Smtp\Helper\Config;
use Magento\Framework\HTTP\Client\Curl;

class MicrosoftTokenProvider implements TokenProviderInterface
{
    private const TOKEN_ENDPOINT = 'https://login.microsoftonline.com/%s/oauth2/v2.0/token';
    private const SCOPE          = 'https://outlook.office365.com/.default';

    public function __construct(
        private readonly Config $config,
        private readonly Curl   $curl
    ) {}

    public function getAccessToken(?int $storeId = null): string
    {
        $tenantId = $this->config->getOauth2MsTenantId($storeId);
        $endpoint = sprintf(self::TOKEN_ENDPOINT, urlencode($tenantId));

        $params = http_build_query([
            'client_id'     => $this->config->getOauth2MsClientId($storeId),
            'client_secret' => $this->config->getOauth2MsClientSecret($storeId),
            'scope'         => self::SCOPE,
            'grant_type'    => 'client_credentials',
        ]);

        $this->curl->setOption(CURLOPT_RETURNTRANSFER, true);
        $this->curl->setOption(CURLOPT_TIMEOUT, 10);
        $this->curl->post($endpoint, $params);

        $body   = $this->curl->getBody();
        $status = $this->curl->getStatus();

        if ($status !== 200) {
            throw new \RuntimeException(
                sprintf('[MageMailer] Microsoft OAuth2 token request failed (HTTP %d): %s', $status, $body)
            );
        }

        $data = json_decode($body, true);
        if (empty($data['access_token'])) {
            throw new \RuntimeException(
                sprintf('[MageMailer] Microsoft OAuth2: no access_token in response: %s', $body)
            );
        }

        return $data['access_token'];
    }
}
