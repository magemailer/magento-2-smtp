<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Ui\Component\Listing\Column;

use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Framework\View\Element\UiComponentFactory;
use Magento\Ui\Component\Listing\Columns\Column;

class Actions extends Column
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
            $id = $item['log_id'];
            $item[$this->getData('name')] = [
                'view'   => [
                    'href'  => $this->urlBuilder->getUrl('magemailer/log/view', ['log_id' => $id]),
                    'label' => __('View'),
                ],
                'resend' => [
                    'href'    => $this->urlBuilder->getUrl('magemailer/log/resend', ['log_id' => $id]),
                    'label'   => __('Resend'),
                    'confirm' => ['title' => __('Resend Email'), 'message' => __('Resend email #%1?', $id)],
                ],
                'delete' => [
                    'href'    => $this->urlBuilder->getUrl('magemailer/log/delete', ['log_id' => $id]),
                    'label'   => __('Delete'),
                    'confirm' => ['title' => __('Delete'), 'message' => __('Delete email log #%1?', $id)],
                ],
            ];
        }

        return $dataSource;
    }
}
