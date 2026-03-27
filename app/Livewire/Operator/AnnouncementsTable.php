<?php

namespace App\Livewire\Operator;

use App\Models\Announcement;
use Livewire\Component;
use Livewire\WithPagination;

class AnnouncementsTable extends Component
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
        $perPage = (int) $this->perPage;
        $search = trim($this->search);

        $announcements = Announcement::query()
            ->with('author:id,name')
            ->withCount('attachments')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%")
                        ->orWhere('letter_number', 'like', "%{$search}%")
                        ->orWhere('type', 'like', "%{$search}%")
                        ->orWhereHas('author', fn ($authorQuery) => $authorQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest('id')
            ->paginate($perPage);

        return view('livewire.operator.announcements-table', compact('announcements'));
    }

    private function normalizePerPage(): void
    {
        $allowed = ['10', '20', '50', '100'];
        $this->perPage = in_array($this->perPage, $allowed, true) ? $this->perPage : '10';
    }
}
