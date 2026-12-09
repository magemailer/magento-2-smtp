<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Controller\Adminhtml\Queue;

use MageMailer\Smtp\Api\QueueRepositoryInterface;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;

class Delete extends Action
{
    public const ADMIN_RESOURCE = 'MageMailer_Smtp::queue';

    public function __construct(
        Context $context,
        private readonly QueueRepositoryInterface $queueRepository
    ) {
        parent::__construct($context);
    }

    public function execute()
    {
        $redirect = $this->resultRedirectFactory->create();
        $id       = (int) $this->getRequest()->getParam('queue_id');

        if (!$id) {
            $this->messageManager->addErrorMessage(__('Invalid queue entry ID.'));
            return $redirect->setPath('*/*/index');
        }

        try {
            $this->queueRepository->deleteById($id);
            $this->messageManager->addSuccessMessage(__('Queue entry has been removed.'));
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        }

        return $redirect->setPath('*/*/index');
    }
}
