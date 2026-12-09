<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['slug', 'name'])]
class Muscle extends Model
{
    public function exercises(): BelongsToMany
    {
        return $this->belongsToMany(Exercise::class)->withPivot('is_primary');
    }
}
