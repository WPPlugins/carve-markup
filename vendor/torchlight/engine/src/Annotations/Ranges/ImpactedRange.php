<?php

namespace Torchlight\Engine\Annotations\Ranges;

class ImpactedRange
{
    public function __construct(
        /**
         * @readonly
         */
        public bool $isSingleLine,
        /**
         * @readonly
         */
        public int $startLine,
        /**
         * @readonly
         */
        public int $endLine
    ) {}
}
