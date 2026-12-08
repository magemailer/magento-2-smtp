<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Ui\Component\Listing\Column;

use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Framework\View\Element\UiComponentFactory;
use Magento\Ui\Component\Listing\Columns\Column;

class QueueActions extends Column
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
            $id = $item['queue_id'];
            $item[$this->getData('name')] = [
                'retry' => [
                    'href'  => $this->urlBuilder->getUrl('magemailer/queue/retryNow', ['queue_id' => $id]),
                    'label' => __('Retry Now'),
                ],
                'delete' => [
                    'href'    => $this->urlBuilder->getUrl('magemailer/queue/delete', ['queue_id' => $id]),
                    'label'   => __('Delete'),
                    'confirm' => ['title' => __('Delete Queue Entry'), 'message' => __('Remove this entry from the queue?')],
                    'post'    => true,
                ],
            ];
        }

        return $dataSource;
    }
}
