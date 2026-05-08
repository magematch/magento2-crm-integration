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
use Rameera\CrmIntegration\Configuration\Setting;
use Magento\Framework\Exception\LocalizedException;
use Magento\Cms\Model\Template\Filter as TemplateFilter;

/**
 * Search CRM Customer Service
 *
 * @author MageMatch <arjundhiman90@gmail.com>
 */
class Search extends BaseAction
{
    /**
     * @var TemplateFilter
     */
    protected TemplateFilter $templateFilter;

    /**
     * @param Contact        $contact
     * @param Setting        $setting
     * @param TemplateFilter $templateFilter
     */
    public function __construct(
        Contact        $contact,
        Setting        $setting,
        TemplateFilter $templateFilter
    ) {
        parent::__construct($contact, $setting);

        $this->templateFilter = $templateFilter;
    }

    /**
     * Get Customer Data Using Email ID
     *
     * @param string $emailAddress
     *
     * @return array
     * @throws LocalizedException
     */
    public function getCustomerByEmailId(string $emailAddress): array
    {
        return $this->parseResponse(
            $this->contact
                ->setMethodType('GET')
                ->setRequestUrl($this->buildSearchQueryByEmail($emailAddress))
                ->send()
        );
    }

    /**
     * Get Customer Data CRM ID
     *
     * @param string $crmId
     *
     * @return array
     * @throws LocalizedException
     */
    public function getCustomerByCrmId(string $crmId): array
    {
        return $this->parseResponse(
            $this->contact
                ->setMethodType('GET')
                ->setRequestUrl($this->buildSearchQueryByCrmId($crmId))
                ->send()
        );
    }

    /**
     * Build URL for Search By Email
     *
     * @param string $emailAddress
     *
     * @return string
     */
    private function buildSearchQueryByEmail(string $emailAddress): string
    {
        $companyCode = $this->setting->getContactPayloadCompanyCode();

        return $this->setting->getSearchContactEndpoint()
            . '?' .
            http_build_query([
                '$select' => $this->setting->getContactSearchQueryByEmail('select'),
                '$expand' => $this->setting->getContactSearchQueryByEmail('expand'),
                '$filter' => $this->parseFilterParameter(
                    $this->setting->getContactSearchQueryByEmail('filter'), ['EMAIL' => $emailAddress]
                ),
            ]);
    }

    /**
     * Build URL for Search By CRM ID
     *
     * @param string $crmId
     *
     * @return string
     */
    private function buildSearchQueryByCrmId(string $crmId): string
    {
        $companyCode = $this->setting->getContactPayloadCompanyCode();

        return $this->setting->getSearchContactEndpoint()
            . '?' .
            http_build_query([
                '$select' => $this->setting->getContactSearchQueryByCrmId('select'),
                '$expand' => $this->setting->getContactSearchQueryByCrmId('expand'),
                '$filter' => $this->parseFilterParameter(
                    $this->setting->getContactSearchQueryByCrmId('filter'), ['CRM_ID' => $crmId]
                ),
            ]);
    }

    /**
     * Parse Response
     *
     * @param array|null $response
     *
     * @return array
     */
    private function parseResponse(?array $response): array
    {
        if (empty($response['value'])) {
            return [];
        }

        return array_pop($response['value']);
    }

    /**
     * Parse query filter parameter
     *
     * @param string $filterParameter
     * @param array  $searchAndReplace
     *
     * @return string
     */
    private function parseFilterParameter(string $filterParameter, array $searchAndReplace = []): string
    {
        foreach ($searchAndReplace as $search => $replace) {
            $filterParameter = str_replace('{{' . $search . '}}', $replace, $filterParameter);
        }

        // Allow using {{config path=""}} in filter configuration
        return $this->templateFilter->filter($filterParameter);
    }
}
