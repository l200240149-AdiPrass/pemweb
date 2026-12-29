<?php

/**
 * Controller halaman publik. Mengambil data kategori, organisasi, dan kegiatan; menerapkan pencarian/filter; lalu mengirim data ke Blade.
 */


namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Category;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CatalogController
{
    public function home()
    {
        return view('home', [
            'categories' => Category::withCount('organizations')->orderBy('id')->limit(6)->get(),
            'organizationCount' => Organization::count(),
            'activityCount' => Activity::count(),
            'categoryCount' => Category::count(),
            'activities' => Activity::with('organization.category')->whereDate('starts_on', '>=', today())
                ->whereIn('status', ['terjadwal', 'berlangsung'])->orderBy('starts_on')->orderBy('starts_at')->limit(3)->get(),
        ]);
    }

    private function filters(Request $request): array
    {
        $q = $request->query('q');
        $category = $request->query('kategori');
        $status = $request->query('status');
        return [
            is_string($q) ? Str::substr(trim($q), 0, 120) : '',
            is_string($category) && ctype_digit($category) ? (int) $category : 0,
            is_string($status) && isset(Activity::STATUSES[$status]) ? $status : '',
        ];
    }

    public function organizations(Request $request)
    {
        [$q, $category] = $this->filters($request);
        $items = Organization::with('category')->when($q !== '', fn ($query) => $query->where(
            fn ($query) => $query->where('name', 'like', "%{$q}%")->orWhere('description', 'like', "%{$q}%")
        ))->when($category > 0, fn ($query) => $query->where('category_id', $category))
            ->orderBy('name')->paginate(12)->withQueryString();
        return view('catalog', ['items' => $items, 'categories' => Category::orderBy('name')->get(), 'kind' => 'organizations', 'q' => $q, 'category' => $category, 'status' => '']);
    }

    public function activities(Request $request)
    {
        [$q, $category, $status] = $this->filters($request);
        $items = Activity::with('organization.category')->when($q !== '', fn ($query) => $query->where(
            fn ($query) => $query->where('name', 'like', "%{$q}%")->orWhere('description', 'like', "%{$q}%")
                ->orWhere('location', 'like', "%{$q}%")->orWhereHas('organization', fn ($org) => $org->where('name', 'like', "%{$q}%"))
        ))->when($category > 0, fn ($query) => $query->whereHas('organization', fn ($org) => $org->where('category_id', $category)))
            ->when(isset(Activity::STATUSES[$status]), fn ($query) => $query->where('status', $status))
            ->orderBy('starts_on')->orderBy('starts_at')->paginate(12)->withQueryString();
        return view('catalog', ['items' => $items, 'categories' => Category::orderBy('name')->get(), 'kind' => 'activities', 'q' => $q, 'category' => $category, 'status' => $status]);
    }

    public function categories()
    {
        return view('categories', ['categories' => Category::withCount('organizations')->orderBy('name')->get()]);
    }

    public function organization(Organization $organization)
    {
        return view('organization', [
            'organization' => $organization->load('category'),
            'activities' => $organization->activities()->with('organization.category')->orderBy('starts_on')->paginate(12),
        ]);
    }

    public function activity(Activity $activity)
    {
        return view('activity', ['activity' => $activity->load('organization.category')]);
    }
}
