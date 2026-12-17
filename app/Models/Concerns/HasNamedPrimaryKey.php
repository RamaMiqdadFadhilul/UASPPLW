<?php

namespace App\Models\Concerns;

/**
 * Keeps legacy Blade/controller reads of $model->id working while the
 * physical database primary key uses an explicit table-specific name.
 */
trait HasNamedPrimaryKey
{
    public function getIdAttribute(): mixed
    {
        return $this->getKey();
    }
}
