<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminResourceService
{
    /** @var list<int> Allowed page sizes. */
    private const PER_PAGE = [10, 25, 50, 100];

    /** @var list<string> Special field types that map to relations. */
    private const RELATION_TYPES = ['belongsTo', 'belongsToMany', 'roles'];

    /**
     * Return every registered resource definition keyed by resource name.
     *
     * @return array<string, array<string, mixed>>
     */
    public function all(): array
    {
        return config('admin_resources.resources', []);
    }

    /**
     * Resolve a single resource definition, aborting when it is unknown.
     *
     * @return array<string, mixed>
     */
    public function definition(string $key): array
    {
        $definitions = $this->all();

        abort_unless(isset($definitions[$key]), 404);

        return ['key' => $key] + $definitions[$key];
    }

    /**
     * Group the resources the user may read by admin module.
     *
     * @return array<string, list<array{key: string, label: string, singular: string}>>
     */
    public function modulesFor(?Model $user): array
    {
        $modules = [];

        foreach ($this->all() as $key => $definition) {
            if ($user && ! $user->can('viewAny', $definition['model'])) {
                continue;
            }

            $labels = [
                'key' => $key,
                'label' => $definition['label'],
                'singular' => $definition['singular'],
            ];

            foreach ((array) ($definition['modules'] ?? $definition['module']) as $module) {
                $modules[$module][] = $labels;
            }
        }

        return $modules;
    }

    /**
     * Build the schema payload consumed by the SPA table and form.
     *
     * @return array<string, mixed>
     */
    public function schema(string $key): array
    {
        $definition = $this->definition($key);

        $fields = [];
        foreach ($definition['fields'] as $name => $field) {
            $fields[] = [
                'key' => $name,
                'label' => $field['label'],
                'type' => $field['type'],
                'nullable' => $this->isNullable($field),
                'column' => in_array($name, $definition['columns'], true),
                'options' => $this->fieldOptions($field),
                'help' => $field['help'] ?? null,
                'required' => ! ($field['default_current_user'] ?? false)
                    && in_array('required', $field['rules'] ?? [], true),
                'requiredOnCreate' => (bool) ($field['required_on_create'] ?? false),
            ];
        }

        foreach ($definition['columns'] as $column) {
            if (isset($definition['fields'][$column])) {
                continue;
            }

            $fields[] = [
                'key' => $column,
                'label' => Str::headline($column),
                'type' => str_ends_with($column, '_at') ? 'datetime' : ($column === 'id' ? 'number' : 'text'),
                'nullable' => true,
                'column' => true,
                'options' => [],
                'help' => null,
                'required' => false,
            ];
        }

        return [
            'key' => $key,
            'label' => $definition['label'],
            'singular' => $definition['singular'],
            'title' => $definition['title'],
            'fields' => $fields,
            'columns' => $definition['columns'],
            'sort' => $definition['sort'],
            'filters' => $this->filterDefinitions($definition, true),
        ];
    }

    /**
     * Return the advanced filter definitions for a resource.
     *
     * @return list<array<string, mixed>>
     */
    public function filters(string $key): array
    {
        return $this->filterDefinitions($this->definition($key), true);
    }

    /**
     * Compute the summary cards shown above a resource table.
     *
     * @return list<array{key: string, label: string, value: int|float, format: string}>
     */
    public function stats(string $key, Request $request): array
    {
        $definition = $this->definition($key);
        $cards = [];

        foreach ($this->statDefinitions($definition) as $stat) {
            $query = $this->applyStatFilters($this->baseQuery($definition, $request), $stat);

            $value = match ($stat['type']) {
                'sum' => (float) $query->sum($stat['field']),
                'avg' => (float) $query->avg($stat['field']),
                'distinct' => (int) $query->distinct()->count($stat['field']),
                default => $query->count(),
            };

            $cards[] = [
                'key' => $stat['key'],
                'label' => $stat['label'],
                'value' => $value,
                'format' => $stat['format'] ?? 'number',
            ];
        }

        return $cards;
    }

    /**
     * Build the validation rules for a create or update request.
     *
     * @return array<string, mixed>
     */
    public function rules(string $key, ?Model $record = null): array
    {
        $rules = [];
        $definition = $this->definition($key);

        /** @var Model $model */
        $model = new $definition['model'];
        $table = $model->getTable();

        foreach ($definition['fields'] as $name => $field) {
            $fieldRules = $this->fieldRules($name, $field, $record, $table);

            if ($fieldRules !== []) {
                $rules[$name] = $fieldRules;
            }

            if (in_array($field['type'], ['belongsToMany', 'roles'], true)) {
                $itemRules = ['integer'];

                if (! empty($field['model'])) {
                    $related = new $field['model'];
                    $itemRules[] = Rule::exists($related->getTable(), $related->getKeyName());
                }

                $rules[$name.'.*'] = $itemRules;
            }
        }

        return $rules;
    }

    /**
     * Return a paginated, searchable and sortable result set for the SPA.
     *
     * @return array{rows: list<array<string, mixed>>, meta: array<string, int>}
     */
    public function paginate(string $key, Request $request): array
    {
        $definition = $this->definition($key);
        $modelClass = $definition['model'];

        /** @var Model $model */
        $model = new $modelClass;
        $query = $this->baseQuery($definition, $request);

        $relations = $this->relationsFor($definition);
        if ($relations !== []) {
            $query->with($relations);
        }

        $sort = (string) $request->query('sort', $definition['default_sort'][0]);
        $direction = strtolower((string) $request->query('dir', $definition['default_sort'][1])) === 'asc' ? 'asc' : 'desc';
        if (! in_array($sort, $definition['sort'], true)) {
            [$sort, $direction] = $definition['default_sort'];
        }

        $query->orderBy($sort, $direction)->orderBy($model->getKeyName(), 'desc');

        $per = (int) $request->query('per', 25);
        if (! in_array($per, self::PER_PAGE, true)) {
            $per = 25;
        }

        $page = max(1, (int) $request->query('page', 1));
        $paginator = $query->paginate($per, ['*'], 'page', $page);

        $rows = [];
        foreach ($paginator->items() as $row) {
            $rows[] = $this->serialize($definition, $row);
        }

        return [
            'rows' => $rows,
            'meta' => [
                'total' => $paginator->total(),
                'page' => $paginator->currentPage(),
                'per' => $paginator->perPage(),
                'lastPage' => max(1, $paginator->lastPage()),
            ],
        ];
    }

    /**
     * Build the base query shared by pagination and summary cards.
     *
     * @param  array<string, mixed>  $definition
     */
    private function baseQuery(array $definition, Request $request): Builder
    {
        $modelClass = $definition['model'];

        /** @var Model $model */
        $model = new $modelClass;
        $query = $model->newQuery();

        $term = trim((string) $request->query('q', ''));
        if ($term !== '' && ! empty($definition['search'])) {
            $query->where(function ($builder) use ($definition, $term): void {
                foreach ($definition['search'] as $index => $column) {
                    $method = $index === 0 ? 'where' : 'orWhere';
                    $builder->{$method}($column, 'like', '%'.$term.'%');
                }
            });
        }

        $filters = $request->input('filters', []);
        $this->applyFilters($query, $definition, is_array($filters) ? $filters : []);

        return $query;
    }

    /**
     * Derive advanced filter controls from the resource field schema.
     *
     * @param  array<string, mixed>  $definition
     * @return list<array<string, mixed>>
     */
    private function filterDefinitions(array $definition, bool $withOptions = false): array
    {
        $filters = [];
        $selects = 0;
        $booleans = 0;
        $relations = 0;
        $money = $this->preferredMoneyField($definition);

        foreach ($definition['fields'] as $name => $field) {
            $type = $field['type'] ?? 'text';

            if ($type === 'select' && $selects < 4) {
                $filters[] = [
                    'key' => $name,
                    'label' => $field['label'],
                    'type' => 'select',
                    'options' => collect($field['options'] ?? [])
                        ->map(fn (string $label, string $value): array => ['value' => $value, 'label' => $label])
                        ->values()
                        ->all(),
                ];
                $selects++;
            } elseif ($type === 'boolean' && $booleans < 3) {
                $filters[] = [
                    'key' => $name,
                    'label' => $field['label'],
                    'type' => 'boolean',
                ];
                $booleans++;
            } elseif ($type === 'belongsTo' && $relations < 1 && ! empty($field['model'])) {
                $filters[] = [
                    'key' => $name,
                    'label' => $field['label'],
                    'type' => 'belongsTo',
                    'options' => $withOptions ? $this->fieldOptions($field) : [],
                ];
                $relations++;
            }

            if ($money === $name) {
                $filters[] = [
                    'key' => $name,
                    'label' => $field['label'],
                    'type' => 'number_range',
                ];
            }
        }

        /** @var Model $model */
        $model = new $definition['model'];
        if ($model->usesTimestamps()) {
            $filters[] = [
                'key' => 'created_at',
                'label' => 'Created',
                'type' => 'date_range',
            ];
        }

        return $filters;
    }

    /**
     * Apply whitelisted advanced filters to a query.
     *
     * @param  array<string, mixed>  $definition
     * @param  array<string, mixed>  $filters
     */
    private function applyFilters(Builder $query, array $definition, array $filters): void
    {
        if ($filters === []) {
            return;
        }

        foreach ($this->filterDefinitions($definition) as $filter) {
            $key = $filter['key'];
            if (! array_key_exists($key, $filters)) {
                continue;
            }

            $value = $filters[$key];

            if ($filter['type'] === 'date_range') {
                if (! is_array($value)) {
                    continue;
                }

                $from = $this->dateFilterValue($value['from'] ?? null);
                $to = $this->dateFilterValue($value['to'] ?? null);
                if ($from !== null) {
                    $query->whereDate($key, '>=', $from);
                }
                if ($to !== null) {
                    $query->whereDate($key, '<=', $to);
                }

                continue;
            }

            if ($filter['type'] === 'number_range') {
                if (! is_array($value)) {
                    continue;
                }

                $min = $value['min'] ?? null;
                $max = $value['max'] ?? null;
                if (is_numeric($min)) {
                    $query->where($key, '>=', $min);
                }
                if (is_numeric($max)) {
                    $query->where($key, '<=', $max);
                }

                continue;
            }

            if (! is_scalar($value) || $value === '') {
                continue;
            }

            if ($filter['type'] === 'boolean') {
                if (in_array($value, [1, '1', true], true)) {
                    $query->where($key, true);
                } elseif (in_array($value, [0, '0', false], true)) {
                    $query->where($key, false);
                }
            } elseif ($filter['type'] === 'belongsTo') {
                if (ctype_digit((string) $value)) {
                    $query->where($key, (int) $value);
                }
            } else {
                $query->where($key, (string) $value);
            }
        }
    }

    /**
     * Validate a date range input so malformed values cannot break the query.
     */
    private function dateFilterValue(mixed $value): ?string
    {
        if (! is_string($value) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }

        return $value;
    }

    /**
     * Pick the most meaningful monetary field for range filtering and totals.
     *
     * @param  array<string, mixed>  $definition
     */
    private function preferredMoneyField(array $definition): ?string
    {
        $priority = ['grand_total', 'amount', 'line_total', 'subtotal', 'total', 'price', 'sale_price', 'unit_price', 'value', 'unit_cost', 'cost_price'];
        $best = null;
        $bestRank = PHP_INT_MAX;

        foreach ($definition['fields'] as $name => $field) {
            if (($field['type'] ?? null) !== 'money') {
                continue;
            }

            $rank = array_search($name, $priority, true);
            $rank = $rank === false ? PHP_INT_MAX : $rank;

            if ($rank < $bestRank) {
                $best = $name;
                $bestRank = $rank;
            }
        }

        return $best;
    }

    /**
     * Resolve the summary cards for a resource.
     *
     * @param  array<string, mixed>  $definition
     * @return list<array<string, mixed>>
     */
    private function statDefinitions(array $definition): array
    {
        $configured = config('admin_resources.stats.'.$definition['key']);

        if (is_array($configured) && $configured !== []) {
            $stats = [];

            foreach ($configured as $index => $stat) {
                if (! is_array($stat)) {
                    continue;
                }

                $stats[] = ['key' => $stat['key'] ?? 'stat_'.$index] + $stat;
            }

            return $stats;
        }

        $stats = [[
            'key' => 'total',
            'label' => $definition['label'],
            'type' => 'count',
            'format' => 'number',
        ]];

        /** @var Model $model */
        $model = new $definition['model'];
        if ($model->usesTimestamps()) {
            $stats[] = [
                'key' => 'month',
                'label' => 'This month',
                'type' => 'count',
                'field' => 'created_at',
                'period' => 'month',
                'format' => 'number',
            ];
        }

        $money = $this->preferredMoneyField($definition);
        if ($money !== null) {
            $stats[] = [
                'key' => 'sum',
                'label' => 'Total '.$definition['fields'][$money]['label'],
                'type' => 'sum',
                'field' => $money,
                'format' => 'money',
            ];
        }

        foreach ($definition['fields'] as $name => $field) {
            if (($field['type'] ?? null) === 'boolean') {
                $stats[] = [
                    'key' => $name,
                    'label' => $field['label'],
                    'type' => 'count',
                    'field' => $name,
                    'value' => true,
                    'format' => 'number',
                ];

                break;
            }
        }

        return $stats;
    }

    /**
     * Apply the where clauses attached to a summary card.
     *
     * @param  array<string, mixed>  $stat
     */
    private function applyStatFilters(Builder $query, array $stat): Builder
    {
        if (! empty($stat['field'])) {
            if (array_key_exists('value', $stat)) {
                $query->where($stat['field'], $stat['value']);
            }

            if (isset($stat['period'])) {
                $start = match ($stat['period']) {
                    'today' => now()->startOfDay(),
                    'week' => now()->startOfWeek(),
                    default => now()->startOfMonth(),
                };

                $query->where($stat['field'], '>=', $start);
            }
        }

        foreach ((array) ($stat['where'] ?? []) as $column => $value) {
            $query->where($column, $value);
        }

        return $query;
    }

    /**
     * Populate and persist a model from validated input.
     *
     * @param  array<string, mixed>  $validated
     */
    public function save(string $key, array $validated, ?Model $record = null, ?Model $user = null): Model
    {
        $definition = $this->definition($key);
        $modelClass = $definition['model'];

        /** @var Model $model */
        $model = $record ?? new $modelClass;

        $attributes = [];
        $pivotValues = [];
        $roleValues = null;

        foreach ($definition['fields'] as $name => $field) {
            if (! array_key_exists($name, $validated)) {
                continue;
            }

            $value = $validated[$name];

            if ($field['type'] === 'belongsToMany') {
                $pivotValues[$field['relation']] = array_map('intval', (array) $value);

                continue;
            }

            if ($field['type'] === 'roles') {
                $roleValues = array_map('intval', (array) $value);

                continue;
            }

            if ($field['type'] === 'password') {
                if (is_string($value) && $value !== '') {
                    $attributes[$name] = Hash::make($value);
                }

                continue;
            }

            if ($field['type'] === 'json') {
                $attributes[$name] = $this->normalizeJson($value, $name);

                continue;
            }

            if ($field['type'] === 'boolean') {
                $attributes[$name] = (bool) $value;

                continue;
            }

            $attributes[$name] = $value === '' ? null : $value;
        }

        foreach ($definition['fields'] as $name => $field) {
            if (($field['default_current_user'] ?? false) && $record === null && empty($attributes[$name])) {
                $attributes[$name] = $user?->getKey();
            }
        }

        $model->fill($attributes)->save();

        foreach ($pivotValues as $relation => $ids) {
            $model->{$relation}()->sync($ids);
        }

        if ($roleValues !== null) {
            $model->syncRoles($roleValues);
        }

        return $model->refresh()->load($this->relationsFor($definition));
    }

    /**
     * Build a single serialized row for a saved record.
     *
     * @return array<string, mixed>
     */
    public function row(string $key, Model $record): array
    {
        $definition = $this->definition($key);
        $record->load($this->relationsFor($definition));

        return $this->serialize($definition, $record);
    }

    /**
     * Remove a record from storage.
     */
    public function delete(string $key, Model $record): void
    {
        $record->delete();
    }

    /**
     * Collect every relation that must be eager loaded for a definition.
     *
     * @param  array<string, mixed>  $definition
     * @return list<string>
     */
    private function relationsFor(array $definition): array
    {
        $relations = $definition['with'] ?? [];

        foreach ($definition['fields'] as $name => $field) {
            $type = $field['type'] ?? null;

            if ($type === 'belongsToMany' && isset($field['relation'])) {
                $relations[] = $field['relation'];
            } elseif ($type === 'belongsTo') {
                $relations[] = $field['relation'] ?? $this->guessRelationName($name);
            } elseif ($type === 'roles') {
                $relations[] = 'roles';
            }
        }

        return array_values(array_unique($relations));
    }

    /**
     * Serialize a model into the value bag expected by the SPA.
     *
     * @param  array<string, mixed>  $definition
     * @return array<string, mixed>
     */
    private function serialize(array $definition, Model $model): array
    {
        $values = [];
        $labels = [];

        foreach ($definition['fields'] as $name => $field) {
            $type = $field['type'];

            if ($type === 'password') {
                continue;
            }

            if ($type === 'belongsToMany' || $type === 'roles') {
                $relation = $type === 'roles' ? 'roles' : $field['relation'];
                $values[$name] = $model->relationLoaded($relation)
                    ? $model->{$relation}->pluck('id')->all()
                    : [];

                continue;
            }

            if ($type === 'belongsTo') {
                $values[$name] = $model->getAttribute($name);
                $relationName = $field['relation'] ?? $this->guessRelationName($name);
                $relation = $model->getRelationValue($relationName);
                if ($relation instanceof Model) {
                    $labelColumn = $field['label_column'] ?? 'name';
                    $labels[$name] = $relation->getAttribute($labelColumn);
                }

                continue;
            }

            $value = $model->getAttribute($name);

            if ($type === 'date') {
                $values[$name] = $value ? Carbon::parse($value)->format('Y-m-d') : null;
            } elseif ($type === 'datetime') {
                $values[$name] = $value ? Carbon::parse($value)->format('Y-m-d\TH:i') : null;
            } elseif ($type === 'boolean') {
                $values[$name] = (int) (bool) $value;
            } else {
                $values[$name] = $value;
            }
        }

        foreach ($definition['columns'] as $column) {
            if (array_key_exists($column, $values)) {
                continue;
            }

            $value = $model->getAttribute($column);
            $values[$column] = $value instanceof \DateTimeInterface
                ? $value->format('Y-m-d\TH:i')
                : $value;
        }

        return [
            'id' => $model->getKey(),
            'values' => $values,
            'labels' => $labels,
        ];
    }

    /**
     * Derive the relation name from a conventional foreign key.
     */
    private function guessRelationName(string $foreignKey): string
    {
        return str_ends_with($foreignKey, '_id')
            ? Str::camel(substr($foreignKey, 0, -3))
            : Str::camel($foreignKey);
    }

    /**
     * @param  array<string, mixed>  $field
     * @return list<mixed>
     */
    private function fieldRules(string $name, array $field, ?Model $record, string $table): array
    {
        $type = $field['type'];
        $configured = $field['rules'] ?? [];
        $required = ! ($field['default_current_user'] ?? false)
            && (in_array('required', $configured, true)
                || (($field['required_on_create'] ?? false) && $record === null));
        $isRelation = in_array($type, self::RELATION_TYPES, true);

        $rules = match ($type) {
            'number' => ['integer'],
            'decimal', 'money' => ['numeric'],
            'boolean' => ['boolean'],
            'email' => ['email'],
            'url' => ['url', 'max:255'],
            'date', 'datetime' => ['date'],
            'textarea', 'text', 'password', 'json' => ['string'],
            default => [],
        };

        if ($type === 'select') {
            $rules[] = Rule::in(array_keys($field['options'] ?? []));
        }

        if ($isRelation) {
            if ($field['type'] === 'belongsTo') {
                $related = $field['model'];
                $instance = new $related;
                $rules = array_merge(
                    ['integer'],
                    [Rule::exists($instance->getTable(), $instance->getKeyName())],
                );
            } else {
                $rules = ['array'];
            }
        }

        // Text inputs default to a sensible maximum length when none is given.
        if (in_array($type, ['text', 'email'], true) && ! $this->hasRule($configured, 'max:')) {
            $rules[] = 'max:255';
        }

        if (($field['default_current_user'] ?? false) && $record === null) {
            $configured = array_values(array_filter($configured, fn (mixed $rule): bool => $rule !== 'required'));
        }

        $rules = array_merge($rules, $configured);

        if ($type === 'password') {
            $rules = array_merge($record === null ? ['required'] : ['nullable'], ['string', 'min:8']);
        }

        if (! $required) {
            array_unshift($rules, 'nullable');
        }

        if ($field['unique'] ?? false) {
            $rules[] = Rule::unique($table, $name)->ignore($record?->getKey());
        }

        return $rules;
    }

    /**
     * @param  list<mixed>  $rules
     */
    private function hasRule(array $rules, string $prefix): bool
    {
        foreach ($rules as $rule) {
            if (is_string($rule) && str_starts_with($rule, $prefix)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  array<string, mixed>  $field
     */
    private function isNullable(array $field): bool
    {
        return (bool) ($field['nullable'] ?? ! in_array('required', $field['rules'] ?? [], true));
    }

    /**
     * Resolve select / relation option lists for a field.
     *
     * @param  array<string, mixed>  $field
     * @return list<array{value: mixed, label: string}>
     */
    private function fieldOptions(array $field): array
    {
        if ($field['type'] === 'select') {
            return collect($field['options'] ?? [])
                ->map(fn (string $label, string $value): array => ['value' => $value, 'label' => $label])
                ->values()
                ->all();
        }

        if (! in_array($field['type'], self::RELATION_TYPES, true) || empty($field['model'])) {
            return [];
        }

        $related = $field['model'];
        /** @var Model $instance */
        $instance = new $related;
        $labelColumn = $field['label_column'] ?? 'name';
        $keyName = $instance->getKeyName();

        return $instance->newQuery()
            ->orderBy($labelColumn)
            ->limit(500)
            ->get([$keyName, $labelColumn])
            ->map(fn (Model $model): array => [
                'value' => $model->getKey(),
                'label' => (string) $model->getAttribute($labelColumn),
            ])
            ->values()
            ->all();
    }

    /**
     * Decode a JSON field value, raising a validation error when malformed.
     */
    private function normalizeJson(mixed $value, string $field): mixed
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw ValidationException::withMessages([
                    $field => 'The '.$field.' field must contain valid JSON.',
                ]);
            }

            return $decoded;
        }

        return $value;
    }
}
