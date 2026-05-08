<?php declare(strict_types=1);
/**
 * Rameera_CrmIntegration
 *
 * @category  MageMatch
 * @package   Rameera\CrmIntegration
 * @author    MageMatch <arjundhiman90@gmail.com>
 * @copyright 2024 MageMatch
 * @license   MIT
 */

namespace Rameera\CrmIntegration\Service;

use Rameera\CrmIntegration\Adapter\Contact;
use Rameera\CrmIntegration\Configuration\Setting;

/**
 * Search CRM Customer Service
 *
 * @author MageMatch <arjundhiman90@gmail.com>
 */
abstract class BaseAction
{
    /**
     * @var Contact
     */
    protected Contact $contact;

    /**
     * @var Setting
     */
    protected Setting $setting;

    /**
     * Constructor
     *
     * @param Contact $contact
     * @param Setting $setting
     */
    public function __construct(
        Contact $contact,
        Setting $setting
    ) {
        $this->contact = $contact;
        $this->setting = $setting;
    }
}
