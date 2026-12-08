<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Block\Adminhtml\Log;

use MageMailer\Smtp\Api\Data\LogInterface;
use MageMailer\Smtp\Api\LogRepositoryInterface;
use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;
use Magento\Framework\Exception\NoSuchEntityException;

class View extends Template
{
    protected $_template = 'MageMailer_Smtp::log/view.phtml';

    public function __construct(
        Context $context,
        private readonly LogRepositoryInterface $logRepository,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    public function getLog(): ?LogInterface
    {
        $id = (int) $this->getRequest()->getParam('log_id');
        if (!$id) {
            return null;
        }
        try {
            return $this->logRepository->getById($id);
        } catch (NoSuchEntityException) {
            return null;
        }
    }
}
