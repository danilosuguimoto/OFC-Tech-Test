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
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Message\ManagerInterface;
use Magento\Framework\Serialize\SerializerInterface;
use Oficialfarma\TechTest\Model\Mail\Sender;
use Psr\Log\LoggerInterface;

class NotifyCustomerSupportAfterRegistration
{
    /**
     * Constructor method
     *
     * @param Sender $sender
     * @param ManagerInterface $messageManager
     * @param SerializerInterface $serializer
     * @param LoggerInterface $logger
     */
    public function __construct(
        private Sender $sender,
        private ManagerInterface $messageManager,
        private SerializerInterface $serializer,
        private LoggerInterface $logger
    ) {}

    /**
     * Notifies customer and logs customer data to customer_registration.log
     *
     * @param AccountManagementInterface $subject
     * @param CustomerInterface $result
     * @return CustomerInterface
     * @throws LocalizedException
     */
    public function afterCreateAccount(
        AccountManagementInterface $subject,
        CustomerInterface $result
    ): CustomerInterface {
        if (!empty($this->messageManager->getMessages()->getErrors())) {
            return $result;
        }

        $customerData = [
            'customerFirstName' => $result->getFirstname(),
            'customerLastName' => $result->getLastname(),
            'customerEmail' => $result->getEmail()
        ];

        try {
            $this->sender->sendEmail($customerData);
            $this->logger->info(
                "Customer created at: " . $result->getCreatedAt() .
                "; First name: " . $customerData['customerFirstName'] .
                "; Last name: " . $customerData['customerLastName'] .
                "; Email: " . $customerData['customerEmail']
            );
        } catch (\Exception $e) {
            $this->logger->error(
                'It was not possible to notify customer support. Error message: ' . $e->getMessage()
            );
            return $result;
        }

        return $result;
    }
}
