<?php
declare(strict_types=1);
/**
 * Rameera_Integration
 *
 * @category  MageMatch
 * @package   Rameera\Integration
 * @author    MageMatch <arjundhiman90@gmail.com>
 * @copyright 2024 MageMatch
 * @license   MIT
 */

namespace Rameera\CrmIntegration\Service;

use Rameera\Integration\Service\AbstractCreateAccessToken;
use Rameera\Integration\Exception\CurlException;

/**
 * Generate Access Token Class
 *
 * @author MageMatch <arjundhiman90@gmail.com>
 */
class CreateAccessToken extends AbstractCreateAccessToken
{
    /**
     * Generate Access Token
     *
     * @return string
     *
     * @throws CurlException
     */
    public function generate(): string
    {
        return $this->authorize();
    }

    /**
     * Authorize Access Token
     *
     * @return string
     *
     * @throws CurlException
     */
    private function authorize(): string
    {
        $authUrl  = $this->setting->getAuthUrl();
        $username = $this->setting->getClientId();
        $password = $this->setting->getClientSecret();
        $scope    = $this->setting->getAccessScope();

        if ($this->accessTokenCache->test($scope)) {
            $cachedToken = $this->accessTokenCache->load($scope);
            $this->curl->getLogger()->info(
                "Loaded from cache",
                [
                    'scope'        => $scope,
                    'access_token' => $cachedToken
                ]
            );
            return $cachedToken;
        }

        //Start Request
        $this->curl->setHeaders([]);
        $this->curl->setCredentials($username, $password);
        $this->curl->post(
            $authUrl,
            [
                'grant_type' => $this->setting->getGrantType(),
                'scope'      => $scope
            ]
        );

        if ($this->curl->getStatus() !== self::OK_CODE) {
            throw new CurlException($this->curl->getBody());
        }

        $responseBody = $this->json->unserialize($this->curl->getBody());

        if (!isset($responseBody['access_token'])) {
            throw new CurlException('Access Token was not generated');
        }

        $this->accessTokenCache->save(
            $responseBody['access_token'],
            $scope,
            [],
            // reducing cache expiry to avoid edge
            // cases of next second expiry
            $responseBody['expires_in'] - 100
        );

        return $responseBody['access_token'];
    }
}
