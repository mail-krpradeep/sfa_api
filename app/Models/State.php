<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class State extends BaseModel {

    protected $fillable = [
        'country_id',
        'zone_id',
        'title',
        'state_id',
    ];

    protected $attributes = [
        'country_id' => 101,
    ];

    protected $casts = [
        'state_id' => 'integer',
        'country_id' => 'integer',
        'zone_id' => 'integer',
        'title' => 'string',
    ];

    public function zone(): BelongsTo {
        return $this->belongsTo(Zone::class)->select(['zone_id', 'title']);
    }

    public static function boot() {
        parent::boot();

        static::saved(function () {
            masterCacheBump('states');
        });

        static::deleted(function () {
            masterCacheBump('states');
        });
    }

    public function scopeFilters($query, $array = null): void {

        if (!$array) $array = request()->all();

        $obj = (object) $array;

        if ($val = optional($obj)->search) {
            $query->where(function ($query) use ($val) {
                $query->orWhere('title', 'like', '%' . $val . '%');
            });
        }

        if ($val = optional($obj)->state_id) {
            $query->where('state_id', $val);
        }

        if ($val = optional($obj)->zone_id) {
            $query->where('zone_id', $val);
        }

        if ($val = optional($obj)->country_id) {
            $query->where('country_id', $val);
        }

        if ($val = optional($obj)->sortBy) {
            $query->orderBy($val, optional($obj)->sortOrder ?? 'asc');
        }

    }

}
