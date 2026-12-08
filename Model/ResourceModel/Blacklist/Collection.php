<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Model\ResourceModel\Blacklist;

use MageMailer\Smtp\Model\Blacklist;
use MageMailer\Smtp\Model\ResourceModel\Blacklist as BlacklistResource;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected function _construct(): void
    {
        $this->_init(Blacklist::class, BlacklistResource::class);
    }
}
