<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Controller\Adminhtml\Blacklist;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;

class Index extends Action
{
    public const ADMIN_RESOURCE = 'MageMailer_Smtp::blacklist';

    public function __construct(Context $context, private readonly PageFactory $pageFactory)
    {
        parent::__construct($context);
    }

    public function execute()
    {
        $page = $this->pageFactory->create();
        $page->getConfig()->getTitle()->prepend(__('MageMailer — Email Blacklist'));
        return $page;
    }
}
