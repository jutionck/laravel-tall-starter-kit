<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\AnnouncementAttachment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AnnouncementAttachmentController extends Controller
{
    public function index(Announcement $pengumuman_terkini): View
    {
        $attachments = $pengumuman_terkini->attachments()
            ->latest('id')
            ->get();

        return view('operator.announcements.attachments.index', [
            'announcement' => $pengumuman_terkini,
            'attachments' => $attachments,
        ]);
    }

    public function store(Request $request, Announcement $pengumuman_terkini): RedirectResponse
    {
        $validated = $this->validatePayload($request, true);

        $file = $request->file('document');
        $path = $file->store('announcements/' . $pengumuman_terkini->id, config('filesystems.default'));

        $pengumuman_terkini->attachments()->create([
            'name' => trim($validated['name']),
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
            'is_active' => filter_var($validated['is_active'], FILTER_VALIDATE_BOOLEAN),
        ]);

        return redirect()
            ->route('operator.announcements.attachments.index', $pengumuman_terkini)
            ->with('success', 'Lampiran berhasil ditambahkan.');
    }

    public function edit(Announcement $pengumuman_terkini, AnnouncementAttachment $attachment): View
    {
        abort_unless($attachment->announcement_id === $pengumuman_terkini->id, 404);

        return view('operator.announcements.attachments.edit', [
            'announcement' => $pengumuman_terkini,
            'attachment' => $attachment,
        ]);
    }

    public function update(Request $request, Announcement $pengumuman_terkini, AnnouncementAttachment $attachment): RedirectResponse
    {
        abort_unless($attachment->announcement_id === $pengumuman_terkini->id, 404);

        $validated = $this->validatePayload($request, false);

        $payload = [
            'name' => trim($validated['name']),
            'is_active' => filter_var($validated['is_active'], FILTER_VALIDATE_BOOLEAN),
        ];

        if ($request->hasFile('document')) {
            if (Storage::disk(config('filesystems.default'))->exists($attachment->file_path)) {
                Storage::disk(config('filesystems.default'))->delete($attachment->file_path);
            }

            $file = $request->file('document');
            $payload['file_path'] = $file->store('announcements/' . $pengumuman_terkini->id, config('filesystems.default'));
            $payload['file_name'] = $file->getClientOriginalName();
        }

        $attachment->update($payload);

        return redirect()
            ->route('operator.announcements.attachments.index', $pengumuman_terkini)
            ->with('success', 'Lampiran berhasil diperbarui.');
    }

    public function download(Announcement $pengumuman_terkini, AnnouncementAttachment $attachment): StreamedResponse
    {
        abort_unless($attachment->announcement_id === $pengumuman_terkini->id, 404);
        abort_unless(Storage::disk(config('filesystems.default'))->exists($attachment->file_path), 404);

        return Storage::disk(config('filesystems.default'))->download($attachment->file_path, $attachment->file_name);
    }

    public function destroy(Announcement $pengumuman_terkini, AnnouncementAttachment $attachment): RedirectResponse
    {
        abort_unless($attachment->announcement_id === $pengumuman_terkini->id, 404);

        if (Storage::disk(config('filesystems.default'))->exists($attachment->file_path)) {
            Storage::disk(config('filesystems.default'))->delete($attachment->file_path);
        }

        $attachment->delete();

        return redirect()
            ->route('operator.announcements.attachments.index', $pengumuman_terkini)
            ->with('success', 'Lampiran berhasil dihapus.');
    }

    private function validatePayload(Request $request, bool $isCreate): array
    {
        $documentRules = [
            $isCreate ? 'required' : 'nullable',
            'file',
            'max:5120',
            'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,zip,rar',
        ];

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'document' => $documentRules,
            'is_active' => ['required', 'boolean'],
        ], [
            'name.required' => 'Nama lampiran wajib diisi.',
            'document.required' => 'File dokumen wajib diunggah.',
            'document.mimes' => 'Format file harus: pdf, doc, docx, xls, xlsx, ppt, pptx, jpg, jpeg, png, zip, rar.',
            'document.max' => 'Ukuran file maksimal 5 MB.',
        ]);
    }
}
