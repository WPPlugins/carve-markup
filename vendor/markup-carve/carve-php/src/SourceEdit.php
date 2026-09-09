<?php

declare(strict_types=1);

namespace MarkupCarve\Carve;

use JsonSerializable;

final class SourceEdit implements JsonSerializable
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
        public string $kind = 'refactor',
        /**
         * @readonly
         */
        public string $code = 'replace-source',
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
        ];
    }
}
