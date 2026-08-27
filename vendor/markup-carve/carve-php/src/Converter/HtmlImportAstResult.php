<?php

declare(strict_types=1);

namespace MarkupCarve\Carve\Converter;

final class HtmlImportAstResult
{
    /**
     * @param array<string, mixed> $value
     * @param string $mode
     * @param string $adapter
     * @param list<\MarkupCarve\Carve\Converter\HtmlImportDiagnostic> $diagnostics
     */
    public function __construct(
        /**
         * @readonly
         */
        public array $value,
        /**
         * @readonly
         */
        public string $mode,
        /**
         * @readonly
         */
        public string $adapter,
        /**
         * @readonly
         */
        public array $diagnostics,
    ) {
    }

    /**
     * @return array{mode: string, adapter: string, diagnostics: list<array{code: string, message: string, severity: string, path?: string}>}
     */
    public function report(): array
    {
        return [
            'mode' => $this->mode,
            'adapter' => $this->adapter,
            'diagnostics' => array_map(
                static fn (HtmlImportDiagnostic $diagnostic): array => $diagnostic->toArray(),
                $this->diagnostics,
            ),
        ];
    }
}
