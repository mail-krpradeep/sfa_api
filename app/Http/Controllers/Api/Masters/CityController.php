<?php

namespace App\Http\Controllers\Api\Masters;

use App\Http\Controllers\Controller;
use App\Http\Resources\CityResource;
use App\Models\City;

class CityController extends Controller
{

    public function index() {

        $this->authorize('viewAny', City::class);

        $collection = City::filters()
                ->leftJoin('states', 'states.state_id', '=', 'cities.state_id')
                ->select([
                    'cities.*',
                    'states.title as state_title'
                ])
                ->simplePaginate(20);

        return successResponse('', [
            'records' => CityResource::collection($collection)->toArray(request()),
            'currentPage' => (int) secureRequest('page', 1),
            'hasMorePages' => (bool) $collection->hasMorePages(),
        ]);

    }

    public function store()
    {

        $this->authorize('create', City::class);

        $rules = [
            'title' => ['required', 'string', 'max:255', 'unique:cities,title'],
            'city_id' => ['required', 'integer', 'unique:cities,city_id'],
            'state_id' => ['required', 'integer'],
        ];
        if ($error = secureRequestValidate(rules: $rules))
            return errorResponse($error);

        $city = City::create(secureRequestOnly(['title', 'city_id', 'state_id']));
        return successResponse('City created successfully', new CityResource($city));
    }

    public function update()
    {

        if ($error = secureRequestValidate(rules: ['id' => ['required', 'exists:cities,id']])) {
            return errorResponse($error);
        }

        $city = City::find(secureRequest('id'));
        $this->authorize('update', $city);

        $rules = [
            'title' => ['required', 'string', 'max:255', 'unique:cities,title,' . $city->id],
            'city_id' => ['required', 'integer', 'unique:cities,city_id,' . $city->id],
            'state_id' => ['required', 'integer'],
        ];

        if ($error = secureRequestValidate(rules: $rules))
            return errorResponse($error);

        $city->update(secureRequestOnly(['title', 'city_id', 'state_id']));
        return successResponse('City updated successfully', new CityResource($city));
    }

    public function destroy()
    {

        if ($error = secureRequestValidate(rules: ['id' => ['required', 'exists:cities,id']]))
            return errorResponse($error);

        $city = City::find(secureRequest('id'));

        $this->authorize('delete', $city);

        $city->delete();
        return successResponse('City deleted successfully');
    }

    public function show()
    {

        if ($error = secureRequestValidate(rules: ['id' => ['required', 'exists:cities,id']]))
            return errorResponse($error);

        $city = City::find(secureRequest('id'));
        if (!$city) {
            return errorResponse('City not found', [], 404);
        }
        return successResponse('City retrieved successfully', new CityResource($city));
    }

}
