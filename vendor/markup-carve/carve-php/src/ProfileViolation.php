<?php

declare(strict_types=1);

namespace MarkupCarve\Carve;

/**
 * Represents a profile violation during filtering
 */
class ProfileViolation
{
    public function __construct(
        /**
         * @readonly
         */
        public string $nodeType,
        /**
         * @readonly
         */
        public string $reason,
        /**
         * @readonly
         */
        public ?string $reasonDescription = null,
    ) {
    }

    public function getMessage(): string
    {
        $msg = "'{$this->nodeType}' is not allowed: {$this->reason}";
        if ($this->reasonDescription !== null) {
            $msg .= " ({$this->reasonDescription})";
        }

        return $msg;
    }
}
