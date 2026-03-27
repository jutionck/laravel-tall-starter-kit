<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    private const TYPE_OPTIONS = [
        'PENGUMUMAN' => 'Pengumuman',
        'UNDANGAN' => 'Undangan',
    ];

    public function index(Request $request): View
    {
        return view('operator.announcements.index');
    }

    public function create(): View
    {
        return view('operator.announcements.create', $this->getFormOptions());
    }

    public function show(Announcement $pengumuman_terkini): View
    {
        $pengumuman_terkini->load([
            'author:id,name',
            'attachments' => fn ($query) => $query->latest('id'),
        ]);

        return view('operator.announcements.show', [
            'announcement' => $pengumuman_terkini,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Announcement::create($this->validatePayload($request));

        return redirect()
            ->route('operator.announcements.index')
            ->with('success', 'Data pengumuman berhasil ditambahkan.');
    }

    public function edit(Announcement $pengumuman_terkini): View
    {
        return view('operator.announcements.edit', array_merge(
            ['announcement' => $pengumuman_terkini],
            $this->getFormOptions($pengumuman_terkini)
        ));
    }

    public function update(Request $request, Announcement $pengumuman_terkini): RedirectResponse
    {
        $pengumuman_terkini->update($this->validatePayload($request, $pengumuman_terkini));

        return redirect()
            ->route('operator.announcements.index')
            ->with('success', 'Data pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $pengumuman_terkini): RedirectResponse
    {
        try {
            $pengumuman_terkini->delete();
        } catch (QueryException) {
            return redirect()
                ->route('operator.announcements.index')
                ->with('error', 'Pengumuman tidak dapat dihapus karena masih digunakan.');
        }

        return redirect()
            ->route('operator.announcements.index')
            ->with('success', 'Data pengumuman berhasil dihapus.');
    }

    private function validatePayload(Request $request, ?Announcement $announcement = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'type' => ['required', 'string', Rule::in(array_keys(self::TYPE_OPTIONS))],
            'letter_number' => ['required', 'string', 'max:100'],
            'created_date' => ['required', 'date_format:d/m/Y'],
            'publish_date' => ['required', 'date_format:d/m/Y'],
            'author_id' => ['required', 'integer', Rule::exists('users', 'id')],
            'is_active' => ['required', 'boolean'],
        ]);

        $createdDate = Carbon::createFromFormat('d/m/Y', $validated['created_date'])->startOfDay();
        $publishDate = Carbon::createFromFormat('d/m/Y', $validated['publish_date'])->startOfDay();

        return [
            'title' => trim($validated['title']),
            'content' => trim($validated['content']),
            'type' => trim($validated['type']),
            'letter_number' => trim($validated['letter_number']),
            'created_date' => $createdDate->toDateString(),
            'publish_date' => $publishDate->toDateString(),
            'author_id' => $announcement?->author_id ?? (int) $validated['author_id'],
            'is_active' => filter_var($validated['is_active'], FILTER_VALIDATE_BOOLEAN),
        ];
    }

    private function getFormOptions(?Announcement $announcement = null): array
    {
        $typeOptions = collect(self::TYPE_OPTIONS)
            ->map(fn(string $label, string $value) => ['value' => $value, 'label' => $label])
            ->values()
            ->all();

        $authorId = (int) ($announcement?->author_id ?? Auth::id());
        $authorName = (string) ($announcement?->author?->name ?? Auth::user()?->name ?? '-');

        return compact('typeOptions', 'authorId', 'authorName');
    }
}
