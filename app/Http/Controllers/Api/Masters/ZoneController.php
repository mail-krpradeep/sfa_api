<?php

namespace App\Http\Controllers\Api\Masters;

use App\Http\Controllers\Controller;
use App\Http\Resources\ZoneResource;
use App\Models\Zone;
use Illuminate\Support\Str;

class ZoneController extends Controller {

    public function index() {

        $this->authorize('viewAny', Zone::class);

        $collection = Zone::filters()->select(['id', 'zone_id', 'title', 'created_at'])->latest()->simplePaginate(20);

        return successResponse('', [
            'records' => ZoneResource::collection($collection)->toArray(request()),
            'currentPage' => (int) secureRequest('page', 1),
            'hasMorePages' => (bool) $collection->hasMorePages(),
        ]);
    }

    public function store() {

        $this->authorize('create', Zone::class);

        $rules = [
            'title' => ['required', 'string', 'max:255', 'unique:zones,title'],
            'zone_id' => ['required', 'integer'],
        ];
        if ($error = secureRequestValidate(rules: $rules)) return errorResponse($error);

        $array = array_merge(secureRequestOnly(['title', 'zone_id']), ['tag' => Str::slug(secureRequest('title'))]);
        $zone = Zone::create($array);
        return successResponse('Zone created successfully', new ZoneResource($zone));
    }

    public function update() {

        if ($error = secureRequestValidate(rules: ['id' => ['required', 'exists:zones,id']])) {
            return errorResponse($error);
        }

        $zone = Zone::find(secureRequest('id'));
        $this->authorize('update', $zone);

        $rules = [
            'title' => ['required', 'string', 'max:255', 'unique:zones,title,' . $zone->id],
            'zone_id' => ['required', 'integer'],
        ];

        if ($error = secureRequestValidate(rules: $rules)) return errorResponse($error);

        $zone->update(secureRequestOnly(['title', 'zone_id']));
        return successResponse('Zone updated successfully', new ZoneResource($zone));
    }

    public function destroy() {

        if ($error = secureRequestValidate(rules: ['id' => ['required', 'exists:zones,id']]))
            return errorResponse($error);

        $zone = Zone::find(secureRequest('id'));

        $this->authorize('delete', $zone);

        $zone->delete();
        return successResponse('Zone deleted successfully');
    }

    public function search() {

        $this->authorize('viewAny', Zone::class);

        $q = trim((string) secureRequest('search', ''));
        $payload = masterCacheRemember('zones', ['q' => $q], function () use ($q) {

            $collection = Zone::filters(['q' => $q,])->select([ 'zone_id', 'title'])->orderBy('title')->get();
            $records = [];
            foreach ($collection as $zone) {
                $records[] = [
                    'label' => (string) $zone->title,
                    'value' => (string) $zone->zone_id,
                ];
            }
            return $records;
        });

        return successResponse('', $payload);
    }

}
