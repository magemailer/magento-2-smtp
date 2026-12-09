<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Controller\Adminhtml\Log;

use MageMailer\Smtp\Api\LogRepositoryInterface;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\View\Result\PageFactory;

class View extends Action
{
    public const ADMIN_RESOURCE = 'MageMailer_Smtp::log';

    public function __construct(
        Context $context,
        private readonly PageFactory $pageFactory,
        private readonly LogRepositoryInterface $logRepository
    ) {
        parent::__construct($context);
    }

    public function execute()
    {
        $id = (int) $this->getRequest()->getParam('log_id');
        try {
            $this->logRepository->getById($id);
        } catch (NoSuchEntityException) {
            $this->messageManager->addErrorMessage(__('Email log entry not found.'));
            return $this->resultRedirectFactory->create()->setPath('*/*/index');
        }

        $page = $this->pageFactory->create();
        $page->getConfig()->getTitle()->prepend(__('Email Log #%1', $id));
        return $page;
    }
}
