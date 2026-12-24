<?php

declare(strict_types=1);

namespace Magelearn\SimpleNote\Api\Data;

/**
 * Interface for checkout simple note data.
 *
 * @api
 */
interface SimpleNoteInterface
{
    public const ATTRIBUTE_SIMPLE_NOTE = 'simple_note';
    /**
     * Get simple note.
     *
     * @return string|null
     */
    public function getSimpleNote(): ?string;

    /**
     * Set simple note.
     *
     * @param string|null $simpleNote
     * @return $this
     */
    public function setSimpleNote(?string $simpleNote): self;
}
