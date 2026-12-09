<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Block\Adminhtml\Preview;

use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;
use Magento\Email\Model\ResourceModel\Template\CollectionFactory as DbTemplateCollectionFactory;
use Magento\Email\Model\Template\Config as TemplateConfig;

class Grid extends Template
{
    protected $_template = 'MageMailer_Smtp::preview/grid.phtml';

    public function __construct(
        Context $context,
        private readonly TemplateConfig $templateConfig,
        private readonly DbTemplateCollectionFactory $dbCollectionFactory,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Returns all registered email templates grouped by module.
     * Each entry: ['id', 'label', 'module', 'has_custom']
     */
    public function getGroupedTemplates(): array
    {
        $customIds = $this->getCustomTemplateIdentifiers();

        $groups = [];
        foreach ($this->templateConfig->getAvailableTemplates() as $tpl) {
            $id     = $tpl['value'];
            $label  = (string) $tpl['label'];
            $module = (string) ($tpl['group'] ?? 'Other');

            $groups[$module][] = [
                'id'         => $id,
                'label'      => $label,
                'module'     => $module,
                'has_custom' => in_array($id, $customIds, true),
            ];
        }

        ksort($groups);
        return $groups;
    }

    /** Returns template identifiers that have been customized in the DB. */
    private function getCustomTemplateIdentifiers(): array
    {
        $collection = $this->dbCollectionFactory->create();
        $ids = [];
        foreach ($collection as $item) {
            $origCode = $item->getData('orig_template_code');
            if ($origCode) {
                $ids[] = $origCode;
            }
        }
        return $ids;
    }

    public function getRenderUrl(string $id): string
    {
        return $this->getUrl('magemailer/preview/render', ['id' => $id]);
    }

    /** Returns all active stores for the store switcher. */
    public function getStoreList(): array
    {
        return $this->_storeManager->getStores();
    }
}
