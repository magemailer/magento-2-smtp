<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Model\ResourceModel\Queue;

use MageMailer\Smtp\Model\Queue;
use MageMailer\Smtp\Model\ResourceModel\Queue as QueueResource;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected function _construct(): void
    {
        $this->_init(Queue::class, QueueResource::class);
    }
}
