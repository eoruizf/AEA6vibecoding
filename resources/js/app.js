import 'leaflet/dist/leaflet.css';
import L from 'leaflet';
import { initializeAsyncForms } from './notifications';
import { initializeAsyncComments } from './async-comments';
import { initializeAsyncInteractions } from './async-interactions';
import { initializeAsyncRatings } from './async-ratings';

document.documentElement.classList.add('js');
initializeAsyncForms();
initializeAsyncInteractions();
initializeAsyncComments();
initializeAsyncRatings();

const navigationToggle = document.querySelector('.nav-toggle');
const navigationPanel = document.getElementById('main-navigation');

if (navigationToggle && navigationPanel) {
    const closeNavigation = () => {
        navigationPanel.classList.remove('is-open');
        navigationToggle.setAttribute('aria-expanded', 'false');
        navigationPanel.querySelectorAll('details[open]').forEach((dropdown) => {
            dropdown.open = false;
        });
    };

    navigationToggle.addEventListener('click', () => {
        const isOpen = navigationToggle.getAttribute('aria-expanded') === 'true';

        if (isOpen) {
            closeNavigation();
            return;
        }

        navigationToggle.setAttribute('aria-expanded', 'true');
        navigationPanel.classList.add('is-open');
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') {
            return;
        }

        const openDropdown = event.target instanceof Element
            ? event.target.closest('#main-navigation details[open]')
            : null;

        if (openDropdown) {
            openDropdown.open = false;
            openDropdown.querySelector('summary').focus();
            return;
        }

        if (navigationPanel.classList.contains('is-open')) {
            closeNavigation();
            navigationToggle.focus();
        }
    });

    document.addEventListener('click', (event) => {
        if (!navigationPanel.contains(event.target) && !navigationToggle.contains(event.target)) {
            closeNavigation();
            return;
        }

        navigationPanel.querySelectorAll('details[open]').forEach((dropdown) => {
            if (!dropdown.contains(event.target)) {
                dropdown.open = false;
            }
        });
    });
}

const mapElement = document.getElementById('pawcare-map');

if (mapElement) {
    const mapDataElement = document.getElementById('pawcare-map-data');
    const mapData = mapDataElement ? JSON.parse(mapDataElement.textContent) : { parks: [], veterinaryCenters: [] };

    const map = L.map(mapElement).setView([41.5400, 2.0800], 11);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19,
    }).addTo(map);

    const markerGroups = {
        park: L.featureGroup(),
        veterinary: L.featureGroup(),
    };

    function validCoordinates(place) {
        const latitude = Number(place.latitude);
        const longitude = Number(place.longitude);

        return Number.isFinite(latitude)
            && Number.isFinite(longitude)
            && latitude >= -90
            && latitude <= 90
            && longitude >= -180
            && longitude <= 180;
    }

    function createMarkerIcon(type) {
        return L.divIcon({
            className: '',
            html: `<span class="paw-marker ${type}" aria-hidden="true">${type === 'park' ? '🐕' : '🏥'}</span>`,
            iconSize: [42, 42],
            iconAnchor: [21, 42],
            popupAnchor: [0, -38],
        });
    }

    function createPopup(place, type) {
        const popup = document.createElement('div');
        popup.className = 'paw-popup';

        if (place.image_url) {
            const image = document.createElement('img');
            image.alt = place.name || '';
            image.addEventListener('error', () => {
                image.src = place.image_fallback_url;
            }, { once: true });
            image.src = place.image_url;
            popup.appendChild(image);
        }

        const title = document.createElement('h3');
        title.textContent = place.name || 'Lugar sin nombre';
        popup.appendChild(title);

        if (place.address) {
            const address = document.createElement('p');
            address.textContent = [place.address, place.city].filter(Boolean).join(', ');
            popup.appendChild(address);
        }

        if (type === 'park' && place.description) {
            const description = document.createElement('p');
            description.textContent = place.description;
            popup.appendChild(description);
        }

        if (type === 'veterinary') {
            if (place.description) {
                const description = document.createElement('p');
                description.textContent = place.description;
                popup.appendChild(description);
            }

            if (place.phone) {
                const phone = document.createElement('p');
                phone.textContent = `Teléfono: ${place.phone}`;
                popup.appendChild(phone);
            }
        }

        if (place.show_url) {
            const link = document.createElement('a');
            link.href = place.show_url;
            link.textContent = 'Ver detalles';
            popup.appendChild(link);
        }

        return popup;
    }

    function addMarkers(places, type) {
        places.forEach((place) => {
            if (!validCoordinates(place)) {
                return;
            }

            const marker = L.marker(
                [Number(place.latitude), Number(place.longitude)],
                { icon: createMarkerIcon(type) },
            );
            marker.bindPopup(createPopup(place, type));
            markerGroups[type].addLayer(marker);
        });
    }

    addMarkers(mapData.parks, 'park');
    addMarkers(mapData.veterinaryCenters, 'veterinary');

    markerGroups.park.addTo(map);
    markerGroups.veterinary.addTo(map);

    const allMarkers = L.featureGroup([markerGroups.park, markerGroups.veterinary]);
    if (allMarkers.getBounds().isValid()) {
        map.fitBounds(allMarkers.getBounds(), { padding: [24, 24], maxZoom: 13 });
    }

    document.querySelectorAll('.map-filter').forEach((button) => {
        button.addEventListener('click', () => {
            document.querySelectorAll('.map-filter').forEach((item) => item.classList.remove('active'));
            button.classList.add('active');

            const filter = button.dataset.filter;
            document.querySelectorAll('.map-filter').forEach((item) => {
                item.setAttribute('aria-pressed', String(item === button));
            });

            if (filter === 'all' || filter === 'park') {
                if (!map.hasLayer(markerGroups.park)) {
                    markerGroups.park.addTo(map);
                }
            } else {
                map.removeLayer(markerGroups.park);
            }

            if (filter === 'all' || filter === 'veterinary') {
                if (!map.hasLayer(markerGroups.veterinary)) {
                    markerGroups.veterinary.addTo(map);
                }
            } else {
                map.removeLayer(markerGroups.veterinary);
            }

            const visibleGroup = filter === 'park'
                ? markerGroups.park
                : filter === 'veterinary'
                    ? markerGroups.veterinary
                    : L.featureGroup([markerGroups.park, markerGroups.veterinary]);

            if (visibleGroup.getBounds().isValid()) {
                map.fitBounds(visibleGroup.getBounds(), { padding: [24, 24], maxZoom: 13 });
            }
        });
    });

    window.setTimeout(() => map.invalidateSize(), 100);
}
