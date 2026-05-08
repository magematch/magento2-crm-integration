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

namespace Rameera\CrmIntegration\Service\Action;

use Rameera\CrmIntegration\Adapter\Contact;
use Rameera\CrmIntegration\Service\BaseAction;
use Magento\Framework\Exception\LocalizedException;

/**
 * Search CRM Customer Service
 *
 * @author MageMatch <arjundhiman90@gmail.com>
 */
class Update extends BaseAction
{
    /**
     * Update CRM Customer
     *
     * @param string $crmId
     * @param array  $payload
     *
     * @return array
     *
     * @throws LocalizedException
     */
    public function updateCustomer(string $crmId, array $payload): array
    {
        return $this->contact
            ->setMethodType('PATCH')
            ->setRequestUrl(
                $this->buildUpdateUrl(
                    $crmId,
                    $this->setting->getUpdateContactEndpoint()
                )
            )
            ->setRequestBody($payload)
            ->send();
    }

    /**
     * Update CRM Customer
     *
     * @param string $crmId
     * @param array  $payload
     *
     * @return array
     *
     * @throws LocalizedException
     */
    public function updateCustomerCustomAttributes(string $crmId, array $payload): array
    {
        return $this->contact
            ->setMethodType('PATCH')
            ->setRequestUrl(
                $this->buildUpdateUrl(
                    $crmId,
                    $this->setting->getUpdateCustomAttributeEndpoint()
                )
            )
            ->setRequestBody($payload)
            ->send();
    }

    /**
     * Build Update Customer URL
     *
     * @param string $crmId
     * @param string $url
     *
     * @return string
     */
    private function buildUpdateUrl(string $crmId, string $url): string
    {
        return str_replace('{{CONTACT_ID}}', $crmId, $url);
    }
}
