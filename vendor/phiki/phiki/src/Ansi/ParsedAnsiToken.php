<?php

namespace Phiki\Ansi;

class ParsedAnsiToken
{
    /**
     * @param  array<string>  $decorations
     */
    public function __construct(
        /**
         * @readonly
         */
        public string $text,
        /**
         * @readonly
         */
        public ?AnsiColor $foreground = null,
        /**
         * @readonly
         */
        public ?AnsiColor $background = null,
        /**
         * @readonly
         */
        public array $decorations = [],
    ) {}

    public function hasDecoration(string $decoration): bool
    {
        return in_array($decoration, $this->decorations, true);
    }
}
