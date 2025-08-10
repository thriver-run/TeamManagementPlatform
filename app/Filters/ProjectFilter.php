<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ProjectFilter
{
    protected Request $request;
    protected Builder $query;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function apply(Builder $query): Builder
    {
        $this->query = $query;

        $this->search();
        $this->sort();

        return $this->query;
    }

    // SEARCH FILTER
    protected function search(): void
    {
        if ($this->request->filled('search')) {
            $searchTerm = $this->request->input('search');

            $this->query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('description', 'LIKE', "%{$searchTerm}%");
            });
        }
    }

    // SORTING
    protected function sort(): void
    {
        $sortField = $this->request->input('sort', 'created_at');
        $sortDirection = $this->request->input('direction', 'desc');

        $allowedSorts = ['created_at', 'name', 'updated_at'];

        if (in_array($sortField, $allowedSorts)) {
            if ($sortField === 'created_at' && $sortDirection === 'desc') {
                $this->query->latest();
            } elseif ($sortField === 'created_at' && $sortDirection === 'asc') {
                $this->query->oldest();
            } else {
                $this->query->orderBy($sortField, $sortDirection);
            }
        } else {
            $this->query->latest();
        }
    }
}
