<?php

namespace App\Support;

use App\Models\Staff;
use App\Models\Supplier;
use Illuminate\Support\Collection;

/** Proyeksi data yang sama untuk halaman User dan API. */
final class UserDirectory
{
    public static function staff(): Collection
    {
        return Staff::query()->orderBy('nama')->get(['nama', 'pangkat'])
            ->map(static function (Staff $person): array {
                $parts = preg_split('/\s+/u', trim($person->nama), 2, PREG_SPLIT_NO_EMPTY);

                return ['nama' => $parts[0] ?? '—', 'pangkat' => $person->pangkat];
            });
    }

    public static function suppliers(?string $search): Collection
    {
        return Supplier::query()
            ->when(filled($search), fn ($query) => $query->where('nama_supplier', 'like', '%'.$search.'%'))
            ->orderBy('nama_supplier')
            ->get(['nama_supplier', 'jenis_pasokan'])
            ->map(fn (Supplier $supplier) => $supplier->only(['nama_supplier', 'jenis_pasokan']));
    }
}
