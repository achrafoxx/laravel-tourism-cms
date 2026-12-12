<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Tour;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function store(Request $request, string $locale): RedirectResponse
    {
        // Honeypot spam protection: bots fill in hidden fields
        if ($request->filled('website_hp')) {
            return back()->with('booking_success', ui_label('inquiry_success', 'Thank you! Your request has been received.', $locale));
        }

        $validated = $request->validate([
            'type' => ['required', 'in:tour_booking,tour_inquiry,tailor_made,contact'],
            'tour_id' => ['nullable', 'exists:tours,id'],
            'customer_name' => ['required', 'string', 'max:150'],
            'customer_email' => ['required', 'email', 'max:150'],
            'customer_phone' => ['nullable', 'string', 'max:60'],
            'customer_country' => ['nullable', 'string', 'max:100'],
            'travel_date' => ['nullable', 'date'],
            'adults' => ['nullable', 'integer', 'min:1', 'max:50'],
            'children' => ['nullable', 'integer', 'min:0', 'max:30'],
            'duration_days' => ['nullable', 'integer', 'min:1', 'max:60'],
            'budget_range' => ['nullable', 'string', 'max:100'],
            'destinations_interest' => ['nullable', 'array'],
            'special_requests' => ['nullable', 'string', 'max:3000'],
            'currency_code' => ['nullable', 'string', 'max:10'],
            'payment_method' => ['nullable', 'in:inquiry,stripe,paypal,whatsapp'],
        ]);

        $totalAmount = null;
        $adults = (int) ($validated['adults'] ?? 2);
        $children = (int) ($validated['children'] ?? 0);
        $paymentMethod = $validated['payment_method'] ?? 'inquiry';

        if (! empty($validated['tour_id'])) {
            $tour = Tour::query()->with('pricingTiers')->find($validated['tour_id']);
            if ($tour) {
                $isOnlinePayment = in_array($paymentMethod, ['stripe', 'paypal'], true);
                $isInquiry = in_array($paymentMethod, ['inquiry', 'whatsapp'], true);

                // Strict booking mode enforcement
                if (! $tour->allowsOnlinePayment() && $isOnlinePayment) {
                    return back()->withErrors([
                        'payment_method' => ui_label('booking_inquiry_only_error', 'This tour only accepts quote inquiries. Online payment is not available.', $locale),
                    ])->withInput();
                }

                if (! $tour->allowsInquiry() && $isInquiry && ($validated['type'] ?? '') !== 'tour_booking') {
                    return back()->withErrors([
                        'payment_method' => ui_label('booking_online_only_error', 'This tour requires direct online booking and payment.', $locale),
                    ])->withInput();
                }

                if (! $tour->allowsOnlinePayment()) {
                    $validated['type'] = 'tour_inquiry';
                    $paymentMethod = 'inquiry';
                } elseif (! $tour->allowsInquiry()) {
                    $validated['type'] = 'tour_booking';
                }

                $totalPeople = $adults + $children;
                $tier = $tour->pricingTiers
                    ->first(fn ($t): bool => $totalPeople >= $t->min_people && $totalPeople <= $t->max_people);
                $pricePerAdult = $tier ? (float) $tier->price_per_person_usd : (float) $tour->base_price_usd;
                $totalAmount = ($pricePerAdult * $adults) + ($pricePerAdult * 0.5 * $children);
            }
        }

        $booking = Booking::query()->create([
            'reference' => 'MT-'.now()->format('Y').'-'.strtoupper(Str::random(5)),
            'type' => $validated['type'],
            'tour_id' => $validated['tour_id'] ?? null,
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'] ?? null,
            'customer_country' => $validated['customer_country'] ?? null,
            'travel_date' => $validated['travel_date'] ?? null,
            'adults' => $adults,
            'children' => $children,
            'duration_days' => $validated['duration_days'] ?? null,
            'budget_range' => $validated['budget_range'] ?? null,
            'destinations_interest' => $validated['destinations_interest'] ?? null,
            'special_requests' => $validated['special_requests'] ?? null,
            'currency_code' => $validated['currency_code'] ?? 'USD',
            'total_amount' => $totalAmount,
            'payment_method' => $paymentMethod,
            'payment_status' => 'pending',
            'status' => 'new',
            'locale' => $locale,
        ]);

        return back()->with('booking_success', ui_label('inquiry_success', 'Thank you! Your request has been received.', $locale).' (Ref: '.$booking->reference.')');
    }
}
