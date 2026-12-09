<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Controller\Adminhtml\Blacklist;

use MageMailer\Smtp\Api\BlacklistRepositoryInterface;
use MageMailer\Smtp\Model\ResourceModel\Blacklist\Collection;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Ui\Component\MassAction\Filter;

class MassDelete extends Action
{
    public const ADMIN_RESOURCE = 'MageMailer_Smtp::blacklist';

    public function __construct(
        Context $context,
        private readonly Filter $filter,
        private readonly Collection $collection,
        private readonly BlacklistRepositoryInterface $blacklistRepository
    ) {
        parent::__construct($context);
    }

    public function execute()
    {
        $redirect = $this->resultRedirectFactory->create();
        try {
            $collection = $this->filter->getCollection($this->collection);
            $deleted    = 0;
            foreach ($collection as $item) {
                $this->blacklistRepository->deleteById((int) $item->getId());
                $deleted++;
            }
            $this->messageManager->addSuccessMessage(__('%1 blacklist entry(ies) have been removed.', $deleted));
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        }
        return $redirect->setPath('*/*/index');
    }
}
