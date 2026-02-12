<?php
/**
 * Oficialfarma_TechTest
 *
 * @author Danilo Suguimoto <danilo.suguimoto@hugeinc.com>
 */
declare(strict_types=1);

namespace Oficialfarma\TechTest\Model\Mail;

use Magento\Framework\App\Area;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Mail\Template\TransportBuilder;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\Store;

class Sender
{
    const XML_PATH_CUSTOMER_SUPPORT_ADDRESS = 'trans_email/ident_support/email';
    const TEMPLATE_IDENTIFIER = 'new_customer_custom_email';

    /**
     * Constructor method
     *
     * @param TransportBuilder $transportBuilder
     * @param ScopeConfigInterface $config
     */
    public function __construct(
        private TransportBuilder $transportBuilder,
        private ScopeConfigInterface $config
    ) {}

    /**
     * Sends an email to the configured Customer Support email address
     *
     * @param array $templateVars
     * @return void
     * @throws LocalizedException
     */
    public function sendEmail(
        array $templateVars
    ): void {
        $customerSupportAddress = $this->config->getValue(self::XML_PATH_CUSTOMER_SUPPORT_ADDRESS);
        $options = [
            'area' => Area::AREA_FRONTEND,
            'store' => Store::DEFAULT_STORE_ID,
        ];

        $transport = $this->transportBuilder
            ->setTemplateIdentifier(self::TEMPLATE_IDENTIFIER)
            ->setTemplateOptions($options)
            ->setTemplateVars($templateVars)
            ->setFromByScope('general')
            ->addTo($customerSupportAddress)
            ->getTransport();

        $transport->sendMessage();
    }
}
