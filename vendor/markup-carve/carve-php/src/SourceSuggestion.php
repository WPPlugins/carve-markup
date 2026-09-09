<?php

declare(strict_types=1);

namespace MarkupCarve\Carve;

use JsonSerializable;

final class SourceSuggestion implements JsonSerializable
{
    public function __construct(
        /**
         * @readonly
         */
        public int $start,
        /**
         * @readonly
         */
        public int $end,
        /**
         * @readonly
         */
        public string $replacement,
        /**
         * @readonly
         */
        public string $kind,
        /**
         * @readonly
         */
        public string $code,
        /**
         * @readonly
         */
        public string $message,
    ) {
    }

    /**
     * @return array<string, int|string>
     */
    public function jsonSerialize(): array
    {
        return [
            'start' => $this->start,
            'end' => $this->end,
            'replacement' => $this->replacement,
            'kind' => $this->kind,
            'code' => $this->code,
            'message' => $this->message,
        ];
    }
}
