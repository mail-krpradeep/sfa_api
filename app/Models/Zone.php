<?php

namespace App\Models;

class Zone extends BaseModel {

    protected $fillable = [
        'title',
        'zone_id',
        'tag',
    ];

    protected $casts = [
        'zone_id' => 'integer',
        'title' => 'string',
    ];

    public function scopeFilters($query, $array = null): void {

        if (!$array) $array = request()->all();

        $obj = (object) $array;

        if ($val = optional($obj)->q) {
            $query->where(function ($query) use ($val) {
                $query->orWhere('title', 'like', '%' . $val . '%');
            });
        }

    }

}
