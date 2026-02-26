{{-- Map Modal Component --}}
<div id="mapModal" class="map-modal-overlay" style="display: none;">
    <div class="map-modal-content">
        <div class="map-modal-header">
            <h3 class="map-modal-title">Select Location on Map</h3>
            <button type="button" class="map-modal-close" onclick="closeMapModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="map-modal-body">
            <!-- Error message banner for non-Dubai locations - at the top -->
            <div id="mapServiceAreaError" class="map-service-area-error" style="display: none;">
                <div class="error-content">
                    <span class="error-icon">⚠️</span>
                    <div class="error-text">
                        <strong>Area not serviceable</strong>
                        <p>We currently deliver only within Dubai areas. Please select a location in Dubai.</p>
                    </div>
                    <button type="button" class="error-close" onclick="document.getElementById('mapServiceAreaError').style.display='none';">×</button>
                </div>
            </div>
            <div class="map-search-container">
                <!--<input type="text" id="pac-input" class="map-search-input" placeholder="Search for an address...">-->
                    <label for="pac-input" class="map-search-label">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" style="vertical-align: middle; margin-right: 8px;">
                        <path d="M21 21L16.65 16.65M19 11C19 15.4183 15.4183 19 11 19C6.58172 19 3 15.4183 3 11C3 6.58172 6.58172 3 11 3C15.4183 3 19 6.58172 19 11Z" stroke="#8b4a26" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Search your delivery location
                </label>
                <input type="text" id="pac-input" class="map-search-input" placeholder="Type address, building name, or area...">

            </div>
            <div class="map-container-wrapper" style="position: relative; width: 100%; height: 500px; overflow: visible;">
                <div id="map" style="width: 100%; height: 100%;"></div>
                <div class="map-center-pin" id="mapCenterPin">
                    <svg width="40" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 0C7.589 0 4 3.589 4 8c0 4.245 7.273 15.307 7.583 15.702a.996.996 0 0 0 1.416.002C13.303 23.307 20 12.245 20 8c0-4.411-3.589-8-8-8zm0 11c-1.657 0-3-1.343-3-3s1.343-3 3-3 3 1.343 3 3-1.343 3-3 3z" fill="#8b4a26"/>
                    </svg>
                </div>
            </div>
            <div class="map-selected-info" id="mapSelectedInfo" style="display: none;">
                <div class="selected-address-text" id="selectedAddressText"></div>
                <input type="hidden" id="selectedLat" value="">
                <input type="hidden" id="selectedLng" value="">
            </div>
        </div>
        <div class="map-modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeMapModal()">Cancel</button>
            <button type="button" class="btn btn-primary" id="confirmLocationBtn" onclick="confirmMapLocation()">Confirm Location</button>
        </div>
    </div>
</div>

<style>
.map-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.7);
    z-index: 10000;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(4px);
}

.map-modal-content {
    background-color: #fff;
    border-radius: 12px;
    width: 90%;
    max-width: 900px;
    max-height: 90vh;
    display: flex;
    flex-direction: column;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    animation: slideUp 0.3s ease-out;
     overflow: hidden;
}

@keyframes slideUp {
    from {
        transform: translateY(50px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.map-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 24px;
    border-bottom: 1px solid #e5e5e5;
}

.map-modal-title {
    font-size: 20px;
    font-weight: 600;
    color: #333;
    margin: 0;
}

.map-modal-close {
    background: none;
    border: none;
    font-size: 24px;
    color: #666;
    cursor: pointer;
    padding: 5px;
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: all 0.2s;
}

.map-modal-close:hover {
    background-color: #f0f0f0;
    color: #333;
}

.map-modal-body {
    padding: 20px 24px;
    flex: 1;
    overflow-y: auto;
    position: relative;
}

.map-modal-body .map-container-wrapper {
    position: relative;
}
.map-search-container {
    margin-bottom: 15px;
    position: relative;
    z-index: 100;
    background: #fff;
    padding: 10px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.map-search-input {
    width: 100%;
    padding: 14px 18px;
    border: 2px solid #8b4a26;
    border-radius: 8px;
    font-size: 16px;
    box-sizing: border-box;
    background: #fff;
    outline: none;
    transition: all 0.2s;
}

.map-search-input:focus {
    border-color: #6d3819;
    box-shadow: 0 0 0 3px rgba(139, 74, 38, 0.15);
}

.map-search-input::placeholder {
    color: #999;
}

.map-search-label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: #8b4a26;
    margin-bottom: 10px;
}


/*.map-search-container {*/
/*    margin-bottom: 15px;*/
/*    position: relative;*/
/*}*/

/*.map-search-input {*/
/*    width: 100%;*/
/*    padding: 12px 15px;*/
/*    border: 1px solid #ddd;*/
/*    border-radius: 8px;*/
/*    font-size: 14px;*/
/*    box-sizing: border-box;*/
/*}*/

/* Style for Google Places Autocomplete dropdown */
.pac-container {
    border-radius: 8px;
    margin-top: 5px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    border: 1px solid #ddd;
    font-family: inherit;
    z-index: 10001 !important;
}

.pac-item {
    padding: 10px 15px;
    cursor: pointer;
    border-top: 1px solid #e6e6e6;
    font-size: 14px;
}

.pac-item:first-child {
    border-top: none;
}

.pac-item:hover {
    background-color: #f5f5f5;
}

.pac-item-selected,
.pac-item-selected:hover {
    background-color: #e8f4f8;
}

.pac-icon {
    margin-right: 10px;
}

.pac-matched {
    font-weight: 600;
    color: #8b4a26;
}

.map-selected-info {
    margin-top: 15px;
    padding: 15px;
    background-color: #f5f5f5;
    border-radius: 8px;
    border: 1px solid #e0e0e0;
}

.selected-address-text {
    font-size: 14px;
    color: #333;
    line-height: 1.5;
}

/* Service area error banner */
.map-service-area-error {
    margin-bottom: 15px;
    padding: 0;
    border-radius: 8px;
    overflow: hidden;
    animation: slideDown 0.3s ease-out;
    position: sticky;
    top: 0;
    z-index: 1000;
    background: #fff;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.map-service-area-error .error-content {
    display: flex;
    align-items: flex-start;
    padding: 16px 20px;
    background: linear-gradient(135deg, #fff5f5 0%, #ffe8e8 100%);
    border-left: 4px solid #d32f2f;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(211, 47, 47, 0.15);
}

.map-service-area-error .error-icon {
    font-size: 24px;
    margin-right: 12px;
    flex-shrink: 0;
    line-height: 1;
}

.map-service-area-error .error-text {
    flex: 1;
}

.map-service-area-error .error-text strong {
    display: block;
    font-size: 15px;
    font-weight: 600;
    color: #d32f2f;
    margin-bottom: 4px;
}

.map-service-area-error .error-text p {
    margin: 0;
    font-size: 13px;
    color: #666;
    line-height: 1.5;
}

.map-service-area-error .error-close {
    background: none;
    border: none;
    font-size: 24px;
    color: #999;
    cursor: pointer;
    padding: 0;
    margin-left: 12px;
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: color 0.2s;
    line-height: 1;
}

.map-service-area-error .error-close:hover {
    color: #d32f2f;
}

.map-modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding: 20px 24px;
    border-top: 1px solid #e5e5e5;
    flex-shrink: 0;
    background: #fff;
}

.map-modal-footer .btn {
    padding: 10px 24px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    border: none;
    transition: all 0.2s;
}

.map-modal-footer .btn-secondary {
    background-color: #f0f0f0;
    color: #333;
}

.map-modal-footer .btn-secondary:hover {
    background-color: #e0e0e0;
}

.map-modal-footer .btn-primary {
    background-color: #8B4A26;
    color: #fff;
}

.map-modal-footer .btn-primary:hover {
    background-color: #6d3819;
}

#map {
    border-radius: 8px;
    overflow: hidden;
    position: relative;
}

.map-container-wrapper {
    position: relative;
    overflow: visible;
    z-index: 1;
    isolation: isolate; /* Create new stacking context */
}

.map-container-wrapper #map {
    position: relative;
    z-index: 1;
}

/* Force pin to be above all Google Maps elements */
.map-container-wrapper .map-center-pin {
    position: absolute !important;
    z-index: 999999 !important;
    isolation: isolate; /* Create new stacking context for pin */
}

.map-center-pin {
    position: absolute !important;
    top: 50% !important;
    left: 50% !important;
    transform: translate(-50%, -100%) !important;
    z-index: 999999 !important;
    pointer-events: all !important;
    cursor: grab !important;
    transition: transform 0.1s ease-out;
    user-select: none;
    display: block !important;
    visibility: visible !important;
    width: 40px !important;
    height: 50px !important;
    opacity: 1 !important;
    background: transparent !important;
    margin: 0 !important;
    padding: 0 !important;
}

.map-center-pin:active {
    cursor: grabbing;
}

.map-center-pin svg {
    filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
    animation: pinBounce 0.3s ease-out;
    pointer-events: none;
}

@keyframes pinBounce {
    0% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-10px);
    }
    100% {
        transform: translateY(0);
    }
}

.map-select-btn {
    position: absolute;
    right: 10px;
    top: 10px;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 6px;
    padding: 8px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
    z-index: 10;
}

.map-select-btn:hover {
    background: #f5f5f5;
    border-color: #8b4a26;
    transform: scale(1.05);
}

.map-select-btn svg {
    display: block;
}

/*@media (max-width: 768px) {*/
/*    .map-modal-content {*/
/*        width: 95%;*/
/*        max-height: 95vh;*/
/*    }*/
    
/*    #map {*/
/*        height: 400px !important;*/
/*    }*/
    
/*    .map-modal-header,*/
/*    .map-modal-body,*/
/*    .map-modal-footer {*/
/*        padding: 15px;*/
/*    }*/
    
    
    /*@media (max-width: 768px) {*/
    /*.map-modal-content {*/
    /*    width: 95%;*/
    /*    max-height: 95vh;*/
    /*}*/
    
    /*#map {*/
    /*    height: 350px !important;*/
    /*}*/
    
    /*.map-modal-header,*/
    /*.map-modal-body,*/
    /*.map-modal-footer {*/
    /*    padding: 15px;*/
    /*}*/
    
    /*.map-search-container {*/
    /*    padding: 8px;*/
    /*    margin-bottom: 10px;*/
    /*}*/
    
    /*.map-search-input {*/
    /*    padding: 12px 14px;*/
    /*    font-size: 15px;*/
    /*}*/
    
    /*.map-search-label {*/
    /*    font-size: 13px;*/
    /*    margin-bottom: 8px;*/
    /*}*/
    @media (max-width: 768px) {
    .map-modal-overlay {
        align-items: flex-end;
        padding: 0;
    }
    
    .map-modal-content {
        width: 100%;
        max-width: 100%;
        max-height: 95vh;
        border-radius: 16px 16px 0 0;
    }
    
    .map-container-wrapper {
        height: 280px !important;
    }
    
    #map {
        height: 280px !important;
    }
    
    .map-modal-header,
    .map-modal-body {
        padding: 15px;
    }
    
    .map-modal-footer {
        padding: 16px 15px;
        padding-bottom: calc(16px + env(safe-area-inset-bottom, 0));
        flex-wrap: wrap;
        justify-content: stretch;
        gap: 10px;
    }
    
    .map-modal-footer .btn {
        flex: 1;
        min-width: 0;
        padding: 12px 16px;
        font-size: 15px;
    }
    
    .map-search-container {
        padding: 8px;
        margin-bottom: 10px;
    }
    
    .map-search-input {
        padding: 12px 14px;
        font-size: 15px;
    }
    
    .map-search-label {
        font-size: 13px;
        margin-bottom: 8px;
    }
    .map-select-btn {
        right: 8px;
        top: 8px;
        padding: 6px;
    }
    
    .map-select-btn svg {
        width: 16px;
        height: 16px;
    }
}
</style>

<script>
// Global variables for map
var mapModalMap;
var mapModalMarkers = [];
var mapModalGeocoder;
var centerPinUpdateTimeout;
var isDraggingPin = false;
var pinDragStartPos = null;
var selectedMapLocation = {
    address: '',
    lat: '',
    lng: '',
    components: []
};

// Open map modal
function openMapModal() {
    var modal = document.getElementById('mapModal');
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        
        // Initialize map if not already initialized
        if (!mapModalMap) {
            initMapModal();
        } else {
            // Reset map to default location
            var defaultLat = 25.2048;
            var defaultLng = 55.2708;
            mapModalMap.setCenter({ lat: defaultLat, lng: defaultLng });
            mapModalMap.setZoom(13);
        }
        
        // Ensure pin is visible when modal opens
        setTimeout(() => {
            ensurePinVisible();
        }, 100);
    }
}

// Close map modal
function closeMapModal() {
    var modal = document.getElementById('mapModal');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }
}

// Initialize map in modal
function initMapModal() {
    // Check if Google Maps is already loaded
    if (typeof google === 'undefined' || typeof google.maps === 'undefined') {
        // Fetch API key from backend
        fetch('/api/google-map')
            .then(response => response.json())
            .then(data => {
                var apiKey = (data.status === 1 && data.data && data.data.map_api_key) 
                    ? data.data.map_api_key 
                    : 'AIzaSyCSfEYjknao_GTrv0-kIifoqxAWPzvCcJ0'; // Fallback key
                
                // Load Google Maps API
                var script = document.createElement('script');
                script.src = 'https://maps.googleapis.com/maps/api/js?key=' + apiKey + '&callback=initMapModalCallback&libraries=places&v=weekly';
                script.defer = true;
                document.head.appendChild(script);
                window.initMapModalCallback = function() {
                    initializeMap();
                };
            })
            .catch(error => {
                console.error('Error fetching map API key:', error);
                // Use fallback key
                var apiKey = 'AIzaSyCSfEYjknao_GTrv0-kIifoqxAWPzvCcJ0';
                var script = document.createElement('script');
                script.src = 'https://maps.googleapis.com/maps/api/js?key=' + apiKey + '&callback=initMapModalCallback&libraries=places&v=weekly';
                script.defer = true;
                document.head.appendChild(script);
                window.initMapModalCallback = function() {
                    initializeMap();
                };
            });
    } else {
        initializeMap();
    }
}

// Initialize map after API is loaded
function initializeMap() {
    // Always default to Dubai coordinates
    var defaultLat = 25.2048; // Dubai coordinates
    var defaultLng = 55.2708;
    
    // Create map with Dubai as default location
    createMap(defaultLat, defaultLng);
}

// Create the map
function createMap(lat, lng) {
    mapModalMap = new google.maps.Map(document.getElementById("map"), {
        center: { lat: lat, lng: lng },
        zoom: 13,
        mapTypeId: "roadmap",
    });

    mapModalGeocoder = new google.maps.Geocoder();

    // Create search input
    const input = document.getElementById("pac-input");
    
    // Create Autocomplete for suggestions as user types
    const autocomplete = new google.maps.places.Autocomplete(input, {
        fields: ['geometry', 'formatted_address', 'address_components', 'name'],
        componentRestrictions: { country: 'ae' } // Restrict to UAE
    });

    // Also create SearchBox for additional functionality
    const searchBox = new google.maps.places.SearchBox(input);

    // Position search input on map
    // mapModalMap.controls[google.maps.ControlPosition.TOP_LEFT].push(input);

    // Bias search results to current map viewport
    mapModalMap.addListener("bounds_changed", () => {
        searchBox.setBounds(mapModalMap.getBounds());
        autocomplete.setBounds(mapModalMap.getBounds());
    });

    // Update address when map center changes (only if not dragging pin)
    mapModalMap.addListener("center_changed", () => {
        if (!isDraggingPin) {
            // Debounce the geocoding to avoid too many API calls
            clearTimeout(centerPinUpdateTimeout);
            centerPinUpdateTimeout = setTimeout(() => {
                updateAddressFromCenter();
            }, 300);
        }
    });

    // Also update on drag end (when user pans map)
    mapModalMap.addListener("dragend", () => {
        if (!isDraggingPin) {
            clearTimeout(centerPinUpdateTimeout);
            centerPinUpdateTimeout = setTimeout(() => {
                updateAddressFromCenter();
            }, 300);
        }
    });

    // Initial address update
    updateAddressFromCenter();

    // Ensure pin is visible after map loads
    setTimeout(() => {
        ensurePinVisible();
    }, 500);
    
    // Also ensure pin is visible when map is resized
    mapModalMap.addListener("resize", () => {
        setTimeout(() => {
            ensurePinVisible();
        }, 100);
    });
    
    // Ensure pin visible on idle (when map finishes loading)
    mapModalMap.addListener("idle", () => {
        ensurePinVisible();
    });
    
    // Update pin position when map bounds change (zoom/pan)
    mapModalMap.addListener("bounds_changed", () => {
        if (!isDraggingPin) {
            ensurePinVisible();
        }
    });
    
    // Listen for window resize to update pin position
    window.addEventListener('resize', () => {
        setTimeout(() => {
            ensurePinVisible();
        }, 100);
    });

    // Make pin draggable
    makePinDraggable();

    // Handle Autocomplete place selection (when user selects from suggestions)
    autocomplete.addListener("place_changed", () => {
        const place = autocomplete.getPlace();
        
        if (!place.geometry || !place.geometry.location) {
            console.log("No details available for input: '" + place.name + "'");
            return;
        }

        // Clear existing markers
        mapModalMarkers.forEach((marker) => {
            marker.setMap(null);
        });
        mapModalMarkers = [];

        // Center map on selected location (pin will follow)
        if (place.geometry.viewport) {
            mapModalMap.fitBounds(place.geometry.viewport);
        } else {
            mapModalMap.setCenter(place.geometry.location);
            mapModalMap.setZoom(17);
        }

        // Update address from center (pin location)
        setTimeout(() => {
            updateAddressFromCenter();
        }, 500);
    });

    // Handle SearchBox place selection (when user presses Enter)
    searchBox.addListener("places_changed", () => {
        const places = searchBox.getPlaces();
        if (places.length === 0) {
            return;
        }

        // Clear existing markers
        mapModalMarkers.forEach((marker) => {
            marker.setMap(null);
        });
        mapModalMarkers = [];

        const bounds = new google.maps.LatLngBounds();
        places.forEach((place) => {
            if (!place.geometry || !place.geometry.location) {
                return;
            }

            if (place.geometry.viewport) {
                bounds.union(place.geometry.viewport);
            } else {
                bounds.extend(place.geometry.location);
            }
        });
        
        // Center map on selected location (pin will follow)
        mapModalMap.fitBounds(bounds);
        
        // Update address from center (pin location)
        setTimeout(() => {
            updateAddressFromCenter();
        }, 500);
    });
}

// Ensure pin is always visible
function ensurePinVisible() {
    const pin = document.getElementById('mapCenterPin');
    const mapContainer = document.querySelector('.map-container-wrapper');
    
    if (pin && mapContainer) {
        // Ensure pin is a direct child of map-container-wrapper
        if (pin.parentElement !== mapContainer) {
            mapContainer.appendChild(pin);
        }
        
        // Get map container dimensions
        const containerRect = mapContainer.getBoundingClientRect();
        const centerX = containerRect.width / 2;
        const centerY = containerRect.height / 2;
        
        // Force all visibility styles with calculated position
        pin.style.setProperty('display', 'block', 'important');
        pin.style.setProperty('visibility', 'visible', 'important');
        pin.style.setProperty('opacity', '1', 'important');
        pin.style.setProperty('z-index', '999999', 'important');
        pin.style.setProperty('position', 'absolute', 'important');
        pin.style.setProperty('top', centerY + 'px', 'important');
        pin.style.setProperty('left', centerX + 'px', 'important');
        pin.style.setProperty('transform', 'translate(-50%, -100%)', 'important');
        pin.style.setProperty('pointer-events', 'all', 'important');
        pin.style.setProperty('margin', '0', 'important');
        pin.style.setProperty('padding', '0', 'important');
        
        // Also ensure SVG is visible
        const svg = pin.querySelector('svg');
        if (svg) {
            svg.style.setProperty('display', 'block', 'important');
            svg.style.setProperty('visibility', 'visible', 'important');
            svg.style.setProperty('width', '40px', 'important');
            svg.style.setProperty('height', '50px', 'important');
        }
    }
}

// Make the center pin draggable
function makePinDraggable() {
    const pin = document.getElementById('mapCenterPin');
    if (!pin || !mapModalMap) return;

    let isDragging = false;
    let startX, startY, startLat, startLng;

    pin.addEventListener('mousedown', function(e) {
        isDragging = true;
        isDraggingPin = true;
        pin.style.cursor = 'grabbing';
        e.preventDefault();
        e.stopPropagation();
        
        // Get starting position
        startX = e.clientX;
        startY = e.clientY;
        const center = mapModalMap.getCenter();
        startLat = center.lat();
        startLng = center.lng();
    });

    document.addEventListener('mousemove', function(e) {
        if (!isDragging) return;
        
        // Calculate distance moved
        const deltaX = e.clientX - startX;
        const deltaY = e.clientY - startY;
        
        // Convert pixel movement to lat/lng
        const bounds = mapModalMap.getBounds();
        const ne = bounds.getNorthEast();
        const sw = bounds.getSouthWest();
        const latRange = ne.lat() - sw.lat();
        const lngRange = ne.lng() - sw.lng();
        
        const mapDiv = document.getElementById('map');
        const mapWidth = mapDiv.offsetWidth;
        const mapHeight = mapDiv.offsetHeight;
        
        const latDelta = -(deltaY / mapHeight) * latRange;
        const lngDelta = (deltaX / mapWidth) * lngRange;
        
        // Update map center
        const newLat = startLat + latDelta;
        const newLng = startLng + lngDelta;
        
        mapModalMap.setCenter({ lat: newLat, lng: newLng });
        
        // Update pin position after map center changes
        ensurePinVisible();
    });

    document.addEventListener('mouseup', function() {
        if (isDragging) {
            isDragging = false;
            isDraggingPin = false;
            pin.style.cursor = 'grab';
            
            // Ensure pin is still visible and positioned correctly
            ensurePinVisible();
            
            // Update address after drag ends
            clearTimeout(centerPinUpdateTimeout);
            centerPinUpdateTimeout = setTimeout(() => {
                updateAddressFromCenter();
            }, 300);
        }
    });

    // Touch events for mobile
    pin.addEventListener('touchstart', function(e) {
        isDragging = true;
        isDraggingPin = true;
        e.preventDefault();
        
        const touch = e.touches[0];
        startX = touch.clientX;
        startY = touch.clientY;
        const center = mapModalMap.getCenter();
        startLat = center.lat();
        startLng = center.lng();
    });

    document.addEventListener('touchmove', function(e) {
        if (!isDragging) return;
        e.preventDefault();
        
        const touch = e.touches[0];
        const deltaX = touch.clientX - startX;
        const deltaY = touch.clientY - startY;
        
        const bounds = mapModalMap.getBounds();
        const ne = bounds.getNorthEast();
        const sw = bounds.getSouthWest();
        const latRange = ne.lat() - sw.lat();
        const lngRange = ne.lng() - sw.lng();
        
        const mapDiv = document.getElementById('map');
        const mapWidth = mapDiv.offsetWidth;
        const mapHeight = mapDiv.offsetHeight;
        
        const latDelta = -(deltaY / mapHeight) * latRange;
        const lngDelta = (deltaX / mapWidth) * lngRange;
        
        const newLat = startLat + latDelta;
        const newLng = startLng + lngDelta;
        
        mapModalMap.setCenter({ lat: newLat, lng: newLng });
    });

    document.addEventListener('touchend', function() {
        if (isDragging) {
            isDragging = false;
            isDraggingPin = false;
            
            // Ensure pin is still visible and positioned correctly
            ensurePinVisible();
            
            clearTimeout(centerPinUpdateTimeout);
            centerPinUpdateTimeout = setTimeout(() => {
                updateAddressFromCenter();
            }, 300);
        }
    });
}

// Update address from map center (where pin is located)
function updateAddressFromCenter() {
    if (!mapModalMap || !mapModalGeocoder) {
        return;
    }

    const center = mapModalMap.getCenter();
    if (!center) {
        return;
    }

    mapModalGeocoder.geocode({ location: center }, function(results, status) {
        if (status === "OK" && results[0]) {
            selectedMapLocation.lat = center.lat();
            selectedMapLocation.lng = center.lng();
            selectedMapLocation.address = results[0].formatted_address;
            selectedMapLocation.components = results[0].address_components;
            
            // Check if location is in Dubai
            var isDubai = isLocationInDubai(results[0].address_components, results[0].formatted_address);
            var selectedInfo = document.getElementById('mapSelectedInfo');
            var addressText = document.getElementById('selectedAddressText');
            var errorBanner = document.getElementById('mapServiceAreaError');
            
            if (!isDubai) {
                // Not Dubai - show warning
                if (selectedInfo && addressText) {
                    selectedInfo.style.display = 'block';
                    addressText.innerHTML = '<span style="color: #d32f2f; font-weight: bold;">⚠️ Area not serviceable</span><br><small style="color: #666;">' + results[0].formatted_address + '</small><br><small style="color: #d32f2f;">We only service in Dubai areas.</small>';
                    selectedInfo.style.borderColor = '#d32f2f';
                    selectedInfo.style.backgroundColor = '#ffebee';
                }
                
                // Show error banner
                if (errorBanner) {
                    errorBanner.style.display = 'block';
                }
                
                // Disable confirm button
                toggleConfirmButton(false);
            } else {
                // Dubai location - show normal info
                if (selectedInfo && addressText) {
                    selectedInfo.style.display = 'block';
                    addressText.textContent = results[0].formatted_address;
                    selectedInfo.style.borderColor = '#e0e0e0';
                    selectedInfo.style.backgroundColor = '#f5f5f5';
                }
                
                // Hide error banner if it's Dubai
                if (errorBanner) {
                    errorBanner.style.display = 'none';
                }
                
                // Enable confirm button
                toggleConfirmButton(true);
            }
            
            // Update UI
            updateSelectedLocationUI();
            
            // Update search input with address
            const input = document.getElementById("pac-input");
            if (input) {
                input.value = results[0].formatted_address;
            }
        } else {
            console.log("Geocoder failed due to: " + status);
        }
    });
}


// Update selected location UI
function updateSelectedLocationUI() {
    var infoDiv = document.getElementById('mapSelectedInfo');
    var addressText = document.getElementById('selectedAddressText');
    var latInput = document.getElementById('selectedLat');
    var lngInput = document.getElementById('selectedLng');

    if (infoDiv && addressText && latInput && lngInput) {
        addressText.textContent = selectedMapLocation.address;
        latInput.value = selectedMapLocation.lat;
        lngInput.value = selectedMapLocation.lng;
        infoDiv.style.display = 'block';
    }
}

// Confirm location and fill address fields
function confirmMapLocation() {
    if (!selectedMapLocation.address) {
        alert('Please select a location on the map');
        return;
    }

    // Fill address fields - check multiple possible field IDs/names
    var addressField = document.getElementById('delivery_address');
    if (addressField) {
        addressField.value = selectedMapLocation.address;
    }

    // Check for full_address field (address-new.blade.php)
    var fullAddressField = document.getElementById('full_address');
    if (fullAddressField) {
        fullAddressField.value = selectedMapLocation.address;
    }

    // Also check for other address field names
    var altAddressField = document.querySelector('textarea[name="delivery_address"]');
    if (altAddressField && !addressField) {
        altAddressField.value = selectedMapLocation.address;
    }

    // Store coordinates in hidden fields if they exist
    var latField = document.getElementById('address_lat');
    var lngField = document.getElementById('address_lng');
    if (latField) latField.value = selectedMapLocation.lat;
    if (lngField) lngField.value = selectedMapLocation.lng;

    // Also update lat/lng fields with different names (for address-new.blade.php)
    var latFieldAlt = document.getElementById('lat');
    var lngFieldAlt = document.getElementById('lng');
    if (latFieldAlt) latFieldAlt.value = selectedMapLocation.lat;
    if (lngFieldAlt) lngFieldAlt.value = selectedMapLocation.lng;

    // Parse address components and fill separate fields for address-new.blade.php
    if (selectedMapLocation.components) {
        var streetName = '';
        var buildingName = '';
        var apartmentNumber = '';
        var cityName = '';
        
        selectedMapLocation.components.forEach(function(component) {
            var types = component.types;
            var longName = component.long_name;
            var shortName = component.short_name;
            
            // Extract street name
            if (types.indexOf('route') !== -1) {
                streetName = longName;
            }
            // Extract street number
            if (types.indexOf('street_number') !== -1) {
                streetName = longName + ' ' + streetName;
            }
            
            // Extract building/premise name
            if (types.indexOf('premise') !== -1 || types.indexOf('subpremise') !== -1) {
                buildingName = longName;
            }
            
            // Extract locality/city
            if (types.indexOf('locality') !== -1 || types.indexOf('administrative_area_level_2') !== -1) {
                cityName = longName;
                var cityField = document.querySelector('input[name="delivery_city"]');
                if (cityField) cityField.value = longName;
                
                // Also check for city field in address-new.blade.php
                var cityFieldAlt = document.getElementById('city');
                if (cityFieldAlt) cityFieldAlt.value = longName;
            }
            
            // Extract emirate (administrative_area_level_1)
            if (types.indexOf('administrative_area_level_1') !== -1) {
                // Fill emirate field for checkout/other forms
                var emirateField = document.querySelector('select[name="delivery_emirate"]');
                if (emirateField) {
                    var option = Array.from(emirateField.options).find(opt => 
                        opt.text.toLowerCase().includes(longName.toLowerCase()) ||
                        opt.value.toLowerCase().includes(longName.toLowerCase())
                    );
                    if (option) emirateField.value = option.value;
                }
                
                // Fill cityname (Emirate) field for address-new.blade.php
                var citynameField = document.querySelector('input[name="cityname"]');
                if (citynameField) {
                    citynameField.value = longName; // Fill with actual emirate name from map
                    // Trigger validation after filling
                    if (typeof validateEmirateField === 'function') {
                        setTimeout(function() {
                            validateEmirateField();
                        }, 100);
                    }
                }
            }
        });
        
        // Fill address fields for address-new.blade.php
        // Street field (maps to society_name in backend)
        var streetField = document.querySelector('input[name="street"]');
        if (streetField && streetName) {
            streetField.value = streetName;
        }
        
        // Building/Community field (vila - maps to house_no in backend)
        // var vilaField = document.querySelector('input[name="vila"]');
        // if (vilaField && buildingName) {
        //     vilaField.value = buildingName;
        // } else if (vilaField && !buildingName) {
        //     // If no building name found, try to extract from formatted address
        //     var addressParts = selectedMapLocation.address.split(',');
        //     if (addressParts.length > 0) {
        //         // Try first part as building name
        //         vilaField.value = addressParts[0].trim();
        //     }
        // }
        
        // Apartment field - try to extract from subpremise or leave empty for user to fill
        var apartmentField = document.querySelector('input[name="apartment"]');
        // Note: Apartment number is hard to extract automatically, so we leave it empty
        // User can fill it manually
        
        // Landmark field - could use neighborhood or sublocality
        var landmarkField = document.querySelector('input[name="landmark"]');
        if (landmarkField) {
            selectedMapLocation.components.forEach(function(component) {
                if (component.types.indexOf('neighborhood') !== -1 || 
                    component.types.indexOf('sublocality') !== -1) {
                    if (!landmarkField.value) {
                        landmarkField.value = component.long_name;
                    }
                }
            });
        }
    }
    
    // Validate emirate field after filling all fields
    setTimeout(function() {
        var citynameField = document.querySelector('input[name="cityname"]');
        var errorBanner = document.getElementById('mapServiceAreaError');
        
        if (citynameField && citynameField.value) {
            var emirateValue = (citynameField.value || '').toLowerCase().trim();
            var isDubai = emirateValue.indexOf('dubai') !== -1 || emirateValue.indexOf('دبي') !== -1;
            
            if (!isDubai) {
                // Show error banner
                if (errorBanner) {
                    errorBanner.style.display = 'block';
                }
                
                // Show error message in form field
                if (typeof validateEmirateField === 'function') {
                    validateEmirateField();
                }
                
                // Disable confirm button
                toggleConfirmButton(false);
                
                // Don't close modal - let user select different location
                return;
            } else {
                // Hide error banner if it's Dubai
                if (errorBanner) {
                    errorBanner.style.display = 'none';
                }
                
                // Clear any error if it's Dubai
                if (typeof validateEmirateField === 'function') {
                    validateEmirateField();
                }
                
                // Enable confirm button
                toggleConfirmButton(true);
            }
        }
        
        // Close modal only if validation passed or no emirate field found
        closeMapModal();
    }, 200);
}

// Check if location is in Dubai
function isLocationInDubai(addressComponents, formattedAddress) {
    // First check formatted address (most reliable)
    if (formattedAddress) {
        var addressLower = formattedAddress.toLowerCase();
        if (addressLower.indexOf('dubai') !== -1 || addressLower.indexOf('دبي') !== -1) {
            return true;
        }
    }
    
    // Also check selectedMapLocation.address as fallback
    if (selectedMapLocation.address) {
        var addressLower = selectedMapLocation.address.toLowerCase();
        if (addressLower.indexOf('dubai') !== -1 || addressLower.indexOf('دبي') !== -1) {
            return true;
        }
    }
    
    // Then check address components
    if (!addressComponents || !addressComponents.length) {
        return false;
    }

    var isDubai = false;

    // Check all address components - check ALL component names, not just specific types
    for (var i = 0; i < addressComponents.length; i++) {
        var component = addressComponents[i];
        var longName = (component.long_name || '').toLowerCase();
        var shortName = (component.short_name || '').toLowerCase();
        
        // Check if ANY component name contains Dubai (more lenient check)
        if (longName.indexOf('dubai') !== -1 || 
            shortName.indexOf('dubai') !== -1 ||
            longName.indexOf('دبي') !== -1 ||
            shortName.indexOf('دبي') !== -1) {
            isDubai = true;
            break;
        }
    }

    return isDubai;
}

// Toggle confirm button state
function toggleConfirmButton(enable) {
    var btn = document.getElementById('confirmLocationBtn');
    if (!btn) return;

    btn.disabled = !enable;
    btn.style.opacity = enable ? '1' : '0.5';
    btn.style.cursor = enable ? 'pointer' : 'not-allowed';
    
    if (enable) {
        btn.style.backgroundColor = '#8B4A26';
        btn.classList.remove('btn-disabled');
    } else {
        btn.style.backgroundColor = '#999';
        btn.classList.add('btn-disabled');
    }
}

// Clear address fields when location is not in Dubai
function clearAddressFields() {
    // Clear main address fields
    var addressField = document.getElementById('delivery_address');
    if (addressField) addressField.value = '';
    
    var fullAddressField = document.getElementById('full_address');
    if (fullAddressField) fullAddressField.value = '';
    
    var altAddressField = document.querySelector('textarea[name="delivery_address"]');
    if (altAddressField) altAddressField.value = '';
    
    // Clear coordinate fields
    var latField = document.getElementById('address_lat');
    var lngField = document.getElementById('address_lng');
    if (latField) latField.value = '';
    if (lngField) lngField.value = '';
    
    var latFieldAlt = document.getElementById('lat');
    var lngFieldAlt = document.getElementById('lng');
    if (latFieldAlt) latFieldAlt.value = '';
    if (lngFieldAlt) lngFieldAlt.value = '';
    
    // Clear address component fields
    var streetField = document.querySelector('input[name="street"]');
    if (streetField) streetField.value = '';
    
    var vilaField = document.querySelector('input[name="vila"]');
    if (vilaField) vilaField.value = '';
    
    var landmarkField = document.querySelector('input[name="landmark"]');
    if (landmarkField) landmarkField.value = '';
    
    var cityField = document.getElementById('city');
    if (cityField) cityField.value = '';
    
    // Clear cityname (Emirate) field
    var citynameField = document.querySelector('input[name="cityname"]');
    if (citynameField) citynameField.value = '';
}

// Close modal on Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeMapModal();
    }
});

// Close modal when clicking outside
document.getElementById('mapModal')?.addEventListener('click', function(event) {
    if (event.target === this) {
        closeMapModal();
    }
});
</script>

