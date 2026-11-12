<?php

declare(strict_types=1);

namespace MarkupCarve\Carve\Parser;

/**
 * @internal
 */
final class IndentedListContinuation
{
    /**
     * @param int $nextIndex
     * @param array<string> $lines
     * @param array<int, int> $lineMap
     * @param array<int, true> $eligible
     * @param bool $retainedMarker
     * @param bool $brokeForParentContent
     * @param bool $lastItemHadBlankAfter
     * @param int|null $unclosedFenceBase
     * @param bool $blankBeforeDirectChildContinuation
     */
    public function __construct(
        /**
         * @readonly
         */
        public int $nextIndex,
        /**
         * @readonly
         */
        public array $lines,
        /**
         * @readonly
         */
        public array $lineMap,
        /**
         * @readonly
         */
        public array $eligible,
        /**
         * @readonly
         */
        public bool $retainedMarker,
        /**
         * @readonly
         */
        public bool $brokeForParentContent,
        /**
         * @readonly
         */
        public bool $lastItemHadBlankAfter,
        /**
         * @readonly
         */
        public ?int $unclosedFenceBase,
        /**
         * @readonly
         */
        public bool $blankBeforeDirectChildContinuation,
    ) {
    }
}
