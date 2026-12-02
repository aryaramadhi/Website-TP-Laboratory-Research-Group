<?php

namespace App\Http\Controllers;

use App\Models\ProyekRiset;
use App\Traits\HandlesImageUploads;
use Illuminate\Http\Request;

class ProyekRisetController extends Controller
{
    use HandlesImageUploads;

    public function index(Request $request)
    {
        $query = ProyekRiset::with('admin')
            ->orderByDesc('created_at')
            ->orderByDesc('proyek_id');

        // Keep legacy unpaginated payload unless a pagination parameter is requested.
        if ($request->has('page') || $request->has('per_page')) {
            $requestedPerPage = (int) $request->query('per_page', 5);
            $perPage = $requestedPerPage > 0 ? min(50, $requestedPerPage) : 5;
            $paginator = $query->paginate($perPage);

            return response()->json([
                'message' => 'Daftar proyek riset berhasil diambil',
                'data'    => $paginator->items(),
                'meta'    => [
                    'current_page' => $paginator->currentPage(),
                    'last_page'    => $paginator->lastPage(),
                    'per_page'     => $paginator->perPage(),
                    'total'        => $paginator->total(),
                    'from'         => $paginator->firstItem(),
                    'to'           => $paginator->lastItem(),
                ],
            ], 200);
        }

        $proyek = $query->get();

        return response()->json([
            'message' => 'Daftar proyek riset berhasil diambil',
            'data'    => $proyek
        ], 200);
    }

    public function store(Request $request)
    {
        $adminId = $request->user()?->admin_id;
        if (!$adminId) {
            return response()->json([
                'message' => 'Akses ditolak. Identitas admin tidak valid.'
            ], 403);
        }

        if (!$request->has('penulis') && $request->has('author')) {
            $request->merge(['penulis' => $request->input('author')]);
        }

        $validated = $request->validate([
            'judul_penelitian_simulasi' => 'required|string|max:255',
            'penulis'                   => 'nullable|string|max:255',
            'deskripsi_singkat'         => 'required|string',
            'tanggal_mulai'             => 'required|date',
            'tanggal_selesai'           => 'nullable|date',
            'status_proyek'             => 'required|string|max:50',
            'image'                     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'dokumentasi_visual_utama'  => 'nullable',
            'supporting_image_1'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'gambar_pendukung_1'        => 'nullable',
            'supporting_image_2'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'gambar_pendukung_2'        => 'nullable',
        ]);

        $this->ensureMainImagePresentOnStore($request, 'dokumentasi_visual_utama');
        $this->validateSupportingImagePair($request, false);

        $penulis = isset($validated['penulis']) ? trim((string) $validated['penulis']) : '';
        $data = [
            'judul_penelitian_simulasi' => $validated['judul_penelitian_simulasi'],
            'penulis'                   => $penulis !== '' ? $penulis : null,
            'deskripsi_singkat'         => $validated['deskripsi_singkat'],
            'tanggal_mulai'             => $validated['tanggal_mulai'],
            'tanggal_selesai'           => $validated['tanggal_selesai'] ?? null,
            'status_proyek'             => $validated['status_proyek'],
            'admin_id'                  => $adminId,
        ];

        $mainFile = $request->file('image') ?? $request->file('dokumentasi_visual_utama');
        if ($mainFile) {
            $data['dokumentasi_visual_utama'] = $this->uploadCmsFile($mainFile, 'researches');
        } elseif ($request->filled('dokumentasi_visual_utama') && $this->isValidPathString($request->input('dokumentasi_visual_utama'))) {
            $data['dokumentasi_visual_utama'] = $request->input('dokumentasi_visual_utama');
        }

        $this->applySupportingImagesOnStore($request, 'researches/gallery', $data);

        $proyek = ProyekRiset::create($data);

        return response()->json([
            'message' => 'Proyek riset berhasil ditambahkan',
            'data'    => $proyek->fresh('admin')
        ], 201);
    }

    public function show(string $id)
    {
        $proyek = ProyekRiset::with(['admin', 'publikasiHibah', 'prestasiPencapaian'])->find($id);

        if (!$proyek) {
            return response()->json(['message' => 'Proyek riset tidak ditemukan'], 404);
        }

        return response()->json([
            'message' => 'Detail proyek riset berhasil diambil',
            'data'    => $proyek
        ], 200);
    }

    public function update(Request $request, string $id)
    {
        $adminId = $request->user()?->admin_id;
        if (!$adminId) {
            return response()->json([
                'message' => 'Akses ditolak. Identitas admin tidak valid.'
            ], 403);
        }

        $proyek = ProyekRiset::find($id);

        if (!$proyek) {
            return response()->json(['message' => 'Proyek riset tidak ditemukan'], 404);
        }

        if (!$request->has('penulis') && $request->has('author')) {
            $request->merge(['penulis' => $request->input('author')]);
        }

        $validated = $request->validate([
            'judul_penelitian_simulasi' => 'sometimes|required|string|max:255',
            'penulis'                   => 'nullable|string|max:255',
            'deskripsi_singkat'         => 'sometimes|required|string',
            'tanggal_mulai'             => 'sometimes|required|date',
            'tanggal_selesai'           => 'nullable|date',
            'status_proyek'             => 'sometimes|required|string|max:50',
            'image'                     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'dokumentasi_visual_utama'  => 'nullable',
            'supporting_image_1'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'gambar_pendukung_1'        => 'nullable',
            'supporting_image_2'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'gambar_pendukung_2'        => 'nullable',
            'remove_image'              => 'nullable|in:0,1,true,false',
            'remove_supporting_image_1' => 'nullable|in:0,1,true,false',
            'remove_supporting_image_2' => 'nullable|in:0,1,true,false',
        ]);

        $this->rejectMainImageRemovalOnUpdate($request);
        $this->validateSupportingImagePair($request, true, $proyek);

        $data = [];
        foreach (['judul_penelitian_simulasi', 'penulis', 'deskripsi_singkat', 'tanggal_mulai', 'status_proyek'] as $field) {
            if ($request->has($field)) {
                $val = $validated[$field] ?? $request->input($field);
                if ($field === 'penulis') {
                    $trimmed = is_string($val) ? trim($val) : '';
                    $data[$field] = $trimmed !== '' ? $trimmed : null;
                } else {
                    $data[$field] = $val;
                }
            }
        }
        if ($request->has('tanggal_selesai')) {
            $data['tanggal_selesai'] = $validated['tanggal_selesai'] ?? $request->input('tanggal_selesai');
        }

        $pathsToDelete = [];

        $mainFile = $request->file('image') ?? $request->file('dokumentasi_visual_utama');
        if ($mainFile) {
            $oldPath = $proyek->dokumentasi_visual_utama;
            $newPath = $this->uploadCmsFile($mainFile, 'researches');
            if ($newPath) {
                $data['dokumentasi_visual_utama'] = $newPath;
                if ($oldPath && $oldPath !== $newPath) {
                    $pathsToDelete[] = $oldPath;
                }
            }
        } elseif ($request->filled('dokumentasi_visual_utama') && $this->isValidPathString($request->input('dokumentasi_visual_utama'))) {
            $data['dokumentasi_visual_utama'] = $request->input('dokumentasi_visual_utama');
        }

        $this->applySupportingImagesOnUpdate($request, $proyek, 'researches/gallery', $data, $pathsToDelete);

        $proyek->update($data);
        $this->deleteStoredImages($pathsToDelete, $proyek);

        return response()->json([
            'message' => 'Proyek riset berhasil diperbarui',
            'data'    => $proyek->fresh('admin')
        ], 200);
    }

    public function destroy(string $id)
    {
        $proyek = ProyekRiset::find($id);

        if (!$proyek) {
            return response()->json(['message' => 'Proyek riset tidak ditemukan'], 404);
        }

        $pathsToDelete = [
            $proyek->dokumentasi_visual_utama,
            $proyek->gambar_pendukung_1,
            $proyek->gambar_pendukung_2,
        ];

        $proyek->delete();
        $this->deleteStoredImages($pathsToDelete);

        return response()->json([
            'message' => 'Proyek riset berhasil dihapus'
        ], 200);
    }
}
