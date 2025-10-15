<?php

namespace App\Casts;

use App\ValueObjects\DueWindow;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class DueWindowCast implements CastsAttributes
{
    public function get($model, string $key, $value, array $attributes): ?DueWindow
    {
        if (! $value) return null;

        return DueWindow::fromArray(json_decode($value, true));
    }

    public function set($model, string $key, $value, array $attributes): ?string
    {
        if (! $value) return null;
        if (! $value instanceof DueWindow) {
                 throw new \InvalidArgumentException('Expected instance of DueWindow.'); }

        return json_encode($value->toArray());
    }


}
