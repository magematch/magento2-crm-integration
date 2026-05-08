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

namespace Rameera\CrmIntegration\Component\RequestFormatter;

use Magento\Sales\Api\Data\OrderInterface;
use Magento\Customer\Api\AddressRepositoryInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Customer\Api\Data\RegionInterface;
use Magento\Customer\Model\AddressRegistry;
use Magento\Customer\Model\CustomerRegistry;
use Magento\Customer\Model\Data\Address;
use Magento\Customer\Model\ResourceModel\Customer as CustomerResource;
use Magento\Framework\Api\AttributeValue;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Newsletter\Model\Subscriber;
use Magento\Newsletter\Model\SubscriberFactory;
use Rameera\CrmIntegration\Configuration\Setting;

/**
 * Create Contact Request Payload
 *
 * @author MageMatch <arjundhiman90@gmail.com>
 */
class ContactPayload
{
    /**
     * @var CustomerRepositoryInterface
     */
    private CustomerRepositoryInterface $customerRepository;

    /**
     * @var AddressRepositoryInterface
     */
    private AddressRepositoryInterface $addressRepository;

    /**
     * @var CustomerRegistry
     */
    private CustomerRegistry $customerRegistry;

    /**
     * @var AddressRegistry
     */
    private AddressRegistry $addressRegistry;

    /**
     * @var TimezoneInterface
     */
    private TimezoneInterface $dateTime;

    /**
     * @var SubscriberFactory
     */
    private SubscriberFactory $subscriberFactory;

    /**
     * @var CustomerResource
     */
    private CustomerResource $customerResource;

    /**
     * @var Setting
     */
    private Setting $setting;

    /**
     * Constructor
     *
     * @param CustomerRepositoryInterface $customerRepository
     * @param TimezoneInterface           $dateTime
     * @param SubscriberFactory           $subscriberFactory
     * @param AddressRepositoryInterface  $addressRepository
     * @param CustomerRegistry            $customerRegistry
     * @param AddressRegistry             $addressRegistry
     * @param CustomerResource            $customerResource
     * @param Setting                     $setting
     */
    public function __construct(
        CustomerRepositoryInterface $customerRepository,
        TimezoneInterface           $dateTime,
        SubscriberFactory           $subscriberFactory,
        AddressRepositoryInterface  $addressRepository,
        CustomerRegistry            $customerRegistry,
        AddressRegistry             $addressRegistry,
        CustomerResource            $customerResource,
        Setting                     $setting
    ) {
        $this->customerRepository = $customerRepository;
        $this->dateTime           = $dateTime;
        $this->subscriberFactory  = $subscriberFactory;
        $this->addressRepository  = $addressRepository;
        $this->customerRegistry   = $customerRegistry;
        $this->addressRegistry    = $addressRegistry;
        $this->customerResource   = $customerResource;
        $this->setting            = $setting;
    }

    /**
     * Create Contact Payload
     *
     * @param CustomerInterface $customer
     *
     * @return array
     *
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function createCustomer(CustomerInterface $customer): array
    {
        $payload  = [];

        $payload  += $this->createCustomerPayload($customer);
        $payload  += $this->createExternalAttributesPayload($customer);
        $payload  += $this->createCustomerConsentPayload($customer);
        $payload  += $this->createCustomerAddressPayload($customer);

        return $payload;
    }

    /**
     * Update Contact Payload
     *
     * @param CustomerInterface $customer
     *
     * @return array
     *
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function updateCustomer(CustomerInterface $customer): array
    {
        $payload  = [];

        $payload  += $this->createCustomerPayload($customer);
        $payload  += $this->createCustomerConsentPayload($customer);
        $payload  += $this->createCustomerAddressPayload($customer);

        return $payload;
    }

    /**
     * Update Contact Payload
     *
     * @param CustomerInterface $customer
     *
     * @return array
     */
    public function updateCustomerExtraAttributes(CustomerInterface $customer): array
    {
        return $this->createCustomAttributesPayload($customer);
    }

    /**
     * Create Customer Details Payload
     *
     * @param CustomerInterface|null $customer
     * @param array                  $overwrite
     *
     * @return string[]
     */
    public function createCustomerPayload(?CustomerInterface $customer, array $overwrite = []): array
    {
        $currency = $this->setting->getContactPayloadCurrency();
        $companyCode = $this->setting->getContactPayloadCompanyCode();
        $customerGroupPrimaryKey = $this->setting->getContactPayloadCustomerGroupPrimaryKey();
        $taxGroupPrimaryKey = $this->setting->getContactPayloadTaxGroupPrimaryKey();

        $payload = [
            'firstname' => $customer?->getFirstname(),
            'lastname' => $customer?->getLastname(),
            'emailaddress1' => $customer?->getEmail(),
            'transactioncurrencyid@odata.bind' => "transactioncurrencies(isocurrencycode='$currency')",
            'msdyn_company@odata.bind' => "cdm_companies(cdm_companycode='$companyCode')",
            'msdyn_customergroupid@odata.bind' => "msdyn_customergroups(dlx_customergroupprimarykey='$customerGroupPrimaryKey')",
            'msdyn_salestaxgroup@odata.bind' => "msdyn_taxgroups(dlx_taxgroupprimarykey='$taxGroupPrimaryKey')",
            'msdyn_language' => $this->setting->getContactPayloadLanguage(),
            'msdyn_sellable' => false
        ];

        return array_merge($payload, $overwrite);
    }

    /**
     * Create External Attributes Payload
     *
     * @param CustomerInterface|null $customer
     *
     * @return \array[][]
     */
    public function createExternalAttributesPayload(?CustomerInterface $customer): array
    {
        return [
            'dlx_contact_dlx_externalid_contact' => [
                $this->createCustomAttributesPayload($customer)
            ]
        ];
    }

    /**
     * Create External Attributes Payload
     *
     * @param CustomerInterface|null $customer
     *
     * @return \array[][]
     */
    private function createCustomAttributesPayload(?CustomerInterface $customer): array
    {
        $payload = [
            'dlx_externalsystem'     => $this->setting->getContactPayloadDlxExternalsystem(),
            'dlx_registrationbanner' => $this->setting->getContactPayloadDlxRegistrationbanner(),
        ];

        if ($customer && $customer->getId()) {
            $payload['dlx_externalid'] = $customer->getId();
        }

        return $payload;
    }

    /**
     * Create Customer Consent Payload
     *
     * @param CustomerInterface|null $customer
     *
     * @return string[]
     */
    public function createCustomerConsentPayload(
        ?CustomerInterface $customer,
        ?OrderInterface $order = null
    ): array {
        $consentMap = [
            'gdpr_thirdhparts_opt_out' => 'dlx_gdprthirdhpartsoptout',
            'msdyn_gdpr_opt_out'       => 'msdyn_gdproptout'
        ];

        $date         = $this->dateTime->date()->format('Y-m-d');
        $isSubscribed = $customer ? $this->subscriberFactory->create()->loadByCustomerId(
            (int)$customer->getId()
        )->isSubscribed() : false;

        $payload = [
            'dlx_gdprmarketingoptout'                       => $isSubscribed,
            'msdyn_gdproptout'                              => !$customer,
            'dlx_gdprthirdhpartsoptout'                     => false,
            'dlx_gdproptoutdatelastmodifieddate'            => $date,
            'dlx_gdprmarketingoptoutdatelastmodifieddate'   => $date,
            'dlx_gdprthirdhpartsoptoutdatelastmodifieddate' => $date,
        ];

        if ($customer) {
            foreach ($consentMap as $attrCode => $crmKey) {
                $attribute = $customer->getCustomAttribute($attrCode);
                if ($attribute instanceof AttributeValue) {
                    $payload[$crmKey] = (bool)$attribute->getValue();
                }
            }
        } elseif ($order) {
            foreach ($consentMap as $attrCode => $crmKey) {
                if ($order->hasData($attrCode)) {
                    $payload[$crmKey] = (bool)$order->getData($attrCode);
                }
            }
        }

        return $payload;
    }

    /**
     * Create Customer Address Payload for CRM
     *
     * @param CustomerInterface $customer
     *
     * @return array
     * @throws LocalizedException
     */
    private function createCustomerAddressPayload(CustomerInterface $customer): array
    {
        $payload           = [];
        $billingAddressId  = $customer->getDefaultBilling();
        $shippingAddressId = $customer->getDefaultShipping();

        if ($billingAddressId) {
            /** @var Address $billingAddress */
            $this->addressRegistry->remove((int)$billingAddressId);
            $billingAddress = $this->addressRepository->getById((int)$billingAddressId);
            if ($billingAddress->getId()) {
                $payload['address1_city']       = $billingAddress->getCity();
                $payload['address1_postalcode'] = $billingAddress->getPostcode();
                $payload['address1_country']    = $billingAddress->getCountryId();
                $payload['telephone1']          = $billingAddress->getTelephone();

                if ($billingAddress->getRegion() instanceof RegionInterface
                    && !empty($billingAddress->getRegion()->getRegion())
                ) {
                    $payload['address1_stateorprovince'] = $billingAddress->getRegion()->getRegion();
                }

                $streets = $billingAddress->getStreet();
                if (isset($streets[0])) {
                    $payload['address1_line1'] = $streets[0];
                }

                if (isset($streets[1])) {
                    $payload['address1_line2'] = $streets[1];
                }

                if (isset($streets[2])) {
                    $payload['address1_line3'] = $streets[2];
                }
            }
        }


        if ($shippingAddressId) {
            /** @var Address $billingAddress */
            $this->addressRegistry->remove((int)$shippingAddressId);
            $shippingAddress = $this->addressRepository->getById((int)$shippingAddressId);
            if ($shippingAddress->getId()) {
                $payload['address2_city']       = $shippingAddress->getCity();
                $payload['address2_postalcode'] = $shippingAddress->getPostcode();
                $payload['address2_country']    = $shippingAddress->getCountryId();

                if ($shippingAddress->getRegion() instanceof RegionInterface
                    && !empty($shippingAddress->getRegion()->getRegion())
                ) {
                    $payload['address2_stateorprovince'] = $shippingAddress->getRegion()->getRegion();
                }

                $streets = $shippingAddress->getStreet();
                if (isset($streets[0])) {
                    $payload['address2_line1'] = $streets[0];
                }

                if (isset($streets[1])) {
                    $payload['address2_line2'] = $streets[1];
                }

                if (isset($streets[2])) {
                    $payload['address2_line3'] = $streets[2];
                }
            }
        }

        return $payload;
    }

    /**
     * Load Customer Data
     *
     * @param int $customerId
     *
     * @return CustomerInterface
     *
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function loadCustomer(int $customerId): CustomerInterface
    {
        $this->customerRegistry->remove($customerId);
        return $this->customerRepository->getById($customerId);
    }

    /**
     * Assign CRM ID to Magento Customer
     *
     * @param string $crmId
     * @param int $customerId
     *
     * @return void
     */
    public function assignCrmIdToCustomer(string $crmId, int $customerId): void
    {
        $connection = $this->customerResource->getConnection();
        $table      = $this->customerResource->getEntityTable();

        $connection->update(
            $table,
            ['crm_id' => $crmId],
            ['entity_id = ?' => $customerId]
        );
    }

    /**
     * Get Customer Data of the entity table
     *
     * @param int $customerId
     *
     * @return mixed
     */
    public function quickFetchCustomer(int $customerId)
    {
        $connection = $this->customerResource->getConnection();
        $table      = $this->customerResource->getEntityTable();

        return $connection->fetchRow(
            $connection->select()
            ->from(
                $table,
                ['entity_id', 'email', 'crm_id']
            )
            ->where('entity_id = ?', $customerId)
            ->limit(1)
        );
    }
}
