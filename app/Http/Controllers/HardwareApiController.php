<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;

class HardwareApiController extends Controller
{
    /**
     * Convert geographic coordinates into an address.
     */
    public function reverseGeocode(Request $request)
    {
        // 1. Validate incoming coordinates
        $validated = $request->validate([
            'latitude' => [
                'required',
                'numeric',
                'between:-90,90',
            ],

            'longitude' => [
                'required',
                'numeric',
                'between:-180,180',
            ],
        ]);

        $latitude = round(
            (float) $validated['latitude'],
            5
        );

        $longitude = round(
            (float) $validated['longitude'],
            5
        );

        // 2. Check API configuration
        if (!config('services.locationiq.key')) {
            return response()->json([
                'success' => false,
                'message' => 'LocationIQ API key is not configured.',
            ], 503);
        }

        // 3. Generate a cache key
        $cacheKey = "reverse-geocode:{$latitude}:{$longitude}";

        try {

            // 4. Cache the response for one day
            $location = Cache::remember(
                $cacheKey,
                now()->addDay(),

                function () use ($latitude, $longitude) {

                    // 5. Make external API request
                    $response = Http::retry(
                        [200, 500, 1000]
                    )
                        ->timeout(10)
                        ->get(
                            rtrim(
                                config('services.locationiq.base_url'),
                                '/'
                            ) . '/reverse',
                            [
                                'key' => config(
                                    'services.locationiq.key'
                                ),

                                'lat' => $latitude,
                                'lon' => $longitude,
                                'format' => 'json',
                                'addressdetails' => 1,
                            ]
                        );

                    // 6. Throw exception for unsuccessful response
                    $response->throw();

                    return $response->json();
                }
            );

            // 7. Return selected information
            return response()->json([
                'success' => true,

                'display_name' => $location['display_name'] ?? null,

                'address' => $location['address'] ?? [],
            ]);

        } catch (ConnectionException $exception) {

            report($exception);

            return response()->json([
                'success' => false,
                'message' => 'Unable to connect to the geocoding service.',
            ], 503);

        } catch (RequestException $exception) {

            report($exception);

            return response()->json([
                'success' => false,
                'message' => 'The geocoding service could not resolve this location.',
            ], 502);
        }
    }


    /**
     * Validate and store a captured photograph.
     */
    public function store(Request $request)
    {
        // 1. Validate uploaded image
        $validated = $request->validate([
            'photo' => [
                'required',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:5120',
            ],
        ]);

        // 2. Store image on public disk
        $path = $validated['photo']->store(
            'captures',
            'public'
        );

        // 3. Return JSON response
        return response()->json([
            'message' => 'Image uploaded successfully.',

            'path' => $path,

            'url' => Storage::disk('public')->url($path),
        ]);
    }
}
