<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Ui\Component\Listing\Column;

use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Framework\View\Element\UiComponentFactory;
use Magento\Ui\Component\Listing\Columns\Column;

class BlacklistActions extends Column
{
    public function __construct(
        ContextInterface $context,
        UiComponentFactory $uiComponentFactory,
        private readonly UrlInterface $urlBuilder,
        array $components = [],
        array $data = []
    ) {
        parent::__construct($context, $uiComponentFactory, $components, $data);
    }

    public function prepareDataSource(array $dataSource): array
    {
        if (!isset($dataSource['data']['items'])) {
            return $dataSource;
        }

        foreach ($dataSource['data']['items'] as &$item) {
            $id = $item['blacklist_id'];
            $item[$this->getData('name')] = [
                'delete' => [
                    'href'    => $this->urlBuilder->getUrl('magemailer/blacklist/delete', ['blacklist_id' => $id]),
                    'label'   => __('Remove'),
                    'confirm' => ['title' => __('Remove from Blacklist'), 'message' => __('Remove "%1" from the blacklist?', $item['email'])],
                    'post'    => true,
                ],
            ];
        }

        return $dataSource;
    }
}
