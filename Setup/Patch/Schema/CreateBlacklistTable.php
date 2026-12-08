<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Setup\Patch\Schema;

use Magento\Framework\DB\Ddl\Table;
use Magento\Framework\Setup\Patch\SchemaPatchInterface;
use Magento\Framework\Setup\SchemaSetupInterface;

class CreateBlacklistTable implements SchemaPatchInterface
{
    public function __construct(private readonly SchemaSetupInterface $setup) {}

    public function apply(): void
    {
        $this->setup->startSetup();
        $conn      = $this->setup->getConnection();
        $tableName = $this->setup->getTable('magemailer_smtp_blacklist');

        if (!$conn->isTableExists($tableName)) {
            $table = $conn->newTable($tableName)
                ->addColumn('blacklist_id', Table::TYPE_INTEGER, null,
                    ['identity' => true, 'unsigned' => true, 'nullable' => false, 'primary' => true],
                    'Blacklist ID')
                ->addColumn('email', Table::TYPE_TEXT, 255,
                    ['nullable' => false],
                    'Blocked Email Address')
                ->addColumn('reason', Table::TYPE_TEXT, 500,
                    ['nullable' => false, 'default' => ''],
                    'Reason for Blocking')
                ->addColumn('auto_added', Table::TYPE_SMALLINT, null,
                    ['nullable' => false, 'default' => 0],
                    'Added Automatically (1) or Manually (0)')
                ->addColumn('created_at', Table::TYPE_TIMESTAMP, null,
                    ['nullable' => false, 'default' => Table::TIMESTAMP_INIT],
                    'Created At')
                ->addIndex(
                    $this->setup->getIdxName($tableName, ['email'], \Magento\Framework\DB\Adapter\AdapterInterface::INDEX_TYPE_UNIQUE),
                    ['email'],
                    ['type' => \Magento\Framework\DB\Adapter\AdapterInterface::INDEX_TYPE_UNIQUE]
                )
                ->setComment('MageMailer Email Blacklist');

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
