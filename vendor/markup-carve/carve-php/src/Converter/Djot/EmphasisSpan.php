<?php

declare(strict_types=1);

namespace MarkupCarve\Carve\Converter\Djot;

final class EmphasisSpan
{
    /**
     * @var list<self>
     */
    public array $children = [];

    /**
     * @var array<string, true>
     */
    public array $kinds;

    public int $hostDepth = 0;

    public function __construct(
        /**
         * @readonly
         */
        public int $start,
        /**
         * @readonly
         */
        public int $openEnd,
        /**
         * @readonly
         */
        public int $close,
        /**
         * @readonly
         */
        public int $end,
        /**
         * @readonly
         */
        public string $kind,
        /**
         * @readonly
         */
        public bool $forced,
    ) {
        $this->kinds = [$kind => true];
    }
}
