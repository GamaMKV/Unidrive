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

    const depart = lieux[0];
    const arrivee = lieux[1];
    const url = `https://data.geopf.fr/navigation/itineraire?resource=bdtopo-osrm&start=${depart.lon},${depart.lat}&end=${arrivee.lon},${arrivee.lat}`;

    fetch(url)
        .then(reponse => {
            if (!reponse.ok) {
                throw new Error(`Erreur HTTP ${reponse.status}`);
            }
            return reponse.json();
        })
        .then(donnees => {
            const itineraire = L.geoJSON(donnees.geometry, {
                style: { color: 'blue', weight: 4 }
            }).addTo(carte);
            carte.fitBounds(itineraire.getBounds(), { padding: [40, 40] });
        })
        .catch(erreur => console.error('Impossible de charger l’itinéraire.', erreur));

    // Modif le pading si ca bug encore
    carte.fitBounds(points, { padding: [40, 40] });
}