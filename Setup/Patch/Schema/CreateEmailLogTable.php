<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Setup\Patch\Schema;

use Magento\Framework\DB\Ddl\Table;
use Magento\Framework\Setup\Patch\SchemaPatchInterface;
use Magento\Framework\Setup\SchemaSetupInterface;

class CreateEmailLogTable implements SchemaPatchInterface
{
    public function __construct(private readonly SchemaSetupInterface $schemaSetup) {}

    public function apply(): void
    {
        $setup = $this->schemaSetup;
        $setup->startSetup();
        $connection = $setup->getConnection();
        $tableName  = $setup->getTable('magemailer_smtp_log');

        if ($connection->isTableExists($tableName)) {
            $setup->endSetup();
            return;
        }

        $table = $connection->newTable($tableName)
            ->addColumn('log_id', Table::TYPE_INTEGER, null, [
                'identity' => true, 'nullable' => false, 'primary' => true, 'unsigned' => true,
            ], 'Log ID')
            ->addColumn('message_id', Table::TYPE_TEXT, 255, ['nullable' => true], 'Email Message-ID header')
            ->addColumn('subject', Table::TYPE_TEXT, 500, ['nullable' => true], 'Email subject')
            ->addColumn('sender', Table::TYPE_TEXT, 255, ['nullable' => true], 'From address')
            ->addColumn('recipient', Table::TYPE_TEXT, 1000, ['nullable' => false], 'To address(es), comma-separated')
            ->addColumn('cc', Table::TYPE_TEXT, 1000, ['nullable' => true], 'CC address(es)')
            ->addColumn('bcc', Table::TYPE_TEXT, 1000, ['nullable' => true], 'BCC address(es)')
            ->addColumn('body_html', Table::TYPE_TEXT, '64k', ['nullable' => true], 'HTML body')
            ->addColumn('body_text', Table::TYPE_TEXT, '16k', ['nullable' => true], 'Plain-text body')
            ->addColumn('headers', Table::TYPE_TEXT, '16k', ['nullable' => true], 'JSON-encoded email headers')
            ->addColumn('status', Table::TYPE_TEXT, 20, [
                'nullable' => false, 'default' => 'pending',
            ], 'Status: pending|sent|failed')
            ->addColumn('error_message', Table::TYPE_TEXT, 1000, ['nullable' => true], 'Error detail if status=failed')
            ->addColumn('smtp_host', Table::TYPE_TEXT, 255, ['nullable' => true], 'SMTP host used for delivery')
            ->addColumn('created_at', Table::TYPE_TIMESTAMP, null, [
                'nullable' => false, 'default' => Table::TIMESTAMP_INIT,
            ], 'Log creation time')
            ->addColumn('sent_at', Table::TYPE_TIMESTAMP, null, [
                'nullable' => true,
            ], 'Actual send time')
            ->addIndex($setup->getIdxName($tableName, ['status']), ['status'])
            ->addIndex($setup->getIdxName($tableName, ['created_at']), ['created_at'])
            ->addIndex($setup->getIdxName($tableName, ['recipient']), ['recipient'], ['type' => 'fulltext'])
            ->setComment('MageMailer Email Log');

        $connection->createTable($table);
        $setup->endSetup();
    }

    public static function getDependencies(): array
    {
        return [];
    }

    public function getAliases(): array
    {
        return [];
    }
}
