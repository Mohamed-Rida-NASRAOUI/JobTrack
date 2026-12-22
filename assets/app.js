// Demande une confirmation avant une suppression.
document.querySelectorAll('form[data-confirmer]').forEach((formulaire) => {
    formulaire.addEventListener('submit', (evenement) => {
        if (!confirm(formulaire.dataset.confirmer)) evenement.preventDefault();
    });
});

// Les filtres de la liste s'appliquent dès qu'on change une valeur.
document.querySelectorAll('[data-envoi-auto]').forEach((liste) => {
    liste.addEventListener('change', () => liste.form.submit());
});

// Passer au statut « Entretien » coche « Entretien obtenu ».
const caseEntretien = document.getElementById('entretien_obtenu');
if (caseEntretien) {
    const statut = document.getElementById('statut');
    statut.addEventListener('change', () => {
        if (statut.value === 'entretien') caseEntretien.checked = true;
    });
}
