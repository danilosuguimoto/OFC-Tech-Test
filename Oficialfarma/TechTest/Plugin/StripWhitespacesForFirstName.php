<?php
/**
 * Oficialfarma_TechTest
 *
 * @author Danilo Suguimoto <danilo.suguimoto@hugeinc.com>
 */
declare(strict_types=1);

namespace Oficialfarma\TechTest\Plugin;

use Magento\Customer\Api\AccountManagementInterface;
use Magento\Customer\Api\Data\CustomerInterface;

class StripWhitespacesForFirstName
{
    /**
     * Removes white spaces from the customer's first name
     *
     * @param AccountManagementInterface $subject
     * @param CustomerInterface $customer
     * @return array
     */
    public function beforeCreateAccount(
        AccountManagementInterface $subject,
        CustomerInterface $customer
    ): array {
        $customer->setFirstname(
            str_replace(' ', '', $customer->getFirstname())
        );

        return [$customer];
    }
}
