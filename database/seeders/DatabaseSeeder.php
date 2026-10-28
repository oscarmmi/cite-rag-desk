<?php

namespace Database\Seeders;

use App\Models\Document;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $documents = [
            [
                'title' => 'Dispatch planning and route release',
                'slug' => 'dispatch-planning',
                'source_label' => 'Field operations handbook · Dispatch',
                'body' => 'The dispatch lead reviews the next-day order queue at 17:00 and groups stops by service area, promised time window, vehicle capacity, and parcel handling needs. Routes are released only after every stop has a valid address, access notes, and a contact number. Keep a 15-minute buffer between dense urban clusters and never assign more stops than the driver can safely complete within the shift. Drivers receive the manifest in the route app before leaving the depot. The lead records late additions in the change log and tells the affected driver directly.',
            ],
            [
                'title' => 'Failed delivery and retry procedure',
                'slug' => 'failed-delivery',
                'source_label' => 'Field operations handbook · Exceptions',
                'body' => 'When a delivery fails, the driver selects the most accurate exception reason in the route app: no answer, unsafe access, address issue, or recipient declined. Add a short factual note and a photo only when it is safe and appropriate. Make one call or send one message using the approved contact flow, then move to the next stop rather than waiting in an unsafe location. Dispatch reviews failed stops before the route closes, checks whether a retry is feasible, and schedules the next attempt for the recipient’s available window. Never mark a parcel delivered when it remains with the driver.',
            ],
            [
                'title' => 'Customer delivery time windows',
                'slug' => 'time-windows',
                'source_label' => 'Field operations handbook · Customer promises',
                'body' => 'A promised delivery window is the period shown on the order, not an estimated arrival time. Dispatch sequences stops to meet each window and checks progress at the midpoint of every route. If a delay makes a window unlikely, the coordinator updates the recipient before the window closes and offers the next available option. Drivers should not promise a precise arrival minute or change a delivery window on the recipient’s behalf. Record any agreed change in the route app so the next shift can see the current commitment.',
            ],
            [
                'title' => 'Driver handoff at the depot',
                'slug' => 'driver-handoff',
                'source_label' => 'Field operations handbook · Shift changes',
                'body' => 'At shift handoff, the outgoing driver and incoming driver count each undelivered parcel together and compare the count with the manifest. They review each open exception, customer contact already made, access instructions, and any promised follow-up. The receiving driver confirms custody in the route app before the outgoing driver signs out. A mismatch is escalated to the dispatch lead immediately and recorded with parcel identifiers; do not resolve a mismatch by editing the manifest without approval. Store handed-off parcels in the marked secure area until the receiving route is released.',
            ],
            [
                'title' => 'Parcel loading and scan checks',
                'slug' => 'loading-and-scans',
                'source_label' => 'Field operations handbook · Depot checks',
                'body' => 'Load parcels in reverse stop order so the first delivery is reachable without moving other freight. Scan every parcel onto the assigned route and compare the app count with the physical count before departure. Separate fragile items from heavy parcels, secure liquids upright, and keep restricted or temperature-sensitive items in their designated area. If a label is unreadable or a parcel is missing, pause release and ask the depot lead to correct the manifest. Never scan a parcel onto a route that does not have physical custody of it.',
            ],
            [
                'title' => 'Safe arrival and proof of delivery',
                'slug' => 'proof-of-delivery',
                'source_label' => 'Field operations handbook · Delivery standards',
                'body' => 'Before completing a stop, confirm the address and follow the delivery instruction recorded for that order. Obtain the recipient’s name or approved drop-off confirmation and record proof in the route app. Leave a parcel only in a location the recipient has authorized and that is protected from weather and public access. If the instruction cannot be followed safely, keep the parcel and record an exception. Photos must show the parcel at the authorized location without capturing unrelated people or sensitive details.',
            ],
            [
                'title' => 'End-of-route closeout',
                'slug' => 'route-closeout',
                'source_label' => 'Field operations handbook · Closeout',
                'body' => 'At the end of a route, drivers reconcile delivered, returned, and handed-off parcels against the manifest. Every remaining parcel needs an exception code and a next action before the route can close. Return undelivered parcels to the marked intake area and scan them into depot custody with a team member present. The driver submits the final route report, flags vehicle or equipment issues, and confirms that customer callbacks assigned during the shift have an owner. Dispatch checks unresolved exceptions at the start of the next operating day.',
            ],
            [
                'title' => 'Weather and unsafe access decisions',
                'slug' => 'weather-and-access-safety',
                'source_label' => 'Field operations handbook · Safety',
                'body' => 'Drivers may pause a stop when severe weather, blocked roads, unsafe animals, damaged steps, or threatening behavior makes access unsafe. Move to a safe location, notify dispatch, and document the condition with a neutral note. Do not enter private property beyond the authorized delivery point or attempt a risky workaround to protect a time-window metric. Dispatch decides whether to reroute, retry later, or return the parcel. Safety decisions take priority over route completion targets and must not be penalized.',
            ],
        ];

        foreach ($documents as $document) {
            Document::query()->updateOrCreate(['slug' => $document['slug']], $document);
        }

        Artisan::call('knowledge:ingest');
    }
}
