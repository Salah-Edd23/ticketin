<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class StripeController extends Controller
{
    public function createCheckout(Request $request)
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));

        $events = $request->input('events', []);

        $lineItems = [];
        foreach ($events as $event) {
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'mad',
                    'unit_amount' => intval($event['prix'] * 100), // prix en centimes
                    'product_data' => [
                        'name' => $event['titre'],
                    ],
                ],
                'quantity' => 1,
            ];
        }

        $session = Session::create([
            'line_items' => $lineItems,
            'mode' => 'payment',
            'success_url' => env('APP_URL') . '/stripe/success?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => env('APP_URL') . '/stripe/cancel',
        ]);

        return response()->json(['url' => $session->url]);
    }
}
