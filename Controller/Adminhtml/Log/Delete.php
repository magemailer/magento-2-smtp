<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Controller\Adminhtml\Log;

use MageMailer\Smtp\Api\LogRepositoryInterface;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;

class Delete extends Action
{
    public const ADMIN_RESOURCE = 'MageMailer_Smtp::log';

    public function __construct(
        Context $context,
        private readonly LogRepositoryInterface $logRepository
    ) {
        parent::__construct($context);
    }

    public function execute()
    {
        $id = (int) $this->getRequest()->getParam('log_id');
        $redirect = $this->resultRedirectFactory->create();
        try {
            $this->logRepository->deleteById($id);
            $this->messageManager->addSuccessMessage(__('Email log entry deleted.'));
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        }
        return $redirect->setPath('*/*/index');
    }
}
