document.addEventListener('DOMContentLoaded', () => {
    const sectionRegulier = document.getElementById('section-regulier');
    const sectionRetour = document.getElementById('section-retour');

    function majRegulier() {
        const v = document.querySelector('input[name="type_trajet"]:checked');
        sectionRegulier.style.display = (v && v.value === 'regulier') ? '' : 'none';
    }
    function majRetour() {
        const v = document.querySelector('input[name="aller_retour"]:checked');
        sectionRetour.style.display = (v && v.value === 'oui') ? '' : 'none';
    }
    document.querySelectorAll('input[name="type_trajet"]').forEach(r => r.addEventListener('change', majRegulier));
    document.querySelectorAll('input[name="aller_retour"]').forEach(r => r.addEventListener('change', majRetour));
    majRegulier();
    majRetour();

    const placesInput = document.getElementById('places');
    const placesDisplay = document.getElementById('places-affichage');
    document.querySelectorAll('[data-places-delta]').forEach(button => {
        button.addEventListener('click', () => {
            const min = Number(placesInput.dataset.min);
            const max = Number(placesInput.dataset.max);
            const current = Number.parseInt(placesInput.value, 10);
            const value = Number.isFinite(current) ? current : min;
            const delta = Number(button.dataset.placesDelta);
            const places = Math.max(min, Math.min(max, value + delta));
            placesInput.value = String(places);
            placesDisplay.textContent = String(places);
        });
    });
});
