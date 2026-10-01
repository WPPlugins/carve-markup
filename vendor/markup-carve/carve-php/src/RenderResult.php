<?php

declare(strict_types=1);

namespace MarkupCarve\Carve;

final class RenderResult
{
    /**
     * @param string $value
     * @param list<array<string, mixed>> $losses
     * @param bool $truncated
     * @param array<string, int> $lossCounts
     * @param int $totalLosses
     */
    public function __construct(
        /**
         * @readonly
         */
        public string $value,
        /**
         * @readonly
         */
        public array $losses,
        /**
         * @readonly
         */
        public int $totalLosses,
        /**
         * @readonly
         */
        public bool $truncated,
        /**
         * @readonly
         */
        public array $lossCounts = [],
    ) {
    }

    /**
     * @return array{value: string, losses: list<array<string, mixed>>, totalLosses: int, truncated: bool}
     */
    public function toArray(): array
    {
        return ['value' => $this->value, 'losses' => $this->losses, 'totalLosses' => $this->totalLosses, 'truncated' => $this->truncated];
    }
}
