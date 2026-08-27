<?php

declare(strict_types=1);

namespace MarkupCarve\Carve\Converter;

final class HtmlImportDiagnostic
{
    public function __construct(
        /**
         * @readonly
         */
        public string $code,
        /**
         * @readonly
         */
        public string $message,
        /**
         * @readonly
         */
        public string $severity,
        /**
         * @readonly
         */
        public ?string $path = null,
    ) {
    }

    /**
     * @return array{code: string, message: string, severity: string, path?: string}
     */
    public function toArray(): array
    {
        $result = [
            'code' => $this->code,
            'message' => $this->message,
            'severity' => $this->severity,
        ];
        if ($this->path !== null) {
            $result['path'] = $this->path;
        }

        return $result;
    }
}
