
@extends('layouts.app')

@section('title', 'Hardware API Explorer')

@section('page-heading', 'Hardware API Dashboard')

@section('content')

<div class="space-y-8" id="dashboard">

    <!-- Welcome -->
    <section>
        <p class="text-sm font-semibold text-blue-600">
            BROWSER HARDWARE INTEGRATION
        </p>

        <h1 class="mt-2 text-3xl font-bold text-slate-900">
            Hardware API 
        </h1>
    </section>

    <!-- ================================= -->
    <!-- EXERCISE 1: GEOLOCATION -->
    <!-- ================================= -->

    <section id="geolocation" class="space-y-5">

        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-blue-600">
                Exercise 01
            </p>

            <h2 class="section-title mt-2">
                Geolocation Explorer
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Retrieve your location and convert coordinates
                into a human-readable address.
            </p>
        </div>

        <!-- Location Action -->
        <div class="panel">

            <div class="flex flex-wrap items-center justify-between gap-4">

                <div>
                    <h3 class="font-bold">
                        Current Device Location
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Allow browser permission to retrieve your location.
                    </p>
                </div>

                <button id="get-location"
                        class="action-button primary-button">
                    Get My Location
                </button>

            </div>

            <p id="location-status"
               class="mt-4 text-sm text-slate-500"
               aria-live="polite">
                Waiting for location request...
            </p>

        </div>


        <!-- Coordinate Cards -->
        <div class="grid gap-4 sm:grid-cols-3">

            <div class="panel">
                <p class="field-label">Latitude</p>

                <p id="latitude" class="field-value">
                    --
                </p>
            </div>

            <div class="panel">
                <p class="field-label">Longitude</p>

                <p id="longitude" class="field-value">
                    --
                </p>
            </div>

            <div class="panel">
                <p class="field-label">Accuracy</p>

                <p id="accuracy" class="field-value">
                    --
                </p>
            </div>

        </div>


        <!-- Map -->
        <div class="panel">

            <h3 class="font-bold">
                Interactive Location Map
            </h3>

            <p class="mt-1 text-sm text-slate-500">
                The map initially displays Kathmandu.
                It will update after location retrieval.
            </p>

            <div id="map"
                 class="mt-5 h-80 w-full rounded-lg border border-slate-200">
            </div>

        </div>


        <!-- Reverse Geocoding -->
        <div class="panel">

            <h3 class="font-bold">
                Reverse Geocoding
            </h3>

            <p class="mt-1 text-sm text-slate-500">
                Convert geographic coordinates into a readable address.
            </p>

            <div class="mt-4 rounded-lg bg-blue-50 p-4">

                <p class="field-label text-blue-700">
                    Resolved Address
                </p>

                <p id="address-details"
                   class="mt-2 text-sm text-blue-900"
                   aria-live="polite">
                    Retrieve your location to identify the address.
                </p>

            </div>

        </div>

    </section>


    <!-- ================================= -->
    <!-- EXERCISE 2: CAMERA -->
    <!-- ================================= -->

    <section id="camera-section" class="space-y-5">

        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-blue-600">
                Exercise 02
            </p>

            <h2 class="section-title mt-2">
                Camera Explorer
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Access your device camera, capture a photograph
                and upload it to Laravel.
            </p>
        </div>


        <!-- Camera Preview -->
        <div class="panel">

            <div class="flex flex-wrap items-center justify-between gap-3">

                <h3 class="font-bold">
                    Live Camera Preview
                </h3>

                <span id="camera-status"
                      class="rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-600">
                    Camera inactive
                </span>

            </div>

            <video id="camera"
                   autoplay
                   playsinline
                   muted
                   class="mt-5 min-h-64 w-full rounded-lg bg-slate-950 object-contain">
            </video>

            <canvas id="canvas" class="hidden"></canvas>


            <!-- Camera Controls -->
            <div class="mt-5 flex flex-wrap gap-3">

                <button id="start-camera"
                        class="action-button primary-button">
                    Start Camera
                </button>

                <button id="capture-photo"
                        disabled
                        class="action-button bg-green-600 text-white hover:bg-green-700">
                    Capture Photo
                </button>

                <button id="stop-camera"
                        disabled
                        class="action-button secondary-button">
                    Stop Camera
                </button>

            </div>

        </div>


        <!-- Image Preview -->
        <div class="panel">

            <h3 class="font-bold">
                Captured Image Preview
            </h3>

            <p class="mt-1 text-sm text-slate-500">
                Your captured image will appear here.
            </p>

            <div class="mt-4 rounded-lg border border-dashed border-slate-300 p-4">

                <img id="photo-preview"
                     alt="Captured photograph"
                     class="hidden max-h-96 w-full rounded-lg object-contain">

                <p id="preview-placeholder"
                   class="py-12 text-center text-sm text-slate-400">
                    No photograph captured yet.
                </p>

            </div>

            <button id="upload-photo"
                    disabled
                    class="action-button mt-4 bg-indigo-600 text-white hover:bg-indigo-700">
                Upload Photo
            </button>

            <p id="upload-status"
               class="mt-4 text-sm text-slate-500"
               aria-live="polite">
            </p>

            <img id="uploaded-photo"
                 alt="Uploaded photograph"
                 class="mt-4 hidden max-h-96 rounded-lg border object-contain">

        </div>

    </section>


</div>

@endsection
