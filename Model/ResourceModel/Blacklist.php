<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Blacklist extends AbstractDb
{
    protected function _construct(): void
    {
        $this->_init('magemailer_smtp_blacklist', 'blacklist_id');
    }
}
