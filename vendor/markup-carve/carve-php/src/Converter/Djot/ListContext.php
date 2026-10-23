<?php

declare(strict_types=1);

namespace MarkupCarve\Carve\Converter\Djot;

final class ListContext
{
    public bool $loose = false;

    public bool $continuation = false;

    public function __construct(
        /**
         * @readonly
         */
        public int $column,
        /**
         * @readonly
         */
        public int $content,
        /**
         * @readonly
         */
        public int $target,
        public string $kind,
        public string $bullet,
        public int $start,
        /**
         * @readonly
         */
        public int $depth = 0,
        /**
         * @readonly
         */
        public ?int $sourcePrefix = null,
        /**
         * @readonly
         */
        public ?int $sourceContent = null,
    ) {
    }
}
