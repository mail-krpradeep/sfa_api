<?php

namespace App\Models;

use Illuminate\Support\Str;

class City extends BaseModel
{

    public $timestamps = false;

    protected $fillable = [
        'title',
        'state_id',
        'city_id',
    ];

    protected $casts = [
        'city_id' => 'integer',
        'state_id' => 'integer',
        'title' => 'string',
    ];

    public function state() {
        return $this->belongsTo(State::class, 'state_id', 'state_id');
    }

    public static function boot() {
        parent::boot();

        static::saved(function () {
            masterCacheBump('cities');
        });

        static::deleted(function () {
            masterCacheBump('cities');
        });
    }

    public function scopeFilters($query, $array = null): void
    {

        if (!$array)
            $array = request()->all();

        $obj = (object) $array;

        if ($val = optional($obj)->q) {
            $query->where(function ($query) use ($val) {
                $query->orWhere('cities.title', 'like', '%' . $val . '%');
                $query->orWhere('cities.city_id', 'like', '%' . $val . '%');
            });
        }

        if ($val = optional($obj)->city_id) {
            $query->where('cities.city_id', $val);
        }

        if ($val = optional($obj)->state_id) {
            $query->where('cities.state_id', $val);
        }

        if ($val = optional($obj)->sortBy) {
            if($val == 'page') return;
            if($val == 'state_id') {
                $query->orderBy('states.title', optional($obj)->sortOrder ?? 'asc');
            } else {
                $query->orderBy($val, optional($obj)->sortOrder ?? 'asc');
            }
            
        }

    }

}
