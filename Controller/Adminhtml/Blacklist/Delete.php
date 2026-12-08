<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Controller\Adminhtml\Blacklist;

use MageMailer\Smtp\Api\BlacklistRepositoryInterface;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;

class Delete extends Action
{
    public const ADMIN_RESOURCE = 'MageMailer_Smtp::blacklist';

    public function __construct(
        Context $context,
        private readonly BlacklistRepositoryInterface $blacklistRepository
    ) {
        parent::__construct($context);
    }

    public function execute()
    {
        $redirect = $this->resultRedirectFactory->create();
        $id       = (int) $this->getRequest()->getParam('blacklist_id');

        if (!$id) {
            $this->messageManager->addErrorMessage(__('Invalid blacklist entry ID.'));
            return $redirect->setPath('*/*/index');
        }

        try {
            $this->blacklistRepository->deleteById($id);
            $this->messageManager->addSuccessMessage(__('Blacklist entry has been removed.'));
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        }

        return $redirect->setPath('*/*/index');
    }
}
