<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Controller\Adminhtml\Preview;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Email\Model\TemplateFactory;
use Magento\Framework\Controller\Result\RawFactory;
use Magento\Framework\View\Asset\Repository as AssetRepository;
use Magento\Store\Model\StoreManagerInterface;

class Render extends Action
{
    public const ADMIN_RESOURCE = 'MageMailer_Smtp::preview';

    public function __construct(
        Context $context,
        private readonly TemplateFactory      $templateFactory,
        private readonly RawFactory           $rawFactory,
        private readonly StoreManagerInterface $storeManager,
        private readonly AssetRepository      $assetRepo
    ) {
        parent::__construct($context);
    }

    public function execute()
    {
        $identifier = (string) $this->getRequest()->getParam('id', '');
        $storeId    = (int)   $this->getRequest()->getParam('store_id', 0);
        $result     = $this->rawFactory->create();
        $result->setHeader('Content-Type', 'text/html; charset=UTF-8');
        $result->setHeader('X-Frame-Options', 'SAMEORIGIN');

        if ($identifier === '') {
            $result->setContents($this->errorPage('No template ID provided.'));
            return $result;
        }

        try {
            if ($storeId === 0) {
                $storeId = (int) $this->storeManager->getDefaultStoreView()->getId();
            }
            $store = $this->storeManager->getStore($storeId);

            /** @var \Magento\Email\Model\Template $template */
            $template = $this->templateFactory->create();
            $template->loadDefault($identifier);

            if (!$template->getId() && !$template->getTemplateText()) {
                $result->setContents($this->errorPage("Template '{$identifier}' not found."));
                return $result;
            }

            $template->emulateDesign($storeId);

            $vars = [
                'store'      => $store,
                'logo_url'   => $this->getLogoUrl($store),
                'logo_alt'   => $store->getName(),
                'store_name' => $store->getName(),
                'store_url'  => $store->getBaseUrl(),
                'store_phone'=> $store->getConfig('general/store_information/phone'),
            ];

            $html = $template->getProcessedTemplate($vars);
            $template->revertDesign();

            $result->setContents($html);
        } catch (\Exception $e) {
            $result->setContents($this->errorPage($e->getMessage()));
        }

        return $result;
    }

    private function getLogoUrl(\Magento\Store\Api\Data\StoreInterface $store): string
    {
        try {
            return $this->assetRepo->getUrl('Magento_Email::logo_email.png');
        } catch (\Exception) {
            return '';
        }
    }

    private function errorPage(string $message): string
    {
        return '<html><body style="font-family:sans-serif;padding:40px;color:#c00">'
            . '<h3>Preview Error</h3><p>' . htmlspecialchars($message) . '</p>'
            . '<p style="color:#999;font-size:12px">Some templates require runtime data (order, customer, etc.) '
            . 'and cannot be fully rendered as a static preview.</p>'
            . '</body></html>';
    }
}
