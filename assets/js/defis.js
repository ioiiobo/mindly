/* =====================================================================
   PAGE DEFIS - Ouvrir et fermer les pop-ups
   Un lien "#ancre" ouvre le groupe .defi-popup qui porte cette ancre.
   On ferme avec la croix, la touche Echap ou un clic a cote de la boite.
   Une pop-up avec l'attribut data-ouvrir (Bravo) s'ouvre au chargement.
   ===================================================================== */

let dernierLien = null; // pour rendre le focus au bon bouton apres fermeture

function ouvrirPopup(popup, lien) {
  dernierLien = lien || null;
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

// 4. Pop-up Bravo : ouverte des le chargement, puis on nettoie l'adresse
//    (sinon elle se rouvrirait si on recharge la page)
const popupAuChargement = document.querySelector('.defi-popup[data-ouvrir]');
if (popupAuChargement) {
  ouvrirPopup(popupAuChargement, null);
  const adresse = new URL(window.location.href);
  adresse.searchParams.delete('defi-termine');
  window.history.replaceState(null, '', adresse);
}


// 5. Carrousel "Tes defis termines" : les fleches font defiler d'une carte
document.querySelectorAll('.defis-carrousel').forEach(function (carrousel) {
  const piste = carrousel.querySelector('.carrousel-piste');

  function defiler(sens) {
    const carte = piste.querySelector('li');
    const ecart = parseFloat(getComputedStyle(piste).columnGap) || 0;
    const pas = carte ? carte.getBoundingClientRect().width + ecart : piste.clientWidth;
    piste.scrollBy({ left: sens * pas, behavior: 'smooth' });
  }

  carrousel.querySelector('.carrousel-precedent').addEventListener('click', function () { defiler(-1); });
  carrousel.querySelector('.carrousel-suivant').addEventListener('click', function () { defiler(1); });
});