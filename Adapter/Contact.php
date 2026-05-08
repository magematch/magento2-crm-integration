<?php
declare(strict_types=1);
/**
 * Rameera_CrmIntegration
 *
 * @category  MageMatch
 * @package   Rameera\CrmIntegration
 * @author    MageMatch <arjundhiman90@gmail.com>
 * @copyright 2024 MageMatch
 * @license   MIT
 */

namespace Rameera\CrmIntegration\Adapter;

use Rameera\Integration\Adapter\AbstractAdapter;
use Magento\Framework\Exception\LocalizedException;

/**
 * CRM Contacts Adapter Class
 *
 * @author MageMatch <arjundhiman90@gmail.com>
 */
class Contact extends AbstractAdapter
{
    /**
     * Constants for Response Code
     */
    const RESPONSE_UPDATE_OK_CODE = 204;
    const RESPONSE_READ_OK_CODE   = 200;

    public function isSuccess(): bool
    {
        if ($this->getMethodType() == 'PATCH' || $this->getMethodType() == 'POST') {
            return $this->getResponseStatus() === self::RESPONSE_UPDATE_OK_CODE;
        }

        return $this->getResponseStatus() === self::RESPONSE_READ_OK_CODE;
    }

    /**
     * Send Request
     *
     * @return array|array[]|bool|float|int|mixed[]|string|string[]|null
     *
     * @throws LocalizedException
     */
    public function send()
    {
        return $this->makeRequest();
    }
}
