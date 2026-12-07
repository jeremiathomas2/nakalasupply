<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminResourceService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ResourceController extends Controller
{
    public function __construct(private readonly AdminResourceService $resources) {}

    /**
     * Return the schema plus a filtered page of records for one resource.
     */
    public function index(Request $request, string $resource): JsonResponse
    {
        $definition = $this->resources->definition($resource);
        $modelClass = $definition['model'];

        Gate::authorize('viewAny', $modelClass);

        /** @var Model $probe */
        $probe = new $modelClass;
        $user = $request->user();
        $payload = $this->resources->paginate($resource, $request);

        return response()->json([
            'resource' => $this->resources->schema($resource),
            'can' => [
                'create' => (bool) $user?->can('create', $modelClass),
                'update' => (bool) $user?->can('update', $probe),
                'delete' => (bool) $user?->can('delete', $probe),
            ],
            'stats' => $this->resources->stats($resource, $request),
            'rows' => $payload['rows'],
            'meta' => $payload['meta'],
            'generatedAt' => now()->toIso8601String(),
        ]);
    }

    /**
     * Persist a new record for the resource.
     */
    public function store(Request $request, string $resource): JsonResponse
    {
        $definition = $this->resources->definition($resource);

        Gate::authorize('create', $definition['model']);

        $validated = $request->validate($this->resources->rules($resource));

        try {
            $record = $this->resources->save($resource, $validated, null, $request->user());
        } catch (QueryException) {
            return response()->json([
                'message' => 'The record could not be saved because it conflicts with existing data.',
            ], 422);
        }

        return response()->json([
            'message' => 'created',
            'row' => $this->resources->row($resource, $record),
        ], 201);
    }

    /**
     * Return a single record with its editable values.
     */
    public function show(string $resource, int $id): JsonResponse
    {
        $definition = $this->resources->definition($resource);
        $record = $this->findRecord($definition['model'], $id);

        Gate::authorize('view', $record);

        return response()->json([
            'row' => $this->resources->row($resource, $record),
        ]);
    }

    /**
     * Update an existing record.
     */
    public function update(Request $request, string $resource, int $id): JsonResponse
    {
        $definition = $this->resources->definition($resource);
        $record = $this->findRecord($definition['model'], $id);

        Gate::authorize('update', $record);

        $validated = $request->validate($this->resources->rules($resource, $record));

        try {
            $updated = $this->resources->save($resource, $validated, $record, $request->user());
        } catch (QueryException) {
            return response()->json([
                'message' => 'The record could not be saved because it conflicts with existing data.',
            ], 422);
        }

        return response()->json([
            'message' => 'updated',
            'row' => $this->resources->row($resource, $updated),
        ]);
    }

    /**
     * Delete a record.
     */
    public function destroy(string $resource, int $id): JsonResponse
    {
        $definition = $this->resources->definition($resource);
        $record = $this->findRecord($definition['model'], $id);

        Gate::authorize('delete', $record);

        try {
            $this->resources->delete($resource, $record);
        } catch (QueryException) {
            return response()->json([
                'message' => 'This record cannot be deleted because other records still depend on it.',
            ], 409);
        }

        return response()->json(['message' => 'deleted']);
    }

    /**
     * @param  class-string<Model>  $modelClass
     */
    private function findRecord(string $modelClass, int $id): Model
    {
        return $modelClass::query()->findOrFail($id);
    }
}
