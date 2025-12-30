<?php
// Start session
session_start();

// Verify request is coming from your domain (optional but recommended)
$allowed_referer = 'vardaansmartsolutions.com'; // Change to your domain
if (isset($_SERVER['HTTP_REFERER'])) {
    $referer = parse_url($_SERVER['HTTP_REFERER'], PHP_URL_HOST);
    if ($referer !== $allowed_referer) {
        header('HTTP/1.1 403 Forbidden');
        exit('Access denied');
    }
}

// Your Google Maps API Key (kept server-side)
$api_key = 'AIzaSyBEJY5VKuugpO29ARqF2qDMuSmnicxnDSs';

// Generate the script content
$script = "function loadGoogleMaps() {
    const script = document.createElement('script');
    script.src = 'https://maps.googleapis.com/maps/api/js?key={$api_key}&libraries=places&callback=initMap';
    script.async = true;
    script.defer = true;
    document.head.appendChild(script);
}

// Load Google Maps
loadGoogleMaps();";

// Set proper headers
header('Content-Type: application/javascript');
echo $script;
?>