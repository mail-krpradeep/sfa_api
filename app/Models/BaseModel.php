<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BaseModel extends Model {

    public function scopeFilters($query, $array = null): void {

        if (!$array) $array = request()->input();

        $object = (object)$array;

    }

}
