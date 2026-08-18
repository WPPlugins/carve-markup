<?php

namespace Phiki\Token;

use Phiki\Theme\TokenSettings;

class HighlightedToken
{
    /**
     * @param  array<string, TokenSettings>  $settings
     */
    public function __construct(
        /**
         * @readonly
         */
        public Token $token,
        /**
         * @readonly
         */
        public array $settings,
    ) {}
}
