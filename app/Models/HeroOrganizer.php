<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroOrganizer extends Model
{
    protected $guarded = [];

    public function getImagePathAttribute($value)
    {
        if (is_string($value) && str_contains($value, 'storage-file/')) {
            return preg_replace('#^/?storage-file/#', 'storage/', $value);
        }

        return $value;
    }
}
