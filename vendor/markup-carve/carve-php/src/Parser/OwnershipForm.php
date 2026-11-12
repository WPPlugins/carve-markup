<?php

declare(strict_types=1);

namespace MarkupCarve\Carve\Parser;

use Closure;

/**
 * What a line opens, as the ownership walk classifies it.
 *
 * @internal
 */
final class OwnershipForm
{
    /**
     * @param string $kind
     * @param bool $interrupts
     * @param int $frame
     * @param (\Closure(string, int): bool)|null $closes
     * @param string|null $axes
     * @param int $head
     * @param int $width
     * @param bool $lineBlock
     * @param int|null $run
     * @param string|null $family
     * @param bool $task
     * @param bool $caption
     * @param bool $table
     * @param bool $breakLine A marker-shaped line under a paragraph that renders as a spaced thematic break.
     * @param bool $kept A line a refused brace run's paragraph keeps (CARVE-P2-035).
     */
    public function __construct(
        /**
         * @readonly
         */
        public string $kind,
        /**
         * @readonly
         */
        public bool $interrupts,
        /**
         * @readonly
         */
        public int $frame = 0,
        /**
         * @readonly
         */
        public ?Closure $closes = null,
        /**
         * @readonly
         */
        public ?int $run = null,
        /**
         * @readonly
         */
        public bool $lineBlock = false,
        /**
         * @readonly
         */
        public int $width = 0,
        /**
         * @readonly
         */
        public int $head = 0,
        /**
         * @readonly
         */
        public ?string $axes = null,
        /**
         * @readonly
         */
        public ?string $family = null,
        /**
         * @readonly
         */
        public bool $task = false,
        /**
         * @readonly
         */
        public bool $caption = false,
        /**
         * @readonly
         */
        public bool $table = false,
        /**
         * @readonly
         */
        public bool $breakLine = false,
        /**
         * @readonly
         */
        public bool $kept = false,
    ) {
    }
}
