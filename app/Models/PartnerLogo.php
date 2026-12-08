<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerLogo extends Model
{
    protected $guarded = [];

    public function getLogoPathAttribute($value)
    {
        if (is_string($value) && str_contains($value, 'storage-file/')) {
            return preg_replace('#^/?storage-file/#', 'storage/', $value);
        }

        return $value;
    }
}
