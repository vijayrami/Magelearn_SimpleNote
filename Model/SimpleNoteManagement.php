<?php

declare(strict_types=1);

namespace Magelearn\SimpleNote\Model;

use Magelearn\SimpleNote\Api\Data\SimpleNoteInterface;
use Magelearn\SimpleNote\Api\SimpleNoteManagementInterface;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\LocalizedException;
use Magento\Quote\Api\CartRepositoryInterface;

class SimpleNoteManagement implements SimpleNoteManagementInterface
{
    public function __construct(
        private readonly CartRepositoryInterface $quoteRepository
    ) {
    }

    public function saveSimpleNote(
        int $cartId,
        SimpleNoteInterface $simpleNote
    ): string {
        $quote = $this->quoteRepository->getActive($cartId);

        if (!$quote->getItemsCount()) {
            throw new LocalizedException(
                __('Cart %1 doesn\'t contain products.', $cartId)
            );
        }

        $simpleNoteValue = strip_tags(
            trim((string) $simpleNote->getSimpleNote())
        );

        try {
            $quote->setData(
                SimpleNoteInterface::ATTRIBUTE_SIMPLE_NOTE,
                $simpleNoteValue
            );

            $this->quoteRepository->save($quote);
        } catch (\Exception $exception) {
            throw new CouldNotSaveException(
                __('The simple note could not be saved.'),
                $exception
            );
        }

        return $simpleNoteValue;
    }
}