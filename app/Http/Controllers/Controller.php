<?php

namespace App\Http\Controllers;

use App\Traits\Response\HasApiResponse;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

abstract class Controller
{
    use HasApiResponse;

    protected array $relations = [];

    protected array $relationAliases = [];

    protected function paginateOrGet($query): LengthAwarePaginator|Collection {
        $page = request()->query('page');
        $perPage = request()->query('per_page', 10); // Default perPage to 10 if not provided

        return $query->when(
            $page,
            fn($q) => $q->paginate($perPage),
            fn($q) => $q->get()
        );
    }

    protected function paginate($query) {
        $perPage = request()->query('per_page', 10);

        return $query->paginate($perPage);
    }

    protected function getRelations(): array {
        // Get the 'relations' query parameter from the request
        $relationsToLoad = request()->query('relations');

        // If the 'relations' parameter is '*' (all relations), return all predefined relations
        if ($relationsToLoad === '*') {
            return $this->relations;
        }


        if ($relationsToLoad) {
            return array_map(
                fn($relation) => $this->relationAliases[$relation] ?? Str::camel($relation),
                explode(',', $relationsToLoad)
            );
        }

        // Return an empty array if no relations are specified
        return [];
    }

}
