<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\Menu;
use App\Models\Staff;
use App\Models\Supplier;
use Illuminate\Http\JsonResponse;
use App\Support\UserDirectory;
use Illuminate\Http\Request;

class RestaurantApiController extends Controller
{
    public function menu(): JsonResponse
    {
        return response()->json(['data' => Menu::orderBy('id')->get([
            'id', 'nama', 'kategori', 'harga', 'alergen', 'halal', 'deskripsi',
        ])]);
    }

    public function meja(): JsonResponse
    {
        return response()->json(['data' => Meja::orderBy('id')->get([
            'id', 'nomor_meja', 'kapasitas', 'lokasi', 'status', 'gambar',
        ])]);
    }

    public function staff(Request $request): JsonResponse
    {
        if ($request->user()->isViewer()) {
            return response()->json(['data' => UserDirectory::staff()]);
        }

        return response()->json(['data' => Staff::orderBy('id')->get([
            'id', 'nama', 'pangkat', 'telp', 'daerah', 'shift', 'jam',
        ])]);
    }

    public function suppliers(Request $request): JsonResponse
    {
        $request->validate(['cari' => 'nullable|string|max:255']);
        if ($request->user()->isViewer()) {
            return response()->json(['data' => UserDirectory::suppliers($request->input('cari'))]);
        }

        $query = Supplier::query();
        if ($request->filled('cari')) {
            $query->where('nama_supplier', 'like', '%'.$request->input('cari').'%');
        }

        return response()->json(['data' => $query->latest()->get([
            'id', 'nama_supplier', 'jenis_pasokan', 'alamat', 'no_telepon', 'keterangan',
        ])]);
    }

    public function user(Request $request): JsonResponse
    {
        return response()->json($request->user()->only(['id', 'name', 'email', 'role']));
    }
}
