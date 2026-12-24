<?php

declare(strict_types=1);

namespace Magelearn\SimpleNote\Api;

use Magelearn\SimpleNote\Api\Data\SimpleNoteInterface;

/**
 * Interface for saving checkout notes to the quote.
 *
 * @api
 */
interface SimpleNoteManagementInterface
{
    /**
     * Save simple note to the active cart.
     *
     * @param int $cartId
     * @param SimpleNoteInterface $simpleNote
     * @return string
     */
    public function saveSimpleNote(
        int $cartId,
        SimpleNoteInterface $simpleNote
    ): string;
}
