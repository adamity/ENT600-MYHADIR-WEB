<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    protected $fillable = ['name'];

    public function pbdRecords(): HasMany
    {
        return $this->hasMany(PbdRecord::class);
    }

    public function teachings(): HasMany
    {
        return $this->hasMany(Teaching::class);
    }
}
