<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Model\ResourceModel\Log;

use MageMailer\Smtp\Model\Log;
use MageMailer\Smtp\Model\ResourceModel\Log as LogResource;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected function _construct(): void
    {
        $this->_init(Log::class, LogResource::class);
    }
}
