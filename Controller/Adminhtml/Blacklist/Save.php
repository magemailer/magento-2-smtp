<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Controller\Adminhtml\Blacklist;

use MageMailer\Smtp\Api\BlacklistRepositoryInterface;
use MageMailer\Smtp\Model\BlacklistFactory;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;

class Save extends Action
{
    public const ADMIN_RESOURCE = 'MageMailer_Smtp::blacklist';

    public function __construct(
        Context $context,
        private readonly BlacklistFactory $blacklistFactory,
        private readonly BlacklistRepositoryInterface $blacklistRepository
    ) {
        parent::__construct($context);
    }

    public function execute()
    {
        $redirect = $this->resultRedirectFactory->create();
        $data     = $this->getRequest()->getPostValue();

        if (!$data) {
            return $redirect->setPath('*/*/index');
        }

        $email = strtolower(trim((string) ($data['email'] ?? '')));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->messageManager->addErrorMessage(__('Please enter a valid email address.'));
            return $redirect->setPath('*/*/new');
        }

        try {
            $existing = $this->blacklistRepository->getByEmail($email);
            $model    = $existing ?? $this->blacklistFactory->create();
            $model->setEmail($email);
            $model->setReason((string) ($data['reason'] ?? ''));
            $model->setAutoAdded(false);
            $this->blacklistRepository->save($model);
            $this->messageManager->addSuccessMessage(__('Email "%1" has been added to the blacklist.', $email));
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage(__('Could not save: %1', $e->getMessage()));
        }

        return $redirect->setPath('*/*/index');
    }
}
