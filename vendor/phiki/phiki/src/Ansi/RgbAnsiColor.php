<?php

namespace Phiki\Ansi;

class RgbAnsiColor extends AnsiColor
{
    public function __construct(
        /**
         * @readonly
         */
        public int $r,
        /**
         * @readonly
         */
        public int $g,
        /**
         * @readonly
         */
        public int $b,
    ) {}

    public function resolve(AnsiPalette $palette): string
    {
        return sprintf('#%02x%02x%02x', $this->r, $this->g, $this->b);
    }
}
