<?php

declare(strict_types=1);

namespace Magelearn\SimpleNote\Observer;

use Magelearn\SimpleNote\Api\Data\SimpleNoteInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

class AddSimpleNoteToOrderObserver implements ObserverInterface
{
    public function execute(Observer $observer): void
    {
        $order = $observer->getEvent()->getOrder();
        $quote = $observer->getEvent()->getQuote();

        if ($order === null || $quote === null) {
            return;
        }

        $simpleNote = $quote->getData(
            SimpleNoteInterface::ATTRIBUTE_SIMPLE_NOTE
        );

        if ($simpleNote === null || $simpleNote === '') {
            return;
        }

        $order->setData(
            SimpleNoteInterface::ATTRIBUTE_SIMPLE_NOTE,
            $simpleNote
        );
    }
}
