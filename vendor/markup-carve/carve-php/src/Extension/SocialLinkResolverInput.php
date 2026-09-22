<?php

declare(strict_types=1);

namespace MarkupCarve\Carve\Extension;

final class SocialLinkResolverInput
{
    /**
     * @param string $kind
     * @param string $name
     * @param array<string, mixed> $attributes
     * @param mixed $context
     */
    public function __construct(
        /**
         * @readonly
         */
        public string $kind,
        /**
         * @readonly
         */
        public string $name,
        /**
         * @readonly
         */
        public array $attributes,
        /**
         * @readonly
         */
        public mixed $context = null,
    ) {
    }
}
