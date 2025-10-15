<?php

namespace App\ValueObjects;

use Illuminate\Support\Carbon;

class DueWindow
{
    public function __construct(
        public readonly ?Carbon $start,
        public readonly ?Carbon $end
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            isset($data['start']) ? Carbon::parse($data['start']) : null,
            isset($data['end']) ? Carbon::parse($data['end']) : null
        );
    }

    public function toArray(): array
    {
        return [
            'start' => optional($this->start)->toDateString(),
            'end' => optional($this->end)->toDateString(),
        ];
    }
}

