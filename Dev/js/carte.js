const div = document.getElementById('carte');

if (div) {
    const lieux = JSON.parse(div.dataset.lieux);
    const carte = L.map('carte');

    // OpenStreetMap
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(carte);

    const points = [];
    lieux.forEach(lieu => {
        const point = [lieu.lat, lieu.lon];
        L.marker(point).addTo(carte).bindPopup(lieu.libelle);
        points.push(point);
    });

    L.polyline(points, { color: 'blue', weight: 2 }).addTo(carte);

    // Position de la map
    carte.fitBounds(points, { padding: [40, 40] });
}