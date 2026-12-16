<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $this->useFormLocale($request);

        if ($request->filled('website')) {
            return back()->with('subscribed', true);
        }

        // Own error bag, so its errors never show up in the page's main form.
        $validated = $request->validateWithBag('newsletter', [
            'email' => 'required|email|max:255',
            'consent' => 'accepted',
        ]);

        $subscriber = NewsletterSubscriber::firstOrNew(['email' => mb_strtolower($validated['email'])]);
        $subscriber->locale = app()->getLocale();
        $subscriber->unsubscribed_at = null;
        $subscriber->save();

        return redirect()->to(url()->previous() . '#newsletter')->with('subscribed', true);
    }

    public function unsubscribe(string $token)
    {
        $subscriber = NewsletterSubscriber::where('token', $token)->firstOrFail();
        $subscriber->update(['unsubscribed_at' => $subscriber->unsubscribed_at ?? now()]);
        app()->setLocale(in_array($subscriber->locale, site_locales(), true) ? $subscriber->locale : site_locales()[0]);

        return view('newsletter.unsubscribed');
    }
}
