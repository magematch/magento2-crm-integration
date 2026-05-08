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

namespace Rameera\CrmIntegration\Component;

use Rameera\CrmIntegration\Service\Action\Create;
use Rameera\CrmIntegration\Service\Action\Update;
use Rameera\CrmIntegration\Service\Action\Search;

/**
 * Contact Composite Class
 *
 * @author MageMatch <arjundhiman90@gmail.com>
 */
class ContactComposite
{
    /**
     * @var array
     */
    private array $actions = [];

    /**
     * @param array $actions
     */
    public function __construct(array $actions)
    {
        $this->actions = $actions;
    }

    /**
     * Get CRM Contact Create Action
     *
     * @return Create
     */
    public function create(): Create
    {
        return $this->actions['create']->create();
    }

    /**
     * Get CRM Contact Update Action
     *
     * @return Update
     */
    public function update(): Update
    {
        return $this->actions['update']->create();
    }

    /**
     * Get CRM Contact Search Action
     *
     * @return Search
     */
    public function search(): Search
    {
        return $this->actions['search']->create();
    }
}
