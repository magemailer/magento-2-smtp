<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Controller\Adminhtml\Log;

use MageMailer\Smtp\Model\ResourceModel\Log\CollectionFactory;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\Result\JsonFactory;

class ClearAll extends Action
{
    public const ADMIN_RESOURCE = 'MageMailer_Smtp::log';

    public function __construct(
        Context $context,
        private readonly CollectionFactory $collectionFactory,
        private readonly JsonFactory       $jsonFactory
    ) {
        parent::__construct($context);
    }

    public function execute()
    {
        $deleted = 0;
        try {
            $collection = $this->collectionFactory->create();
            foreach ($collection as $log) {
                $log->delete();
                $deleted++;
            }
            $this->messageManager->addSuccessMessage(__('All %1 email log record(s) cleared.', $deleted));
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage(__('Could not clear logs: %1', $e->getMessage()));
        }

        return $this->resultRedirectFactory->create()->setPath('*/*/index');
    }
}
