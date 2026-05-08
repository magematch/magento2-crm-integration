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
class Create extends BaseAction
{
    /**
     * Create CRM Customer
     *
     * @param array $payload
     *
     * @return string
     *
     * @throws LocalizedException
     * @throws \Exception
     */
    public function createCustomer(array $payload): string
    {
        $matches = [];
        $crmId   = '';

        $this->contact
            ->setMethodType('POST')
            ->setRequestUrl($this->setting->getCreateContactEndpoint())
            ->setRequestBody($payload)
            ->send();

        $responseHeaders = $this->contact->getResponseHeaders();

        if (isset($responseHeaders['odata-entityid'])
            || isset($responseHeaders['OData-EntityId'])
        ) {
            $value = ($responseHeaders['odata-entityid']) ?? $responseHeaders['OData-EntityId'];
            preg_match('/contacts\((.*)\)/', $value,$matches);
        }

        if (isset($matches[1])) {
            $crmId = $matches[1];
        }

        if (!$crmId) {
            throw new \Exception('CRM ID not found in entityid header');
        }

        return $crmId;
    }
}
