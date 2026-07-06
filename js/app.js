// js/app.js

// ==========================================
// 1. RECHERCHE INSTANTANÉE
// ==========================================
document.getElementById('rechercheProduit').addEventListener('keyup', function(e) {
    const terme = e.target.value.toLowerCase();
    const lignes = document.querySelectorAll('#listeProduits tr');

    lignes.forEach(ligne => {
        const texteLigne = ligne.textContent.toLowerCase();
        if (texteLigne.includes(terme)) {
            ligne.style.display = '';
        } else {
            ligne.style.display = 'none';
        }
    });
});

// ==========================================
// 2. MISE À JOUR RAPIDE DU STOCK (AJAX)
// ==========================================
function modifierStock(idProduit, changement) {
    fetch('actions/modifier_stock.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: idProduit, changement: changement })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const badge = document.getElementById('badge-' + idProduit);
            badge.textContent = data.nouvelle_quantite;

            if (data.est_en_alerte) {
                badge.classList.remove('bg-success');
                badge.classList.add('bg-danger');
            } else {
                badge.classList.remove('bg-danger');
                badge.classList.add('bg-success');
            }
        } else {
            alert("Erreur : " + data.error);
        }
    })
    .catch(error => {
        console.error('Erreur lors de la requête:', error);
        alert("Impossible de joindre le serveur.");
    });
}

// ==========================================
// 3. GESTIONNAIRE D'ÉVÉNEMENTS EN CLIC GLOBAL
// ==========================================
document.addEventListener('click', function(e) {
    
    // --- Déclenchement de la Modification (✏️) ---
    const boutonModif = e.target.closest('.btn-modifier');
    if (boutonModif) {
        // Extraction propre des données stockées dans les attributs HTML data-*
        document.getElementById('mod_id').value = boutonModif.dataset.id;
        document.getElementById('mod_reference').value = boutonModif.dataset.reference;
        document.getElementById('mod_designation').value = boutonModif.dataset.designation;
        document.getElementById('mod_prix').value = boutonModif.dataset.prix;
        document.getElementById('mod_seuil').value = boutonModif.dataset.seuil;
        document.getElementById('mod_categorie').value = boutonModif.dataset.categorie;
        document.getElementById('mod_fournisseur').value = boutonModif.dataset.fournisseur;
        
        // Initialisation et affichage propre de la modale Bootstrap 5
        const modal = new bootstrap.Modal(document.getElementById('modalModifier'));
        modal.show();
    }

    // --- Déclenchement de la Suppression (🗑️) ---
    const boutonSuppr = e.target.closest('.btn-supprimer');
    if (boutonSuppr) {
        const idProduit = boutonSuppr.dataset.id;
        const designation = boutonSuppr.dataset.designation;

        if (confirm(`Voulez-vous vraiment supprimer le produit "${designation}" ?`)) {
            fetch('actions/supprimer_produit.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: idProduit })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Suppression visuelle immédiate de la ligne du tableau
                    boutonSuppr.closest('tr').remove();
                } else {
                    alert("Erreur : " + data.error);
                }
            })
            .catch(error => console.error('Erreur:', error));
        }
    }
});  
// Dynamisme JS par Khadidiatou Marry 
