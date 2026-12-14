const libraryMapElement = document.getElementById('library-map');

if (libraryMapElement && window.L) {
    
    const libraryCoordinates = [39.63804, 22.42068];
    const libraryMap = L.map(libraryMapElement, {
        scrollWheelZoom: false
    }).setView(libraryCoordinates, 16);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(libraryMap);

    L.marker(libraryCoordinates)
        .addTo(libraryMap)
        .bindPopup('<strong>Public Central Library of Larissa</strong><br>28ης Οκτωβρίου 9');
}
