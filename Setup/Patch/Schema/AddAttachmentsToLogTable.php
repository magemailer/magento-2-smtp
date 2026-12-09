<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Setup\Patch\Schema;

use Magento\Framework\DB\Ddl\Table;
use Magento\Framework\Setup\Patch\SchemaPatchInterface;
use Magento\Framework\Setup\SchemaSetupInterface;

class AddAttachmentsToLogTable implements SchemaPatchInterface
{
    public function __construct(private readonly SchemaSetupInterface $setup) {}

    public function apply(): void
    {
        $this->setup->startSetup();
        $conn      = $this->setup->getConnection();
        $tableName = $this->setup->getTable('magemailer_smtp_log');

        if (!$conn->tableColumnExists($tableName, 'attachments')) {
            $conn->addColumn($tableName, 'attachments', [
                'type'     => Table::TYPE_TEXT,
                'length'   => null,
                'nullable' => true,
                'comment'  => 'JSON array of attachment info: [{filename, type, size}]',
            ]);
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
