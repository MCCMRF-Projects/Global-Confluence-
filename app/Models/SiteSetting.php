<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $guarded = [];

    public function getValueAttribute($value)
    {
        if (!is_string($value) || !str_contains($value, 'storage-file')) {
            return $value;
        }

        return str_replace(
            ['storage-file\\/', 'storage-file/'],
            ['storage\\/', 'storage/'],
            $value
        );
    }
}
