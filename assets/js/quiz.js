/* =====================================================================
   PAGES THÈME — Le quiz
   Sans JavaScript : les 3 questions restent visibles.
   Avec JavaScript : une question à la fois, correction et score.
   ===================================================================== */

const quiz = document.querySelector('.quiz');

// Ce code ne s'exécute que sur les pages qui ont un quiz.
if (quiz) {
  // On prévient le CSS que le JavaScript fonctionne.
  quiz.classList.add('quiz-actif');

  const etapes = quiz.querySelectorAll('.quiz-etape'); // les 3 questions
  let numero = 0;  // la question affichée (0 = la 1re)
  let score = 0;   // le nombre de bonnes réponses

  // 1. La zone des messages. aria-live : les lecteurs d'écran la lisent à voix haute.
  const message = document.createElement('p');
  message.className = 'quiz-message';
  message.setAttribute('aria-live', 'polite');

  // 2. Le bouton « Question suivante », caché au départ.
  const suivant = document.createElement('button');
  suivant.type = 'button';
  suivant.className = 'quiz-suivant';
  suivant.textContent = 'Question suivante';
  suivant.hidden = true;

  // On les place juste après la dernière question.
  etapes[etapes.length - 1].after(message, suivant);

  // 3. On prépare chaque question.
  etapes.forEach(function (etape, i) {
    etape.hidden = (i !== 0); // seule la 1re est visible

    etape.querySelectorAll('.wp-block-button__link').forEach(function (reponse) {
      // Les réponses n'ont pas de lien : on dit que ce sont des boutons
      // et on les rend atteignables avec la touche Tab.
      reponse.setAttribute('role', 'button');
      reponse.setAttribute('tabindex', '0');

      reponse.addEventListener('click', function () {
        repondre(etape, reponse);
      });
      // Entrée ou Espace = clic, pour le clavier.
      reponse.addEventListener('keydown', function (evenement) {
        if (evenement.key === 'Enter' || evenement.key === ' ') {
          evenement.preventDefault();
          repondre(etape, reponse);
        }
      });
    });
  });

  // 4. Quand on choisit une réponse.
  function repondre(etape, reponse) {
    // Déjà répondu ? On ne fait plus rien.
    if (etape.classList.contains('est-repondue')) return;
    etape.classList.add('est-repondue');

    const reponses = Array.from(etape.querySelectorAll('.wp-block-button__link'));
    const bonne = etape.querySelector('.bonne-reponse .wp-block-button__link');

    if (reponse === bonne) {
      score = score + 1;
      reponse.classList.add('est-juste');
      message.textContent = 'Bonne réponse !';
    } else {
      reponse.classList.add('est-faux');
      if (bonne) {
        bonne.classList.add('est-juste'); // on montre quand même la bonne
        // Sa lettre : 0 → a, 1 → b, 2 → c
        const lettre = 'abcdefgh'[reponses.indexOf(bonne)];
        message.textContent = 'Mauvaise réponse. La bonne réponse était la ' + lettre + '.';
      }
    }

    // Les réponses de cette question sont maintenant désactivées.
    reponses.forEach(function (r) {
      r.setAttribute('aria-disabled', 'true');
    });

    if (numero < etapes.length - 1) {
      suivant.hidden = false; // il reste des questions
    } else {
      // Dernière question : le score.
      const mots = (score > 1) ? ' bonnes réponses' : ' bonne réponse';
      message.textContent += ' Tu as ' + score + mots + ' sur ' + etapes.length + '.';
    }
  }

  // 5. « Question suivante ».
  suivant.addEventListener('click', function () {
    etapes[numero].hidden = true;
    numero = numero + 1;
    etapes[numero].hidden = false;
    message.textContent = '';
    suivant.hidden = true;
    etapes[numero].querySelector('.wp-block-button__link').focus();
  });
}