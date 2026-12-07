<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NewsletterController extends Controller
{
    public function index(Request $request)
    {
        $subscription = $request
            ->user()
            ->newsletterSubscription;

        return view(
            'newsletter.index',
            compact('subscription')
        );
    }

    public function subscribe(Request $request)
    {
        $user = $request->user();

        DB::transaction(
            function () use ($user) {

                $subscription =
                    NewsletterSubscription::where(
                        'user_id',
                        $user->id
                    )->first();

                if ($subscription) {

                    $subscription->update([
                        'email' =>
                            $user->email,

                        'is_active' =>
                            true,

                        'subscribed_at' =>
                            now(),

                        'unsubscribed_at' =>
                            null,
                    ]);

                    return;
                }

                NewsletterSubscription::create([
                    'user_id' =>
                        $user->id,

                    'email' =>
                        $user->email,

                    'is_active' =>
                        true,

                    'subscribed_at' =>
                        now(),

                    'unsubscribed_at' =>
                        null,
                ]);
            }
        );

        return back()->with(
            'success',
            'You have subscribed to the AQDesk newsletter successfully.'
        );
    }

    public function unsubscribe(Request $request)
    {
        $subscription = $request
            ->user()
            ->newsletterSubscription;

        if (
            !$subscription
            ||
            !$subscription->is_active
        ) {
            return back()->withErrors([
                'newsletter' =>
                    'You do not currently have an active newsletter subscription.',
            ]);
        }

        $subscription->update([
            'is_active' =>
                false,

            'unsubscribed_at' =>
                now(),
        ]);

        return back()->with(
            'success',
            'You have unsubscribed from the AQDesk newsletter.'
        );
    }
}