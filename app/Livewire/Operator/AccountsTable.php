<?php

namespace App\Livewire\Operator;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class AccountsTable extends Component
{
    use WithPagination;

    public string $perPage = '10';
    public string $search = '';

    /**
     * @return array<string, array<string, mixed>>
     */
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

        $accounts = User::query()
            ->with('roles:id,name')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhereHas('roles', fn ($roleQuery) => $roleQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderBy('id')
            ->paginate($perPage);

        return view('livewire.operator.accounts-table', compact('accounts'));
    }

    private function normalizePerPage(): void
    {
        $allowed = ['10', '20', '50', '100'];
        $this->perPage = in_array($this->perPage, $allowed, true) ? $this->perPage : '10';
    }
}
