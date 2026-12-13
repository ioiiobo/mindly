/* =====================================================================
   MINDLY — main.js
   Chargé en « defer » par functions.php : quand ce code s'exécute,
   toute la page HTML est déjà lue.
   ===================================================================== */


/* ---------------------------------------------------------------------
   PAGE À PROPOS — Cartes de l'équipe (Sarah et Ioana)

   Chaque carte a deux états :
   - fermée : la photo et le nom ;
   - ouverte : la photo et la description.

   Ce fichier ajoute dans chaque carte un bouton flèche. Un clic sur la
   flèche (ou n'importe où sur la carte) ouvre ou ferme la carte.
   Le mouvement lui-même (1,5 s) est entièrement fait en CSS, dans
   apropos.css : ici, on ajoute ou on retire seulement la classe
   « est-ouverte ».

   Sans JavaScript, la carte montre tout (photo, nom et description) :
   le contenu reste lisible.
   --------------------------------------------------------------------- */

const cartesMembres = document.querySelectorAll('.carte-membre');

cartesMembres.forEach((carte, numero) => {
  const description = carte.querySelector('.membre-description');
  const titre = carte.querySelector('.membre-nom h3');

  // Sans description, il n'y a rien à dévoiler : on laisse la carte telle quelle.
  if (!description) {
    return;
  }

  // La description a besoin d'un identifiant pour que le bouton puisse dire
  // qu'il la contrôle (aria-controls).
  if (!description.id) {
    description.id = 'membre-description-' + (numero + 1);
  }

  const nom = titre ? titre.textContent.trim() : 'ce membre';

  // Le bouton flèche
  const bouton = document.createElement('button');
  bouton.type = 'button';
  bouton.className = 'membre-fleche';
  bouton.setAttribute('aria-controls', description.id);
  carte.appendChild(bouton);

  // Met la carte dans l'état demandé (true = ouverte).
  // Les lecteurs d'écran lisent seulement ce qui est visible :
  // le nom quand la carte est fermée, la description quand elle est ouverte.
  function changerEtat(ouverte) {
    carte.classList.toggle('est-ouverte', ouverte);
    bouton.setAttribute('aria-expanded', String(ouverte));
    bouton.setAttribute(
      'aria-label',
      (ouverte ? 'Masquer la présentation de ' : 'Lire la présentation de ') + nom
    );
    description.setAttribute('aria-hidden', String(!ouverte));
  }

  // État de départ : fermée. La classe « est-animee » active la mise en
  // page animée du CSS (elle n'est là que si ce code tourne).
  changerEtat(false);
  carte.classList.add('est-animee');

  // Un clic n'importe où sur la carte l'ouvre ou la ferme.
  // Au clavier, la touche Entrée ou Espace sur la flèche fait la même chose
  // (c'est un vrai bouton : le navigateur s'en occupe).
  carte.addEventListener('click', () => {
    changerEtat(!carte.classList.contains('est-ouverte'));
  });
});