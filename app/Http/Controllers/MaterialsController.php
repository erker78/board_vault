<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorematerialsRequest;
use App\Http\Requests\UpdatematerialsRequest;
use App\Models\materials;
use Illuminate\Http\Request;

class MaterialsController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(materials::class, 'material');
    }

    public function index(Request $request)
    {
        $keyword = trim((string) $request->input('keyword'));
        $status = $request->input('status', 'active');

        $materials = materials::query()
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->where(function ($innerQuery) use ($keyword) {
                    $innerQuery
                        ->where('code', 'like', "%{$keyword}%")
                        ->orWhere('name', 'like', "%{$keyword}%")
                        ->orWhere('brand', 'like', "%{$keyword}%");
                });
            })
            ->when($status === 'active', function ($query) {
                $query->where('is_active', true);
            })
            ->when($status === 'inactive', function ($query) {
                $query->where('is_active', false);
            })
            ->orderByDesc('is_active')
            ->orderBy('code')
            ->paginate(10)
            ->withQueryString();

        return view('materials.index', [
            'materials' => $materials,
            'filters' => [
                'keyword' => $keyword,
                'status' => $status,
            ],
        ]);
    }

    public function create()
    {
        return view('materials.create', [
            'material' => new materials([
                'is_active' => true,
            ]),
        ]);
    }

    public function store(StorematerialsRequest $request)
    {
        $material = materials::create($request->validated());

        return redirect()
            ->route('materials.edit', $material)
            ->with('status', __('ui.material_created'));
    }

    public function edit(materials $material)
    {
        return view('materials.edit', [
            'material' => $material,
        ]);
    }

    public function update(UpdatematerialsRequest $request, materials $material)
    {
        $material->update($request->validated());

        return redirect()
            ->route('materials.edit', $material)
            ->with('status', __('ui.material_updated'));
    }

    public function toggleActive(materials $material)
    {
        $this->authorize('update', $material);

        $material->update([
            'is_active' => ! $material->is_active,
        ]);

        $message = $material->is_active
            ? __('ui.material_activated')
            : __('ui.material_deactivated');

        return redirect()
            ->route('materials.index')
            ->with('status', $message);
    }
}
