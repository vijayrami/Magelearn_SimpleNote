<?php

declare(strict_types=1);

namespace Magelearn\SimpleNote\Model\Data;

use Magelearn\SimpleNote\Api\Data\SimpleNoteInterface;
use Magento\Framework\Api\AbstractSimpleObject;

class SimpleNote extends AbstractSimpleObject implements SimpleNoteInterface
{
    public function getSimpleNote(): ?string
    {
        $simpleNote = $this->_get(
            SimpleNoteInterface::ATTRIBUTE_SIMPLE_NOTE
        );

        return $simpleNote !== null ? (string) $simpleNote : null;
    }

    public function setSimpleNote(?string $simpleNote): self
    {
        $this->setData(
            SimpleNoteInterface::ATTRIBUTE_SIMPLE_NOTE,
            $simpleNote
        );

        return $this;
    }
}
