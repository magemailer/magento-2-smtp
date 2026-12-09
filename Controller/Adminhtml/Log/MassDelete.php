<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Controller\Adminhtml\Log;

use MageMailer\Smtp\Model\ResourceModel\Log\Collection;
use MageMailer\Smtp\Model\ResourceModel\Log\CollectionFactory;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Ui\Component\MassAction\Filter;

class MassDelete extends Action
{
    public const ADMIN_RESOURCE = 'MageMailer_Smtp::log';

    public function __construct(
        Context $context,
        private readonly Filter $filter,
        private readonly CollectionFactory $collectionFactory
    ) {
        parent::__construct($context);
    }

    public function execute()
    {
        $collection = $this->filter->getCollection($this->collectionFactory->create());
        $deleted = 0;
        foreach ($collection as $log) {
            $log->delete();
            $deleted++;
        }
        $this->messageManager->addSuccessMessage(__('Deleted %1 email log record(s).', $deleted));
        return $this->resultRedirectFactory->create()->setPath('*/*/index');
    }
}
