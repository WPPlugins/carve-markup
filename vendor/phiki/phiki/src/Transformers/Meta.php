<?php

namespace Phiki\Transformers;

class Meta
{
    public function __construct(
        /**
         * @readonly
         */
        public ?string $markdownInfo = null,
    ) {}
}
