<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Controller\Adminhtml\Queue;

use MageMailer\Smtp\Api\Data\QueueInterface;
use MageMailer\Smtp\Api\QueueRepositoryInterface;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;

class RetryNow extends Action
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
            $item = $this->queueRepository->getById($id);
            // Set to pending with immediate next_retry_at so cron picks it up at next run
            $item->setStatus(QueueInterface::STATUS_PENDING)
                 ->setNextRetryAt(date('Y-m-d H:i:s'));
            $this->queueRepository->save($item);
            $this->messageManager->addSuccessMessage(__('Queue entry scheduled for immediate retry.'));
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        }

        return $redirect->setPath('*/*/index');
    }
}
