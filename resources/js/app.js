//

/* ==========================================
   EXERCISE 1: GEOLOCATION API
========================================== */

const locationButton = document.getElementById('get-location');

const locationStatus = document.getElementById('location-status');

const latitudeElement = document.getElementById('latitude');

const longitudeElement = document.getElementById('longitude');

const accuracyElement = document.getElementById('accuracy');

const addressDetails = document.getElementById('address-details');

let map = null;

let locationMarker = null;

let accuracyCircle = null;


/* Initialize Leaflet Map */

const mapElement = document.getElementById('map');

if (mapElement && window.L) {

    map = L.map('map').setView([27.7172, 85.3240], 13);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors',
    }).addTo(map);

}


/* Get Location Button */

if (locationButton) {

    locationButton.addEventListener('click', () => {

        if (!navigator.geolocation) {

            locationStatus.textContent =
                'Geolocation is not supported by this browser.';

            return;
        }

        locationStatus.textContent = 'Retrieving location...';

        locationButton.disabled = true;

        navigator.geolocation.getCurrentPosition(
            handleLocationSuccess,
            handleLocationError,
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0,
            }
        );

    });

}


/* Location Success Callback */

function handleLocationSuccess(position) {

    const latitude = position.coords.latitude;

    const longitude = position.coords.longitude;

    const accuracy = position.coords.accuracy;

    // Display coordinates
    latitudeElement.textContent = latitude.toFixed(6);

    longitudeElement.textContent = longitude.toFixed(6);

    accuracyElement.textContent = `${accuracy.toFixed(2)} metres`;

    locationStatus.textContent = 'Location retrieved successfully.';

    locationButton.disabled = false;

    // Update map
    updateMap(latitude, longitude, accuracy);

    // Resolve address
    reverseGeocode(latitude, longitude);

}


/* Location Error Callback */

function handleLocationError(error) {

    const messages = {

        1: 'Location permission was denied.',

        2: 'Location information is unavailable.',

        3: 'The location request timed out.',

    };

    locationStatus.textContent =
        messages[error.code] || 'Unable to retrieve location.';

    locationButton.disabled = false;

}


/* Update Leaflet Map */

function updateMap(latitude, longitude, accuracy) {

    if (!map) return;

    const coordinates = [latitude, longitude];

    map.setView(coordinates, 16);

    // Remove old marker
    if (locationMarker) {

        map.removeLayer(locationMarker);

    }

    // Remove old accuracy circle
    if (accuracyCircle) {

        map.removeLayer(accuracyCircle);

    }

    // Add new marker
    locationMarker = L.marker(coordinates)
        .addTo(map)
        .bindPopup('Your current location')
        .openPopup();

    // Use actual browser accuracy
    accuracyCircle = L.circle(coordinates, {

        radius: accuracy,

    }).addTo(map);

}


/* Reverse Geocoding */

async function reverseGeocode(latitude, longitude) {

    addressDetails.textContent = 'Finding your address...';

    try {

        const response = await fetch('/reverse-geocode', {

            method: 'POST',

            headers: {

                'Content-Type': 'application/json',

                'Accept': 'application/json',

                'X-CSRF-TOKEN': document
                    .querySelector('meta[name="csrf-token"]')
                    .content,

            },

            body: JSON.stringify({

                latitude: latitude,

                longitude: longitude,

            }),

        });

        const result = await response.json();

        if (!response.ok || !result.success) {

            throw new Error(
                result.message || 'Unable to resolve address.'
            );

        }

        addressDetails.textContent =
            result.display_name || 'No address found.';

    } catch (error) {

        console.error(error);

        addressDetails.textContent = error.message;

    }

}

/* ==========================================
   EXERCISE 2: CAMERA AND CANVAS API
========================================== */

const video = document.getElementById('camera');

const canvas = document.getElementById('canvas');

const startCameraButton =
    document.getElementById('start-camera');

const captureButton =
    document.getElementById('capture-photo');

const stopCameraButton =
    document.getElementById('stop-camera');

const uploadButton =
    document.getElementById('upload-photo');

const preview =
    document.getElementById('photo-preview');

const previewPlaceholder =
    document.getElementById('preview-placeholder');

const cameraStatus =
    document.getElementById('camera-status');

const uploadStatus =
    document.getElementById('upload-status');

const uploadedPhoto =
    document.getElementById('uploaded-photo');


let cameraStream = null;

let capturedPhoto = null;


/* Start Camera */

if (startCameraButton) {

    startCameraButton.addEventListener('click', startCamera);

}


async function startCamera() {

    try {

        if (!navigator.mediaDevices?.getUserMedia) {

            throw new Error(
                'Camera access is not supported by this browser.'
            );

        }

        cameraStream = await navigator.mediaDevices.getUserMedia({

            video: {
                facingMode: 'environment',
            },

            audio: false,

        });

        video.srcObject = cameraStream;

        await video.play();

        captureButton.disabled = false;

        stopCameraButton.disabled = false;

        startCameraButton.disabled = true;

        cameraStatus.textContent = 'Camera active';

        cameraStatus.className =
            'rounded-full bg-green-100 px-3 py-1 text-xs text-green-700';

    } catch (error) {

        console.error(error);

        cameraStatus.textContent = 'Camera unavailable';

        alert(`Unable to access camera: ${error.message}`);

    }

}


/* Capture Photo */

if (captureButton) {

    captureButton.addEventListener('click', capturePhoto);

}


function capturePhoto() {

    if (!cameraStream) return;

    // Set canvas dimensions
    canvas.width = video.videoWidth;

    canvas.height = video.videoHeight;

    // Get canvas drawing context
    const context = canvas.getContext('2d');

    // Draw current video frame
    context.drawImage(
        video,
        0,
        0,
        canvas.width,
        canvas.height
    );

    // Convert canvas to image Blob
    canvas.toBlob((blob) => {

        if (!blob) {

            uploadStatus.textContent =
                'Unable to capture image.';

            return;

        }

        capturedPhoto = blob;

        // Display preview
        preview.src = URL.createObjectURL(blob);

        preview.classList.remove('hidden');

        previewPlaceholder.classList.add('hidden');

        uploadButton.disabled = false;

        uploadStatus.textContent =
            'Image captured successfully.';

    }, 'image/jpeg', 0.9);

}


/* Stop Camera */

if (stopCameraButton) {

    stopCameraButton.addEventListener('click', stopCamera);

}


function stopCamera() {

    if (cameraStream) {

        cameraStream.getTracks().forEach(track => {

            track.stop();

        });

        cameraStream = null;

        video.srcObject = null;

    }

    captureButton.disabled = true;

    stopCameraButton.disabled = true;

    startCameraButton.disabled = false;

    cameraStatus.textContent = 'Camera inactive';

    cameraStatus.className =
        'rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-600';

}


/* Upload Photo */

if (uploadButton) {

    uploadButton.addEventListener('click', uploadPhoto);

}


async function uploadPhoto() {

    if (!capturedPhoto) return;

    const formData = new FormData();

    formData.append(
        'photo',
        capturedPhoto,
        'captured-photo.jpg'
    );

    uploadStatus.textContent = 'Uploading image...';

    uploadButton.disabled = true;

    try {

        const response = await fetch('/photos', {

            method: 'POST',

            headers: {

                'Accept': 'application/json',

                'X-CSRF-TOKEN': document
                    .querySelector('meta[name="csrf-token"]')
                    .content,

            },

            body: formData,

        });

        const result = await response.json();

        if (!response.ok) {

            throw new Error(
                result.message || 'Image upload failed.'
            );

        }

        uploadStatus.textContent = result.message;

        // Display uploaded image
        uploadedPhoto.src = result.url;

        uploadedPhoto.classList.remove('hidden');

    } catch (error) {

        console.error(error);

        uploadStatus.textContent = error.message;

    } finally {

        uploadButton.disabled = false;

    }

}


/* Release Camera When Leaving Page */

window.addEventListener('pagehide', stopCamera);
