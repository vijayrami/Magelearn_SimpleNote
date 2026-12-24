<?php

declare(strict_types=1);

namespace Magelearn\SimpleNote\Block\Adminhtml\Order\View\Tab;

use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;
use Magento\Framework\Phrase;
use Magento\Framework\Registry;
use Magento\Sales\Model\Order;
use Magento\Sales\Model\ResourceModel\Order\CollectionFactory;
use Magento\Backend\Block\Widget\Tab\TabInterface;

class Previous extends Template implements TabInterface
{
    /**
     * @var string
     */
    protected $_template = 'order/view/tab/previous.phtml';

    public function __construct(
        Context $context,
        private readonly Registry $coreRegistry,
        private readonly CollectionFactory $orderCollectionFactory,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    public function getTabLabel(): Phrase
    {
        return __('Previous Orders');
    }

    public function getTabTitle(): Phrase
    {
        return __('Customer Previous Orders');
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
            'previoustab/*/previoustab',
            ['_current' => true]
        );
    }

    public function getCurrentOrder(): ?Order
    {
        return $this->coreRegistry->registry('current_order');
    }

    /**
     * @return Order[]
     */
    public function getPreviousOrders(): array
    {
        $order = $this->getCurrentOrder();

        if (!$order) {
            return [];
        }

        $collection = $this->orderCollectionFactory->create();

        if ($order->getCustomerId()) {
            $collection->addFieldToFilter(
                'customer_id',
                $order->getCustomerId()
            );
        } else {
            $collection->addFieldToFilter(
                'customer_email',
                $order->getCustomerEmail()
            );
        }

        return $collection
            ->addFieldToFilter(
                'entity_id',
                ['neq' => $order->getId()]
            )
            ->addFieldToFilter(
                'created_at',
                ['lteq' => $order->getCreatedAt()]
            )
            ->addFieldToSelect([
                'entity_id',
                'increment_id',
                'customer_email',
                'created_at',
                'grand_total',
                'order_currency_code',
                'status',
                'state'
            ])
            ->setOrder('created_at', 'DESC')
            ->setPageSize(10)
            ->getItems();
    }

    public function getDaysSinceLastOrder(
        Order $previousOrder,
        Order $currentOrder
    ): Phrase {
        $currentOrderDate = new \DateTime(
            $currentOrder->getCreatedAt()
        );

        $previousOrderDate = new \DateTime(
            $previousOrder->getCreatedAt()
        );

        $interval = $currentOrderDate->diff($previousOrderDate);

        return __('%1 days ago', $interval->days);
    }
}
