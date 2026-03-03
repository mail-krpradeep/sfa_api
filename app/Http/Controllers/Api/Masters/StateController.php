<?php

namespace App\Http\Controllers\Api\Masters;

use App\Http\Controllers\Controller;
use App\Http\Resources\StateResource;
use App\Models\State;

class StateController extends Controller {

    public function index() {

        $this->authorize('viewAny', State::class);

        $collection = State::filters()->select(['id', 'zone_id', 'state_id', 'title', 'created_at'])
            ->orderBy('title')
            ->simplePaginate(10);

        return successResponse('', [
            'records' => StateResource::collection($collection)->toArray(request()),
            'currentPage' => (int) secureRequest('page', 1),
            'hasMorePages' => (bool) $collection->hasMorePages(),
        ]);
    }

    public function store() {

        $this->authorize('create', State::class);
        request()->merge(['country_id' => 101]);
        $rules = [
            'title' => ['required', 'string', 'max:255', 'unique:states,title'],
            'state_id' => ['required', 'integer', 'unique:states,state_id'],
            'country_id' => ['required', 'integer'],
        ];
        if ($error = secureRequestValidate(rules: $rules)) return errorResponse($error);

        $state = State::create(secureRequestAll());
        return successResponse('State created successfully', new StateResource($state));
    }

    public function update()
    {

        if ($error = secureRequestValidate(rules: ['id' => ['required', 'exists:states,id']])) {
            return errorResponse($error);
        }

        $state = State::find(secureRequest('id'));
        $this->authorize('update', $state);

        $rules = [
            'title' => ['required', 'string', 'max:255', 'unique:states,title,' . $state->id],
            'state_id' => ['required', 'integer', 'unique:states,state_id,' . $state->id],
            'country_id' => ['required', 'integer'],
        ];

        if ($error = secureRequestValidate(rules: $rules))
            return errorResponse($error);

        $state->update(secureRequestOnly(['title', 'state_id', 'country_id']));
        return successResponse('State updated successfully', new StateResource($state));
    }

    public function destroy()
    {

        if ($error = secureRequestValidate(rules: ['id' => ['required', 'exists:states,id']]))
            return errorResponse($error);

        $state = State::find(secureRequest('id'));

        $this->authorize('delete', $state);

        $state->delete();
        return successResponse('State deleted successfully');
    }

    public function show()
    {

        if ($error = secureRequestValidate(rules: ['id' => ['required', 'exists:states,id']]))
            return errorResponse($error);

        $state = State::find(secureRequest('id'));
        if (!$state) {
            return errorResponse('State not found', [], 404);
        }
        return successResponse('State retrieved successfully', new StateResource($state));
    }

}
