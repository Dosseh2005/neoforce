<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['slug', 'name'])]
class Equipment extends Model
{
    protected $table = 'equipment';

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_equipment');
    }
}
