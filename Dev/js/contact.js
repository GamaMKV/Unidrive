async function copierTexte(bouton) {
    try {
        await navigator.clipboard.writeText(bouton.dataset.copy);
        bouton.textContent = 'Copié !';
    } catch (error) {
        console.error('Impossible de copier le texte.', error);
        bouton.textContent = 'Copie impossible';
    }
}

document.addEventListener('click', event => {
    const bouton = event.target.closest('[data-copy]');
    if (bouton) {
        copierTexte(bouton);
    }
});
