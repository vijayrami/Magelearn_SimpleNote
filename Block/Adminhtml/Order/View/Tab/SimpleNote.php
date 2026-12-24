<?php

declare(strict_types=1);

namespace Magelearn\SimpleNote\Block\Adminhtml\Order\View\Tab;

use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;
use Magento\Backend\Block\Widget\Tab\TabInterface;
use Magento\Framework\Phrase;
use Magento\Framework\Registry;
use Magento\Sales\Model\Order;

class SimpleNote extends Template implements TabInterface
{
    protected $_template = 'order/view/tab/simplenote.phtml';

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

    public function getOrderId(): ?int
    {
        $order = $this->getOrder();

        return $order !== null ? (int) $order->getId() : null;
    }

    public function getOrderIncrementId(): ?string
    {
        $order = $this->getOrder();

        return $order !== null ? $order->getIncrementId() : null;
    }

    public function getSimpleNote(): ?string
    {
        return $this->getOrder()?->getData('simple_note');
    }

    public function getTabLabel(): Phrase
    {
        return __('Simple Note');
    }

    public function getTabTitle(): Phrase
    {
        return __('Simple Note');
    }

    public function canShowTab(): bool
    {
        return true;
    }

    public function isHidden(): bool
    {
        return false;
    }

    public function getTabClass(): string
    {
        return 'ajax only';
    }

    public function getClass(): string
    {
        return $this->getTabClass();
    }

    public function getTabUrl(): string
    {
        return $this->getUrl(
            'simplenotetab/*/simplenotetab',
            ['_current' => true]
        );
    }

    public function isAjaxLoaded(): bool
    {
        return true;
    }
}