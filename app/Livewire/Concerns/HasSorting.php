<?php

namespace App\Livewire\Concerns;

use Livewire\Attributes\Url;

trait HasSorting
{
    #[Url(as: 'sort', history: true)]
    public string $sortBy = '';

    #[Url(as: 'dir', history: true)]
    public string $sortDir = 'asc';

    public function sort(string $column): void
    {
        if ($this->sortBy === $column) {
            $this->sortDir = $this->sortDir === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDir = 'asc';
        }

        $this->resetPage();
    }

    public function applySorting($query, string $defaultColumn = 'created_at', string $defaultDir = 'desc')
    {
        $column = $this->sortBy ?: $defaultColumn;
        $dir    = in_array($this->sortDir, ['asc', 'desc']) ? $this->sortDir : $defaultDir;

        return $query->orderBy($column, $dir);
    }
}
