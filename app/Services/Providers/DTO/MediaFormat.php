<?php

namespace App\Services\Providers\DTO;

class MediaFormat
{
    public function __construct(
        public readonly string $formatId,
        public readonly string $label,
        public readonly string $container,
        public readonly ?string $resolution,
        public readonly bool $downloadable,
        public readonly ?string $note = null,
    ) {}

    public function toArray(): array
    {
        return [
            'format_id' => $this->formatId,
            'label' => $this->label,
            'container' => $this->container,
            'resolution' => $this->resolution,
            'downloadable' => $this->downloadable,
            'note' => $this->note,
        ];
    }
}
