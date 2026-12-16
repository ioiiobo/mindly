/* =====================================================================
   PAGE DEFIS - Ouvrir et fermer les pop-ups
   Un lien "#bravo-intro" ouvre le groupe .defi-popup dont l'ancre est
   "bravo-intro". On ferme avec la croix, la touche Echap ou un clic
   a cote de la boite.
   ===================================================================== */

let dernierLien = null; // pour rendre le focus au bon bouton apres fermeture

function ouvrirPopup(popup, lien) {
  dernierLien = lien;
  popup.classList.add('est-ouverte');
  document.body.classList.add('popup-ouverte');
  popup.querySelector('.defi-popup-fermer').focus();
}

function fermerPopup(popup) {
  popup.classList.remove('est-ouverte');
  document.body.classList.remove('popup-ouverte');
  if (dernierLien) dernierLien.focus();
}

// 1. On prepare chaque pop-up : role pour les lecteurs d'ecran + croix
document.querySelectorAll('.defi-popup').forEach(function (popup) {
  popup.setAttribute('role', 'dialog');
  popup.setAttribute('aria-modal', 'true');

  const boite = popup.querySelector('.defi-popup-boite') || popup;
  const croix = document.createElement('button');
  croix.type = 'button';
  croix.className = 'defi-popup-fermer';
  croix.setAttribute('aria-label', 'Fermer');
  croix.textContent = '\u00D7';
  boite.prepend(croix);

  croix.addEventListener('click', function () { fermerPopup(popup); });
  popup.addEventListener('click', function (e) {
    if (e.target === popup) fermerPopup(popup); // clic sur le fond sombre
  });
});

// 2. Un lien "#ancre" qui vise une pop-up l'ouvre
document.addEventListener('click', function (e) {
  const lien = e.target.closest('a[href^="#"]');
  if (!lien) return;
  const cible = document.getElementById(lien.getAttribute('href').slice(1));
  if (cible && cible.classList.contains('defi-popup')) {
    e.preventDefault();
    ouvrirPopup(cible, lien);
  }
});

// 3. Touche Echap
document.addEventListener('keydown', function (e) {
  if (e.key !== 'Escape') return;
  const ouverte = document.querySelector('.defi-popup.est-ouverte');
  if (ouverte) fermerPopup(ouverte);
});