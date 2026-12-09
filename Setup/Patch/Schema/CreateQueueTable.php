<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Setup\Patch\Schema;

use Magento\Framework\DB\Adapter\AdapterInterface;
use Magento\Framework\DB\Ddl\Table;
use Magento\Framework\Setup\Patch\SchemaPatchInterface;
use Magento\Framework\Setup\SchemaSetupInterface;

class CreateQueueTable implements SchemaPatchInterface
{
    public function __construct(private readonly SchemaSetupInterface $setup) {}

    public function apply(): void
    {
        $this->setup->startSetup();
        $conn      = $this->setup->getConnection();
        $tableName = $this->setup->getTable('magemailer_smtp_queue');

        if (!$conn->isTableExists($tableName)) {
            $table = $conn->newTable($tableName)
                ->addColumn('queue_id', Table::TYPE_INTEGER, null,
                    ['identity' => true, 'unsigned' => true, 'nullable' => false, 'primary' => true])
                ->addColumn('log_id', Table::TYPE_INTEGER, null,
                    ['unsigned' => true, 'nullable' => true, 'default' => null],
                    'Reference to original log entry')
                ->addColumn('store_id', Table::TYPE_SMALLINT, null,
                    ['unsigned' => true, 'nullable' => false, 'default' => 0],
                    'Store ID for SMTP config lookup')
                ->addColumn('subject', Table::TYPE_TEXT, 500,
                    ['nullable' => true],
                    'Email subject (for display)')
                ->addColumn('recipient', Table::TYPE_TEXT, null,
                    ['nullable' => true],
                    'Recipient(s) (for display)')
                ->addColumn('message_raw', Table::TYPE_TEXT, '16M',
                    ['nullable' => false],
                    'Full serialized MIME message (Laminas toString)')
                ->addColumn('status', Table::TYPE_TEXT, 20,
                    ['nullable' => false, 'default' => 'pending'],
                    'Queue status: pending, processing, sent, failed_permanent')
                ->addColumn('attempts', Table::TYPE_SMALLINT, null,
                    ['unsigned' => true, 'nullable' => false, 'default' => 0])
                ->addColumn('max_attempts', Table::TYPE_SMALLINT, null,
                    ['unsigned' => true, 'nullable' => false, 'default' => 5])
                ->addColumn('next_retry_at', Table::TYPE_TIMESTAMP, null,
                    ['nullable' => true, 'default' => null],
                    'Earliest time to retry')
                ->addColumn('error_message', Table::TYPE_TEXT, null,
                    ['nullable' => true])
                ->addColumn('created_at', Table::TYPE_TIMESTAMP, null,
                    ['nullable' => false, 'default' => Table::TIMESTAMP_INIT])
                ->addColumn('updated_at', Table::TYPE_TIMESTAMP, null,
                    ['nullable' => false, 'default' => Table::TIMESTAMP_INIT_UPDATE])
                ->addIndex(
                    $this->setup->getIdxName($tableName, ['status', 'next_retry_at']),
                    ['status', 'next_retry_at']
                )
                ->addIndex(
                    $this->setup->getIdxName($tableName, ['log_id']),
                    ['log_id']
                )
                ->setComment('MageMailer Email Retry Queue');

            $conn->createTable($table);
        }

        $this->setup->endSetup();
    }

    public static function getDependencies(): array
    {
        return [CreateEmailLogTable::class];
    }

    public function getAliases(): array
    {
        return [];
    }
}
