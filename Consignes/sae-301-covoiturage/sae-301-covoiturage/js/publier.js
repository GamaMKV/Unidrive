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

    ['depart', 'arrivee'].forEach(champ => {
        const select = document.querySelector(`select[name="${champ}"]`);
        const bloc = document.getElementById('nouveau-' + champ);
        const maj = () => { bloc.style.display = select.value === 'nouveau' ? '' : 'none'; };
        select.addEventListener('change', maj);
        maj();
    });
});
