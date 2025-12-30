<?php
// Start session if needed
session_start();

// Your Google Maps API Key (keep this in server-side code)
$api_key = 'AIzaSyBEJY5VKuugpO29ARqF2qDMuSmnicxnDSs';

// Generate a unique token for this session if you want additional security
$map_token = md5(uniqid(rand(), true));
$_SESSION['map_token'] = $map_token;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Address Form with Protected Google Maps</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"], input[type="tel"] {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        #map {
            height: 400px;
            width: 100%;
            margin-top: 10px;
            border: 1px solid #ddd;
        }
        #location-search {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            background-color: #4285f4;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
        }
        button:hover {
            background-color: #3367d6;
        }
        .coordinates {
            margin-top: 10px;
            font-size: 14px;
            color: #666;
        }
    </style>
</head>
<body>
    <h1>Address Information</h1>
    <form id="address-form" action="process_form.php" method="POST">
        <input type="hidden" name="map_token" value="<?php echo $map_token; ?>">
        
        <div class="form-group">
            <label for="name">Full Name:</label>
            <input type="text" id="name" name="name" required>
        </div>
        
        <div class="form-group">
            <label for="contact">Contact Number:</label>
            <input type="tel" id="contact" name="contact" required>
        </div>
        
        <div class="form-group">
            <label for="address1">Address Line 1:</label>
            <input type="text" id="address1" name="address1" required>
        </div>
        
        <div class="form-group">
            <label for="address2">Address Line 2:</label>
            <input type="text" id="address2" name="address2">
        </div>
        
        <div class="form-group">
            <label for="address3">Address Line 3:</label>
            <input type="text" id="address3" name="address3">
        </div>
        
        <div class="form-group">
            <label>Location on Map:</label>
            <input type="text" id="location-search" placeholder="Search for a location...">
            <div id="map"></div>
            <div class="coordinates">
                Selected Coordinates: <span id="coordinates">Not selected</span>
            </div>
            <input type="hidden" id="latitude" name="latitude">
            <input type="hidden" id="longitude" name="longitude">
        </div>
        
        <button type="submit">Submit</button>
    </form>

    <script>
        // Function to initialize the map
        function initMap() {
            // Create a new map centered on a default location
            const map = new google.maps.Map(document.getElementById("map"), {
                center: { lat: 0, lng: 0 },
                zoom: 2
            });
            
            let marker;
            
            // Create a search box and link it to the UI element
            const input = document.getElementById("location-search");
            const searchBox = new google.maps.places.SearchBox(input);
            
            // Bias the SearchBox results towards current map's viewport
            map.addListener("bounds_changed", () => {
                searchBox.setBounds(map.getBounds());
            });
            
            // Listen for the event when a place is selected from search results
            searchBox.addListener("places_changed", () => {
                const places = searchBox.getPlaces();
                
                if (places.length === 0) {
                    return;
                }
                
                // Clear existing markers
                if (marker) {
                    marker.setMap(null);
                }
                
                // For each place, add a marker and zoom to it
                const bounds = new google.maps.LatLngBounds();
                places.forEach(place => {
                    if (!place.geometry) {
                        console.log("Returned place contains no geometry");
                        return;
                    }
                    
                    // Create a marker for each place
                    marker = new google.maps.Marker({
                        map,
                        title: place.name,
                        position: place.geometry.location,
                        draggable: true
                    });
                    
                    // Update coordinates display
                    updateCoordinates(place.geometry.location.lat(), place.geometry.location.lng());
                    
                    // Add dragend event to marker
                    marker.addListener("dragend", function() {
                        updateCoordinates(marker.getPosition().lat(), marker.getPosition().lng());
                    });
                    
                    if (place.geometry.viewport) {
                        bounds.union(place.geometry.viewport);
                    } else {
                        bounds.extend(place.geometry.location);
                    }
                });
                map.fitBounds(bounds);
            });
            
            // Add click event to the map to place/update marker
            map.addListener("click", (event) => {
                if (marker) {
                    marker.setMap(null);
                }
                
                marker = new google.maps.Marker({
                    position: event.latLng,
                    map: map,
                    draggable: true
                });
                
                updateCoordinates(event.latLng.lat(), event.latLng.lng());
                
                // Add dragend event to marker
                marker.addListener("dragend", function() {
                    updateCoordinates(marker.getPosition().lat(), marker.getPosition().lng());
                });
            });
            
            function updateCoordinates(lat, lng) {
                document.getElementById("coordinates").textContent = lat.toFixed(6) + ", " + lng.toFixed(6);
                document.getElementById("latitude").value = lat;
                document.getElementById("longitude").value = lng;
            }
        }
    </script>
    
    <!-- Load Google Maps API through PHP proxy -->
    <script>
        // Get the map script from our PHP proxy
        fetch('get_map_script.php')
            .then(response => response.text())
            .then(script => {
                // Create a script element with the received content
                const scriptElement = document.createElement('script');
                scriptElement.textContent = script;
                document.body.appendChild(scriptElement);
                
                // Initialize the map after the script loads
                initMap();
            })
            .catch(error => console.error('Error loading map:', error));
    </script>
</body>
</html>