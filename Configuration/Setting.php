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

namespace Rameera\CrmIntegration\Configuration;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Serialize\SerializerInterface as Json;
use Magento\Store\Model\ScopeInterface;
use Rameera\Integration\Configuration\AbstractSetting;

/**
 * Configuration Setting
 *
 * @author MageMatch <arjundhiman90@gmail.com>
 */
class Setting extends AbstractSetting
{
    /**
     * General System Paths
     */
    const AUTH_BASE_URL                                  = 'crm_integration/access_token/base_url';
    const AUTH_ENDPOINT                                  = 'crm_integration/access_token/auth_endpoint_url';
    const CLIENT_ID                                      = 'crm_integration/access_token/client_id';
    const CLIENT_SECRET                                  = 'crm_integration/access_token/client_secret';
    const GRANT_TYPE                                     = 'crm_integration/access_token/grant_type';
    const BASE_URL                                       = 'crm_integration/contacts/base_url';
    const CRM_ENABLED                                    = 'crm_integration/contacts/enabled';
    const CRM_ACCESS_SCOPE                               = 'crm_integration/contacts/scope';
    const CRM_CREATE_CONTACT_ENDPOINT                    = 'crm_integration/contacts/create_endpoint_url';
    const CRM_UPDATE_CONTACT_ENDPOINT                    = 'crm_integration/contacts/update_endpoint_url';
    const CRM_SEARCH_CONTACT_ENDPOINT                    = 'crm_integration/contacts/search_endpoint_url';
    const CRM_UPDATE_CUSTOM_ATTR_ENDPOINT                = 'crm_integration/contacts/update_custom_attr_endpoint_url';
    const CRM_CONTACT_PAYLOAD_CURRENCY                   = 'crm_integration/contact_payload/currency';
    const CRM_CONTACT_PAYLOAD_COMPANY_CODE               = 'crm_integration/contact_payload/company_code';
    const CRM_CONTACT_PAYLOAD_CUSTOMER_GROUP_PRIMARY_KEY = 'crm_integration/contact_payload/customer_group_primary_key';
    const CRM_CONTACT_PAYLOAD_TAX_GROUP_PRIMARY_KEY      = 'crm_integration/contact_payload/tax_group_primary_key';
    const CRM_CONTACT_PAYLOAD_LANGUAGE                   = 'crm_integration/contact_payload/language';
    const CRM_CONTACT_PAYLOAD_DLX_EXTERNALSYSTEM         = 'crm_integration/contact_payload/dlx_externalsystem';
    const CRM_CONTACT_PAYLOAD_DLX_REGISTRATIONBANNER     = 'crm_integration/contact_payload/dlx_registrationbanner';
    const CRM_CONTACT_SEARCH_QUERY_BY_EMAIL              = 'crm_integration/contact_search_query/by_email/%s';
    const CRM_CONTACT_SEARCH_QUERY_BY_CRM_ID             = 'crm_integration/contact_search_query/by_crm_id/%s';

    /**
     * Get the API Authentication Username
     *
     * @return string
     */
    public function getClientId(): string
    {
        return (string)$this->scopeConfig->getValue(
            self::CLIENT_ID,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get the API Authentication Password
     *
     * @return string
     */
    public function getClientSecret(): string
    {
        return (string)$this->scopeConfig->getValue(
            self::CLIENT_SECRET,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get Grant Header Value
     *
     * @return string
     */
    public function getGrantType(): string
    {
        return (string)$this->scopeConfig->getValue(
            self::GRANT_TYPE,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get CRM Access Scope
     *
     * @return string
     */
    public function getAccessScope(): string
    {
        return (string)$this->scopeConfig->getValue(
            self::CRM_ACCESS_SCOPE,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get the API Authentication Endpoint
     *
     * @return string
     */
    public function getAuthUrl(): string
    {
        return (string)$this->buildUrl(
            self::AUTH_ENDPOINT,
            $this->getAuthBaseUrl()
        );
    }

    /**
     * Get the API Authentication Base URL
     *
     * @return string
     */
    public function getAuthBaseUrl(): string
    {
        return (string)$this->scopeConfig->getValue(
            self::AUTH_BASE_URL,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get Create Contact Endpoint
     *
     * @return string
     */
    public function getCreateContactEndpoint(): string
    {
        return (string)$this->buildUrl(self::CRM_CREATE_CONTACT_ENDPOINT);
    }

    /**
     * Get Update Contact Endpoint
     *
     * @return string
     */
    public function getUpdateContactEndpoint(): string
    {
        return (string)$this->buildUrl(self::CRM_UPDATE_CONTACT_ENDPOINT);
    }

    /**
     * Get Update Contact Endpoint
     *
     * @return string
     */
    public function getSearchContactEndpoint(): string
    {
        return (string)$this->buildUrl(self::CRM_SEARCH_CONTACT_ENDPOINT);
    }

    /**
     * Get Update Custom Attribute Endpoint
     *
     * @return string
     */
    public function getUpdateCustomAttributeEndpoint(): string
    {
        return (string)$this->buildUrl(self::CRM_UPDATE_CUSTOM_ATTR_ENDPOINT);
    }

    /**
     * Get Contact Payload Currency
     *
     * @return string
     */
    public function getContactPayloadCurrency(): string
    {
        return (string)$this->scopeConfig->getValue(
            self::CRM_CONTACT_PAYLOAD_CURRENCY,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get Contact Payload Company COde
     *
     * @return string
     */
    public function getContactPayloadCompanyCode(): string
    {
        return (string)$this->scopeConfig->getValue(
            self::CRM_CONTACT_PAYLOAD_COMPANY_CODE,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get Contact Payload Customer Group Primary Key
     *
     * @return string
     */
    public function getContactPayloadCustomerGroupPrimaryKey(): string
    {
        return (string)$this->scopeConfig->getValue(
            self::CRM_CONTACT_PAYLOAD_CUSTOMER_GROUP_PRIMARY_KEY,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get Contact Payload Tax Group Primary Key
     *
     * @return string
     */
    public function getContactPayloadTaxGroupPrimaryKey(): string
    {
        return (string)$this->scopeConfig->getValue(
            self::CRM_CONTACT_PAYLOAD_TAX_GROUP_PRIMARY_KEY,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get Contact Payload Language
     *
     * @return string
     */
    public function getContactPayloadLanguage(): string
    {
        return (string)$this->scopeConfig->getValue(
            self::CRM_CONTACT_PAYLOAD_LANGUAGE,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get Contact Payload dlx externalsystem
     *
     * @return string
     */
    public function getContactPayloadDlxExternalsystem(): string
    {
        return (string)$this->scopeConfig->getValue(
            self::CRM_CONTACT_PAYLOAD_DLX_EXTERNALSYSTEM,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get Contact Payload dlx registrationbanner
     *
     * @return string
     */
    public function getContactPayloadDlxRegistrationbanner(): string
    {
        return (string)$this->scopeConfig->getValue(
            self::CRM_CONTACT_PAYLOAD_DLX_REGISTRATIONBANNER,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get search query by email parameter
     *
     * @param string $field
     *
     * @return string
     */
    public function getContactSearchQueryByEmail(string $field): string
    {
        return (string)$this->scopeConfig->getValue(
            sprintf(self::CRM_CONTACT_SEARCH_QUERY_BY_EMAIL, $field),
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get search query by CRM ID parameter
     *
     * @param string $field
     *
     * @return string
     */
    public function getContactSearchQueryByCrmId(string $field): string
    {
        return (string)$this->scopeConfig->getValue(
            sprintf(self::CRM_CONTACT_SEARCH_QUERY_BY_CRM_ID, $field),
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Is CRM Sync Enabled
     *
     * @return bool
     */
    public function isEnabled(): bool
    {
        return (bool)$this->scopeConfig->isSetFlag(
            self::CRM_ENABLED,
            ScopeInterface::SCOPE_STORE
        );
    }
}
