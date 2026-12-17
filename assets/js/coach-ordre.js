/* COACH : la fiche avec le plus de points s'affiche en premier.
   +1 si la difficulte correspond a la question 2, +1 si l'aide correspond a la question 3.
   L'IA choisit toujours les 3 fiches : on change seulement l'ordre d'affichage. */
(function () {
  // Chaque fiche (adresse de sa page) : [difficulte, aide], comme dans le tableur Coach-base
  const FICHES = {
    'fiche-tenue-associer-conseils': ['associer', 'conseils'],
    'fiche-tenue-associer-exemples': ['associer', 'exemples'],
    'fiche-tenue-inspiration-idees': ['inspiration', 'idees'],
    'fiche-tenue-inspiration-guide': ['inspiration', 'guide'],
    'fiche-gourde-sans-gourde-alternatives': ['sans-gourde', 'alternatives'],
    'fiche-gourde-sans-gourde-conseils': ['sans-gourde', 'conseils'],
    'fiche-gourde-oubli-gourde-astuces': ['oubli-gourde', 'astuces'],
    'fiche-gourde-oubli-gourde-guide': ['oubli-gourde', 'guide'],
    'fiche-sac-sans-sac-alternatives': ['sans-sac', 'alternatives'],
    'fiche-sac-sans-sac-conseils': ['sans-sac', 'conseils'],
    'fiche-sac-oubli-sac-astuces': ['oubli-sac', 'astuces'],
    'fiche-sac-oubli-sac-guide': ['oubli-sac', 'guide'],
    'fiche-appareils-nettoyer-guide': ['nettoyer', 'guide'],
    'fiche-appareils-nettoyer-precautions': ['nettoyer', 'precautions'],
    'fiche-appareils-sans-materiel-materiel': ['sans-materiel', 'materiel'],
    'fiche-appareils-sans-materiel-conseils': ['sans-materiel', 'conseils'],
    'fiche-conserver-guide-conservation': ['conserver', 'guide-conservation'],
    'fiche-conserver-recapitulatif': ['conserver', 'recapitulatif'],
    'fiche-conserver-frigo-methode': ['frigo', 'methode'],
    'fiche-conserver-frigo-checklist': ['frigo', 'checklist'],
    'fiche-marketing-reconnaitre-observation': ['reconnaitre', 'observation'],
    'fiche-marketing-reconnaitre-grille': ['reconnaitre', 'grille'],
    'fiche-marketing-sans-pub-pistes': ['sans-pub', 'pistes'],
    'fiche-marketing-sans-pub-guide-recherche': ['sans-pub', 'guide-recherche']
  };

  // Le dernier morceau de l'adresse du lien "Voir la fiche"
  function nomDeLaFiche(adresse) {
    try {
      return new URL(adresse, window.location.href).pathname.split('/').filter(Boolean).pop() || '';
    } catch (e) {
      return '';
    }
  }

  function reponse(coach, nom) {
    const choix = coach.querySelector('input[name="' + nom + '"]:checked');
    return choix ? choix.value : '';
  }

  function remettreEnOrdre(coach) {
    const zone = coach.querySelector('.ecologis__cartes');
    if (!zone) return;
    const difficulte = reponse(coach, 'q2');
    const aide = reponse(coach, 'q3');
    const cartes = Array.from(zone.querySelectorAll(':scope > .ecologis__carte'));

    const notes = cartes.map(function (carte, rang) {
      const lien = carte.querySelector('a.ecologis__lien');
      const fiche = FICHES[nomDeLaFiche(lien ? lien.href : '')] || [];
      let points = 0;
      if (fiche[0] === difficulte) points++;
      if (fiche[1] === aide) points++;
      return { carte: carte, points: points, rang: rang };
    });

    // Plus de points d'abord ; a egalite, on garde l'ordre de l'IA
    notes.sort(function (a, b) {
      return b.points - a.points || a.rang - b.rang;
    });

    // Deja dans le bon ordre : on ne touche a rien
    if (notes.every(function (n, i) { return n.carte === cartes[i]; })) return;
    notes.forEach(function (n) { zone.appendChild(n.carte); });
  }

  document.querySelectorAll('.ecologis[data-ecologis="coach"]').forEach(function (coach) {
    const resultat = coach.querySelector('.ecologis__resultat');
    if (!resultat) return;
    // Des que les propositions arrivent, on les remet en ordre
    new MutationObserver(function () {
      remettreEnOrdre(coach);
    }).observe(resultat, { childList: true, subtree: true });
  });
})();