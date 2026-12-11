async function copierTexte(bouton) {
    const texte = bouton.querySelector('.texte-centre');
    try {
        await navigator.clipboard.writeText(bouton.dataset.copy);
        texte.textContent = 'Copié !';
    } catch (error) {
        console.error('Impossible de copier le texte.', error);
        texte.textContent = 'Copie impossible';
    }
}

document.addEventListener('click', event => {
    const bouton = event.target.closest('[data-copy]');
    if (bouton) {
        copierTexte(bouton);
    }
});
