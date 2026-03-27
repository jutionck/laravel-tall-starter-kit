<?php

namespace App\Livewire\Operator;

use App\Models\NavigationMenu;
use Livewire\Component;
use Livewire\WithPagination;

class MenusTable extends Component
{
    use WithPagination;

    public string $perPage = '10';
    public string $search = '';

    protected function queryString(): array
    {
        return [
            'perPage' => ['as' => 'per_page', 'except' => '10'],
            'search' => ['except' => ''],
        ];
    }

    public function mount(): void
    {
        $this->normalizePerPage();
    }

    public function updatedPerPage(): void
    {
        $this->normalizePerPage();
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->search = trim($this->search);
        $this->resetPage();
    }

    public function render()
    {
        $search = trim($this->search);
        $perPage = (int) $this->perPage;

        $menus = NavigationMenu::query()
            ->with('parent')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('route', 'like', "%{$search}%")
                      ->orWhere('permission_name', 'like', "%{$search}%");
            })
            ->orderBy('parent_id')
            ->orderBy('order')
            ->paginate($perPage);

        return view('livewire.operator.menus-table', compact('menus'));
    }

    private function normalizePerPage(): void
    {
        $allowed = ['10', '20', '50', '100', '200'];
        $this->perPage = in_array($this->perPage, $allowed, true) ? $this->perPage : '20';
    }
}
