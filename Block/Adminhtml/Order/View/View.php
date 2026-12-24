<?php

declare(strict_types=1);

namespace Magelearn\SimpleNote\Block\Adminhtml\Order\View;

use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;
use Magento\Framework\Registry;
use Magento\Sales\Model\Order;

class View extends Template
{
    public function __construct(
        Context $context,
        private readonly Registry $coreRegistry,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    public function getOrder(): ?Order
    {
        return $this->coreRegistry->registry('current_order');
    }

    public function getSimpleNote(): ?string
    {
        $simpleNote = $this->getOrder()?->getData('simple_note');

        return $simpleNote !== null ? (string) $simpleNote : null;
    }
}
