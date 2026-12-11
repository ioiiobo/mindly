/* =====================================================================
   MINDLY — main.js
   Chargé en « defer » par functions.php : quand ce code s'exécute,
   toute la page HTML est déjà lue.
   ===================================================================== */


/* ---------------------------------------------------------------------
   PAGE À PROPOS — Profils de l'équipe
   Trois panneaux (Équipe, Sarah, Ioana) : un seul est visible.
   Les portraits de côté sont des liens (#equipe, #sarah, #ioana).

   Animation (comme le « Smart animate » de Figma, 0,5 s) :
   chaque photo glisse de son ancienne place vers sa nouvelle place,
   en tournant et en s'éclairant ou s'assombrissant, pendant que
   le texte change en fondu.

   Technique « FLIP » :
   1. on mesure où est chaque photo AVANT le changement ;
   2. on change de panneau ;
   3. on mesure où est chaque photo APRÈS ;
   4. on fait partir chaque photo de son ancienne place et on l'anime
      jusqu'à la nouvelle.
   --------------------------------------------------------------------- */

const equipe = document.querySelector('.apropos-equipe');

// Ce code ne s'exécute que sur la page qui contient la section équipe.
if (equipe) {
  const panneaux = equipe.querySelectorAll('.equipe-panneau');
  const DUREE = 500;                                   // 0,5 s, comme dans Figma
  const COURBE = 'cubic-bezier(0.42, 0, 0.58, 1)';     // « ease in and out » de Figma

  // Les personnes qui ont demandé moins d'animations n'en ont pas.
  const moinsAnimations = window.matchMedia('(prefers-reduced-motion: reduce)');

  // Le panneau actuellement visible.
  function panneauVisible() {
    return equipe.querySelector('.equipe-panneau:not([hidden])');
  }

  // Qui est sur cette photo ? Le portrait du centre représente la personne
  // du panneau ; un portrait de côté, la personne vers qui son lien mène.
  function personne(photo) {
    if (photo.classList.contains('portrait-centre')) {
      return photo.closest('.equipe-panneau').id;
    }
    const lien = photo.querySelector('a');
    return lien ? lien.getAttribute('href').slice(1) : null;
  }

  // Mesure la position, la taille, la rotation et la luminosité de
  // chaque photo d'un panneau.
  function mesurer(panneau) {
    const mesures = {};
    panneau.querySelectorAll('.portrait-centre, .portrait-gauche, .portrait-droite').forEach((photo) => {
      const cadre = photo.getBoundingClientRect();
      const styleImage = getComputedStyle(photo.querySelector('img'));
      const rotation = getComputedStyle(photo).rotate;
      mesures[personne(photo)] = {
        x: cadre.left + cadre.width / 2,              // centre de la photo
        y: cadre.top + cadre.height / 2,
        largeur: photo.offsetWidth,
        rotation: rotation === 'none' ? '0deg' : rotation,
        filtre: styleImage.filter,
      };
    });
    return mesures;
  }

  // Affiche le panneau demandé et cache les autres (sans animation).
  function montrer(id) {
    panneaux.forEach((panneau) => {
      panneau.hidden = panneau.id !== id;
    });
  }

  // Change de panneau avec l'animation.
  function changerPanneau(id) {
    const ancien = panneauVisible();
    const nouveau = document.getElementById(id);
    if (!nouveau || ancien === nouveau) {
      return;
    }

    if (moinsAnimations.matches || !ancien) {
      montrer(id);
    } else {
      // 1. Avant
      const avant = mesurer(ancien);
      const hauteurAvant = equipe.offsetHeight;

      // 2. Changement
      montrer(id);

      // 3. Après
      const apres = mesurer(nouveau);
      const hauteurApres = equipe.offsetHeight;

      // 4. Chaque photo part de son ancienne place
      nouveau.querySelectorAll('.portrait-centre, .portrait-gauche, .portrait-droite').forEach((photo) => {
        const qui = personne(photo);
        const de = avant[qui];
        const vers = apres[qui];
        if (!de || !vers) {
          return;
        }

        photo.animate(
          [
            {
              translate: (de.x - vers.x) + 'px ' + (de.y - vers.y) + 'px',
              scale: de.largeur / vers.largeur,
              rotate: de.rotation,
            },
            { translate: '0px 0px', scale: 1, rotate: vers.rotation },
          ],
          { duration: DUREE, easing: COURBE }
        );

        photo.querySelector('img').animate(
          [{ filter: de.filtre }, { filter: vers.filtre }],
          { duration: DUREE, easing: COURBE }
        );
      });

      // Le texte apparaît en fondu, un peu après le début du mouvement
      nouveau.querySelectorAll('h2, p').forEach((texte) => {
        texte.animate(
          [{ opacity: 0 }, { opacity: 1 }],
          { duration: DUREE * 0.7, delay: DUREE * 0.3, easing: COURBE, fill: 'backwards' }
        );
      });

      // La hauteur de la section suit le texte, sans saut
      equipe.animate(
        [{ height: hauteurAvant + 'px' }, { height: hauteurApres + 'px' }],
        { duration: DUREE, easing: COURBE }
      );
    }

    // Le focus va sur le nom de la personne : au clavier ou avec un
    // lecteur d'écran, on sait ce qui vient de s'afficher.
    const titre = nouveau.querySelector('h2');
    if (titre) {
      titre.setAttribute('tabindex', '-1');
      titre.focus({ preventScroll: true });
    }
  }

  // Clic sur un portrait de côté.
  equipe.addEventListener('click', (evenement) => {
    const lien = evenement.target.closest('a[href^="#"]');
    if (!lien) {
      return;
    }

    const id = lien.getAttribute('href').slice(1);
    const cible = document.getElementById(id);

    // On ne réagit qu'aux liens qui mènent vers un panneau de la section.
    if (!cible || !cible.classList.contains('equipe-panneau')) {
      return;
    }

    evenement.preventDefault(); // pas de saut de page
    changerPanneau(id);
  });

  // Au chargement : le panneau demandé dans l'adresse (ex. …/a-propos/#sarah),
  // sinon celui de l'équipe. Pas d'animation à ce moment-là.
  const demande = window.location.hash.slice(1);
  const panneauDemande = demande ? document.getElementById(demande) : null;

  if (panneauDemande && panneauDemande.classList.contains('equipe-panneau')) {
    montrer(demande);
  } else {
    montrer('equipe');
  }
}
