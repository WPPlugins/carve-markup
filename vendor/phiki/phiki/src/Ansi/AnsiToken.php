<?php

namespace Phiki\Ansi;

use Phiki\Token\Token;

class AnsiToken extends Token
{
    public function __construct(
        string $text,
        int $start,
        int $end,
        /**
         * @readonly
         */
        public ?string $foreground = null,
        /**
         * @readonly
         */
        public ?string $background = null,
        /**
         * @readonly
         */
        public ?string $fontStyle = null,
    ) {
        parent::__construct(['text.ansi'], $text, $start, $end);
    }
}
