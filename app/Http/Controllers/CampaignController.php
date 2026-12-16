<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::published()->withCount('signatures')
            ->orderByDesc('is_active')->orderBy('sort_order')->orderByDesc('created_at')->get();

        return view('campaigns.index', compact('campaigns'));
    }

    public function show(string $slug)
    {
        $campaign = Campaign::published()->withCount('signatures')->where('slug', $slug)->firstOrFail();

        return view('campaigns.show', compact('campaign'));
    }

    public function sign(Request $request, Campaign $campaign)
    {
        $this->useFormLocale($request);

        abort_unless($campaign->status === 'published' && $campaign->acceptsSignatures(), 404);

        // Honeypot: hidden field real visitors never fill.
        if ($request->filled('website')) {
            return back()->with('signed', true);
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('campaign_signatures')->where('campaign_id', $campaign->id),
            ],
            'phone' => 'nullable|string|max:50',
            'reason' => 'nullable|string|max:2000',
            'consent' => 'accepted',
        ], [
            'email.unique' => __('site.campaign.already_signed'),
        ]);

        unset($validated['consent']);

        $campaign->signatures()->create($validated);

        return redirect()->to($campaign->url() . '#potpis')->with('signed', true);
    }
}
