<?php

use App\Models\Proposal;
use App\Models\ProposalNarrative;
use App\Models\ProposalOutputTarget;
use App\Models\ProposalRabItem;
use App\Models\ProposalResearchPartner;
use App\Models\Review;
use App\Models\ReviewScore;
use App\Models\TeamMember;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('proposal:purge-all {--force : Hapus permanen seluruh data proposal} {--keep-files : Biarkan file upload proposal tetap tersimpan}', function () {
    $proposalIds = Proposal::withTrashed()
        ->orderBy('id')
        ->pluck('id');

    if ($proposalIds->isEmpty()) {
        $this->info('Tidak ada data proposal yang perlu dihapus.');

        return self::SUCCESS;
    }

    $reviewIdsQuery = Review::query()->whereIn('proposal_id', $proposalIds)->select('id');

    $summary = [
        ['Tabel', 'Jumlah'],
        ['proposals', $proposalIds->count()],
        ['team_members', TeamMember::query()->whereIn('proposal_id', $proposalIds)->count()],
        ['proposal_research_partners', ProposalResearchPartner::query()->whereIn('proposal_id', $proposalIds)->count()],
        ['proposal_output_targets', ProposalOutputTarget::query()->whereIn('proposal_id', $proposalIds)->count()],
        ['proposal_rab_items', ProposalRabItem::query()->whereIn('proposal_id', $proposalIds)->count()],
        ['proposal_narratives', ProposalNarrative::query()->whereIn('proposal_id', $proposalIds)->count()],
        ['reviews', Review::query()->whereIn('proposal_id', $proposalIds)->count()],
        ['review_scores', ReviewScore::query()->whereIn('review_id', $reviewIdsQuery)->count()],
    ];

    $this->info('Ringkasan data pengajuan proposal yang terdeteksi:');
    $this->table($summary[0], array_slice($summary, 1));

    $normalizePublicPath = static function (?string $value): ?string {
        $raw = trim((string) $value);
        if ($raw === '') {
            return null;
        }

        $parsedPath = parse_url($raw, PHP_URL_PATH);
        $path = is_string($parsedPath) && $parsedPath !== '' ? $parsedPath : $raw;

        $storageMarker = '/storage/';
        $storagePos = strpos($path, $storageMarker);
        if ($storagePos !== false) {
            return ltrim(substr($path, $storagePos + strlen($storageMarker)), '/');
        }

        return ltrim((string) preg_replace('#^/?storage/#', '', $path), '/');
    };

    $filePaths = collect();
    if (! $this->option('keep-files')) {
        $narrativeFiles = ProposalNarrative::query()
            ->whereIn('proposal_id', $proposalIds)
            ->get(['proposal_substance_link', 'proposal_completeness_link'])
            ->flatMap(function (ProposalNarrative $narrative) use ($normalizePublicPath) {
                return [
                    $normalizePublicPath($narrative->proposal_substance_link),
                    $normalizePublicPath($narrative->proposal_completeness_link),
                ];
            });

        $partnerFiles = ProposalResearchPartner::query()
            ->whereIn('proposal_id', $proposalIds)
            ->get(['surat_pernyataan_path'])
            ->map(fn(ProposalResearchPartner $partner) => $normalizePublicPath($partner->surat_pernyataan_path));

        $filePaths = $narrativeFiles
            ->concat($partnerFiles)
            ->filter(fn(?string $path): bool => filled($path))
            ->unique()
            ->values();

        $this->line('File upload proposal yang akan ikut dihapus: ' . $filePaths->count());
    } else {
        $this->line('Opsi `--keep-files` aktif: file upload proposal tidak akan dihapus.');
    }

    if (! $this->option('force')) {
        $this->warn('Mode pratinjau aktif. Jalankan ulang dengan `php artisan proposal:purge-all --force` untuk menghapus permanen.');

        return self::INVALID;
    }

    DB::transaction(function () use ($proposalIds): void {
        $reviewIds = Review::query()
            ->whereIn('proposal_id', $proposalIds)
            ->pluck('id');

        if ($reviewIds->isNotEmpty()) {
            ReviewScore::query()->whereIn('review_id', $reviewIds)->delete();
        }

        Review::query()->whereIn('proposal_id', $proposalIds)->delete();
        TeamMember::query()->whereIn('proposal_id', $proposalIds)->delete();
        ProposalResearchPartner::query()->whereIn('proposal_id', $proposalIds)->delete();
        ProposalOutputTarget::query()->whereIn('proposal_id', $proposalIds)->delete();
        ProposalRabItem::query()->whereIn('proposal_id', $proposalIds)->delete();
        ProposalNarrative::query()->whereIn('proposal_id', $proposalIds)->delete();
        Proposal::withTrashed()->whereIn('id', $proposalIds)->forceDelete();
    });

    if (! $this->option('keep-files') && $filePaths->isNotEmpty()) {
        foreach ($filePaths->chunk(100) as $chunk) {
            Storage::disk('public')->delete($chunk->all());
        }
    }

    $this->info('Seluruh data pengajuan proposal dosen dan PLP berhasil dihapus permanen.');

    return self::SUCCESS;
})->purpose('Hapus permanen seluruh data pengajuan proposal beserta relasi turunannya');
