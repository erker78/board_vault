<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorelocationsRequest;
use App\Http\Requests\UpdatelocationsRequest;
use App\Models\locations;
use Illuminate\Http\Request;

class LocationsController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(locations::class, 'location');
    }

    public function index(Request $request)
    {
        $keyword = trim((string) $request->input('keyword'));
        $status = $request->input('status', 'active');

        $locations = locations::query()
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->where(function ($innerQuery) use ($keyword) {
                    $innerQuery
                        ->where('code', 'like', "%{$keyword}%")
                        ->orWhere('name', 'like', "%{$keyword}%")
                        ->orWhere('note', 'like', "%{$keyword}%");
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

        return view('locations.index', [
            'locations' => $locations,
            'filters' => [
                'keyword' => $keyword,
                'status' => $status,
            ],
        ]);
    }

    public function create()
    {
        return view('locations.create', [
            'location' => new locations([
                'is_active' => true,
            ]),
        ]);
    }

    public function store(StorelocationsRequest $request)
    {
        $location = locations::create($request->validated());

        return redirect()
            ->route('locations.edit', $location)
            ->with('status', __('ui.location_created'));
    }

    public function edit(locations $location)
    {
        return view('locations.edit', [
            'location' => $location,
        ]);
    }

    public function update(UpdatelocationsRequest $request, locations $location)
    {
        $location->update($request->validated());

        return redirect()
            ->route('locations.edit', $location)
            ->with('status', __('ui.location_updated'));
    }

    public function toggleActive(locations $location)
    {
        $this->authorize('update', $location);

        $location->update([
            'is_active' => ! $location->is_active,
        ]);

        $message = $location->is_active
            ? __('ui.location_activated')
            : __('ui.location_deactivated');

        return redirect()
            ->route('locations.index')
            ->with('status', $message);
    }
}
