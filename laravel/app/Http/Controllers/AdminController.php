<?php

/**
 * Controller pengelolaan admin (CRUD). Memvalidasi input, menyimpan/menghapus data, mengelola berkas pamflet, dan mencegah penghapusan data yang masih berelasi.
 */


namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Category;
use App\Models\Organization;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminController
{
    public const RESOURCES = [
        'kategori' => [Category::class, 'Kategori'],
        'organisasi' => [Organization::class, 'Organisasi / UKM'],
        'kegiatan' => [Activity::class, 'Kegiatan'],
    ];

    private function model(string $jenis): string
    {
        return self::RESOURCES[$jenis][0] ?? abort(404);
    }

    public function dashboard()
    {
        $counts = [];
        foreach (self::RESOURCES as $key => [$model, $title]) {
            $counts[$key] = [$title, $model::count()];
        }
        return view('admin.dashboard', compact('counts'));
    }

    public function index(string $jenis)
    {
        $items = $this->model($jenis)::query();
        match ($jenis) {
            'organisasi' => $items->with('category'),
            'kegiatan' => $items->with('organization'),
            default => null,
        };
        return view('admin.index', ['items' => $items->orderBy('name')->paginate(15), 'jenis' => $jenis]);
    }

    private function form(string $jenis, $item = null)
    {
        return view('admin.form', [
            'jenis' => $jenis, 'item' => $item,
            'options' => match ($jenis) {
                'organisasi' => Category::orderBy('name')->get(),
                'kegiatan' => Organization::orderBy('name')->get(),
                default => collect(),
            },
        ]);
    }

    public function create(string $jenis)
    {
        return $this->form($jenis);
    }

    public function edit(string $jenis, int $id)
    {
        return $this->form($jenis, $this->model($jenis)::findOrFail($id));
    }

    public function store(Request $request, string $jenis)
    {
        return $this->save($request, $jenis, new ($this->model($jenis)));
    }

    public function update(Request $request, string $jenis, int $id)
    {
        return $this->save($request, $jenis, $this->model($jenis)::findOrFail($id));
    }

    private function save(Request $request, string $jenis, $item)
    {
        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'description' => [$jenis === 'kategori' ? 'nullable' : 'required', 'string', 'max:10000'],
        ];
        if ($jenis !== 'kegiatan') {
            $unique = Rule::unique($item->getTable(), 'name');
            $rules['name'][] = $item->exists ? $unique->ignore($item) : $unique;
        }
        if ($jenis === 'organisasi') {
            $rules['category_id'] = 'required|integer|exists:categories,id';
        }
        if ($jenis === 'kegiatan') {
            $rules += [
                'organization_id' => 'required|integer|exists:organizations,id',
                'starts_on' => 'required|date_format:Y-m-d',
                'starts_at' => 'required|date_format:H:i',
                'location' => 'required|string|max:180',
                'status' => ['required', Rule::in(array_keys(Activity::STATUSES))],
                'poster' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
                'remove_poster' => 'sometimes|boolean',
            ];
        }
        $values = $request->validate($rules, [], [
            'name' => 'nama', 'description' => 'deskripsi', 'category_id' => 'kategori', 'organization_id' => 'organisasi',
            'starts_on' => 'tanggal', 'starts_at' => 'waktu', 'location' => 'lokasi', 'poster' => 'pamflet',
        ]);
        $oldPoster = $item->poster;
        $newPoster = null;
        unset($values['poster'], $values['remove_poster']);
        if ($jenis === 'kegiatan' && $request->hasFile('poster')) {
            $newPoster = $request->file('poster')->store('pamflet', 'public');
            if (!$newPoster) {
                throw ValidationException::withMessages(['poster' => 'Pamflet gagal disimpan. Silakan coba lagi.']);
            }
            $values['poster'] = $newPoster;
        } elseif ($jenis === 'kegiatan' && $request->boolean('remove_poster')) {
            $values['poster'] = null;
        }
        try {
            $item->fill($values)->save();
        } catch (\Throwable $error) {
            if ($newPoster) {
                Storage::disk('public')->delete($newPoster);
            }
            throw $error;
        }
        if ($oldPoster && array_key_exists('poster', $values)) {
            Storage::disk('public')->delete($oldPoster);
        }
        return redirect()->route('admin.index', $jenis)->with('success', 'Data berhasil disimpan.');
    }

    public function confirm(string $jenis, int $id)
    {
        return view('admin.confirm', ['jenis' => $jenis, 'item' => $this->model($jenis)::findOrFail($id)]);
    }

    public function destroy(string $jenis, int $id)
    {
        $item = $this->model($jenis)::findOrFail($id);
        try {
            $item->delete();
        } catch (QueryException $error) {
            if ((string) ($error->errorInfo[0] ?? '') !== '23000') {
                throw $error;
            }
            return redirect()->route('admin.index', $jenis)->with('warning', 'Data masih digunakan. Pindahkan atau hapus data terkait terlebih dahulu.');
        }
        if ($jenis === 'kegiatan' && $item->poster) {
            Storage::disk('public')->delete($item->poster);
        }
        return redirect()->route('admin.index', $jenis)->with('success', 'Data berhasil dihapus.');
    }
}
