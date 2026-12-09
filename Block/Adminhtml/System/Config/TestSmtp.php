<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Block\Adminhtml\System\Config;

use Magento\Backend\Block\Template\Context;
use Magento\Config\Block\System\Config\Form\Field;
use Magento\Framework\Data\Form\Element\AbstractElement;

class TestSmtp extends Field
{
    protected $_template = 'MageMailer_Smtp::system/config/test_smtp.phtml';

    public function __construct(Context $context, array $data = [])
    {
        parent::__construct($context, $data);
    }

    protected function _getElementHtml(AbstractElement $element): string
    {
        $this->addData([
            'button_label' => __('Send Test Email'),
            'html_id'      => $element->getHtmlId(),
            'ajax_url'     => $this->_urlBuilder->getUrl('magemailer/ajax/testsmtp'),
        ]);
        return $this->_toHtml();
    }
}
