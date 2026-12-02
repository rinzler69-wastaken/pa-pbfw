<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::with('category')->latest()->get();

        return view('admin.campaigns.index', compact('campaigns'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.campaigns.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'organizer_name' => ['required', 'string', 'max:255'],
            'target_amount' => ['required', 'integer', 'min:100000'],
            'deadline' => ['required', 'date'],
            'summary' => ['required', 'string', 'max:500'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:10240'],
        ]);

        $imagePath = 'volunteers-working-for-charity-foundation-2021-09-01-15-27-14-utc.jpg';
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('campaigns', 'public');
        }

        Campaign::create([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']) . '-' . Str::random(5),
            'organizer_name' => $validated['organizer_name'],
            'target_amount' => $validated['target_amount'],
            'collected_amount' => 0,
            'deadline' => $validated['deadline'],
            'summary' => $validated['summary'],
            'description' => $validated['description'],
            'image' => $imagePath,
            'status' => 'active',
        ]);

        return redirect()
            ->route('admin.campaigns.index')
            ->with('success', 'Program donasi baru berhasil dibuat.');
    }

    public function edit(Campaign $campaign)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.campaigns.edit', compact('campaign', 'categories'));
    }

    public function update(Request $request, Campaign $campaign)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'organizer_name' => ['required', 'string', 'max:255'],
            'target_amount' => ['required', 'integer', 'min:100000'],
            'deadline' => ['required', 'date'],
            'status' => ['required', 'in:active,completed,closed'],
            'summary' => ['required', 'string', 'max:500'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:10240'],
        ]);

        $data = [
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'organizer_name' => $validated['organizer_name'],
            'target_amount' => $validated['target_amount'],
            'deadline' => $validated['deadline'],
            'status' => $validated['status'],
            'summary' => $validated['summary'],
            'description' => $validated['description'],
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('campaigns', 'public');
        }

        $campaign->update($data);

        return redirect()
            ->route('admin.campaigns.index')
            ->with('success', 'Program donasi berhasil diperbarui.');
    }

    public function destroy(Campaign $campaign)
    {
        $campaign->delete();

        return redirect()
            ->route('admin.campaigns.index')
            ->with('success', 'Program donasi berhasil dihapus.');
    }
}
