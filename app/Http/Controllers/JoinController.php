<?php

namespace App\Http\Controllers;

use App\Mail\MembershipApplicationConfirmation;
use App\Mail\MembershipApplicationSubmitted;
use App\Models\MembershipApplication;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class JoinController extends Controller
{
    public function index()
    {
        return view('join.index');
    }

    public function submit(Request $request)
    {
        $this->useFormLocale($request);

        // Honeypot: hidden field real visitors never fill.
        if ($request->filled('website')) {
            return back()->with('joined', true);
        }

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'age' => 'required|integer|min:12|max:99',
            'city' => 'required|string|max:120',
            'interests' => 'required|array|min:1',
            'interests.*' => ['string', Rule::in(array_keys(MembershipApplication::INTERESTS))],
            'message' => 'nullable|string|max:3000',
            'consent' => 'accepted',
            // Minors need a parent's or guardian's consent to the processing of their data.
            'parental_consent' => 'exclude_unless:age,12,13,14,15,16,17|accepted',
        ]);

        unset($validated['consent']);
        $validated['parental_consent'] = (bool) ($validated['parental_consent'] ?? false);
        $validated['locale'] = app()->getLocale();

        $application = MembershipApplication::create($validated);

        $notifyTo = Setting::get('join_notify_email') ?: Setting::get('email');

        try {
            if ($notifyTo) {
                Mail::to($notifyTo)->send(new MembershipApplicationSubmitted($application));
            }
            Mail::to($application->email)->locale($application->locale)->send(new MembershipApplicationConfirmation($application));
        } catch (\Throwable $e) {
            // The application is stored in the admin either way.
            report($e);
        }

        return redirect()->to(lroute('join') . '#prijava')->with('joined', true);
    }
}
