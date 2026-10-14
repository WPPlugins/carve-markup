<?php

declare(strict_types=1);

namespace MarkupCarve\Carve\Converter;

final class DjotNoteContext
{
    public ?int $fenceColumn = null;

    /**
     * @var list<string>
     */
    public array $pendingAttributes = [];

    public string $pendingPrefix = '  ';

    public string $pendingParentPrefix = '';

    /**
     * @param int $depth
     * @param int $column
     * @param list<string> $parentOut
     * @param list<\MarkupCarve\Carve\Converter\DjotListContext> $parentLists
     * @param list<array{width: int, prefix: string, invalid: bool, depth: int, start: int, itemColumn?: int}> $parentDivs
     * @param \MarkupCarve\Carve\Converter\DjotListContext|null $parentEmbedded
     * @param string $parentBoundary
     * @param int $parentDepth
     * @param array{depth: int, column: int, content: int}|null $parentOpaque
     * @param int|null $placement
     * @param \MarkupCarve\Carve\Converter\DjotEmbeddedListStack $parentEmbeddedOwners
     * @param int $parentDefinition
     */
    public function __construct(
        /**
         * @readonly
         */
        public int $depth,
        /**
         * @readonly
         */
        public int $column,
        /**
         * @readonly
         */
        public array $parentOut,
        /**
         * @readonly
         */
        public array $parentLists,
        /**
         * @readonly
         */
        public array $parentDivs,
        /**
         * @readonly
         */
        public int $parentDepth,
        /**
         * @readonly
         */
        public string $parentBoundary,
        /**
         * @readonly
         */
        public ?DjotListContext $parentEmbedded,
        /**
         * @readonly
         */
        public ?array $parentOpaque,
        /**
         * @readonly
         */
        public int $parentDefinition,
        /**
         * @readonly
         */
        public ?int $placement,
        /**
         * @readonly
         */
        public DjotEmbeddedListStack $parentEmbeddedOwners,
    ) {
    }
}
