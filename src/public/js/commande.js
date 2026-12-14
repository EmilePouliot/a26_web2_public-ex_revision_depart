document.addEventListener('DOMContentLoaded', initialiser);

function initialiser() {
	document.getElementById('formulaireTeleversementAJAX')
		.addEventListener('submit', gererSoumissionFormulaire);
}

async function gererSoumissionFormulaire(event) {
    event.preventDefault();
    event.stopPropagation();

    const formulaire = event.currentTarget;
    const idCommande = formulaire.dataset.idCommande;

    if (!formulaire.checkValidity()) {
		return;
	}

    const formData = new FormData(formulaire);

    try {
		const reponse = await fetch(
			'index.php?action=televerserFichiersCommandeAJAX&id=' + idCommande, {
				method: 'POST',
				body: formData
			});

        const donnees = await reponse.text();

        if (reponse.ok) {
            gererSuccessServeur(donnees, formulaire);
        } else {
            gererErreurServeur(donnees);
        }
    } catch (erreur) {
        gererErreurClient(erreur);
    }
}

function gererSuccessServeur(htmlSuccess, formulaire) {
    document.querySelector("ul#fichiers").innerHTML = htmlSuccess;

    formulaire.reset();
    formulaire.classList.remove('was-validated');
}

function gererErreurServeur(htmlErreur) {
    document.querySelector("#reponseAJAX").innerHTML = `
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        ${htmlErreur}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    `;
}

function gererErreurClient(erreur) {
    console.error("Erreur :", erreur);

    document.querySelector("#reponseAJAX").innerHTML = `
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        Une erreur est survenue. Veuillez réessayer plus tard.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    `;
}