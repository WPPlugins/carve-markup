<?php

namespace Phiki\Ansi;

class NamedAnsiColor extends AnsiColor
{
    public function __construct(
        /**
         * @readonly
         */
        public string $name,
    ) {}

    public function resolve(AnsiPalette $palette): string
    {
        return $palette->get($this->name);
    }
}
