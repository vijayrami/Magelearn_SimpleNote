<?php

declare(strict_types=1);

namespace Magelearn\SimpleNote\Controller\Adminhtml\Order;

use Magento\Framework\Controller\Result\Raw;
use Magelearn\SimpleNote\Block\Adminhtml\Order\View\Tab\SimpleNote;

class SimpleNoteTab extends AbstractTab
{
    public function execute(): Raw
    {
        return $this->renderTab(SimpleNote::class);
    }
}