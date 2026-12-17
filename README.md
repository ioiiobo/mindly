# mindly

Site en ligne : https://mindly.emu.isfsc.be

## Note d'intention

Notre projet sensibilise les utilisateurs à la surconsommation et les encourage à adopter des habitudes plus responsables. Grâce à une plateforme interactive, ils s’informent sur les enjeux et passent à l’action via des défis et objectifs simples à relever au quotidien.

## Équipe et répartition des tâches

| Personne | Rôle principal | Tâches | GitHub |
|---|---|---|---|
| Ioana Bogos | Graphiste / Développeuse web | Identité visuelle, maquettes graphiques, intégration et développement du thème | https://github.com/ioiiobo |
| Sarah Mhamdia | Cheffe de projet / Architecte de l'information | Organisation du projet, suivi de l'avancement, structure et organisation des contenus | https://github.com/sarahfosf |
| Ensemble | Conception et validation | Brainstorming, choix graphiques, tests, corrections, préparation de la présentation finale | Toute l'équipe |
| Enseignants | DFEF / DIA | Suivi pédagogique | |

## Outils

- **WordPress** sur le serveur de l'école (https://mindly.emu.isfsc.be), thème parent Twenty Twenty-Five, thème enfant « Mindly ».
- **GitHub** et **GitHub Desktop** : dépôt, branches, commits, pull requests, issues.
- **Visual Studio Code** pour modifier les fichiers.
- **FileZilla** (SFTP) pour envoyer les fichiers du thème sur le serveur.
- **Figma** pour les maquettes.
- **Lighthouse**, **WAVE** et le **validateur W3C** pour l'audit.

Extensions WordPress : Eco IA (coach, fournie par le cours DIA), Profile Builder (inscription et connexion), Fluent Forms (contact), Complianz (cookies), Wordfence (sécurité).

## Installation et mise en ligne

1. Le thème enfant est dans `wp-content/themes/mindly/` sur le serveur.
2. On travaille dans une branche, puis on fusionne dans `main` par une pull request.
3. On envoie les fichiers modifiés sur le serveur avec FileZilla (jamais le dossier `.git`), puis on recharge la page avec Ctrl + F5.
4. Pour supprimer un fichier CSS, il faut le supprimer **dans le dépôt et sur le serveur** : `functions.php` charge tous les fichiers présents dans le dossier du serveur.

Ce qui est modifié dans Apparence › Éditeur est enregistré dans la base de données du serveur, pas dans le dépôt.

## Arborescence du thème enfant

```
mindly/
├── README.md
├── style.css               en-tête du thème enfant
├── theme.json              couleurs, polices, espacements, arrondis (design tokens)
├── functions.php           chargement du CSS et du JS, page Défis, traductions
├── index.html              structure HTML de départ (commande 3)
├── templates/
│   └── page-fiche.html     modèle des fiches du coach
├── docs/                   fiche technique, maquettes HTML
└── assets/
    ├── css/components/     un fichier CSS par page ou composant (chargés automatiquement)
    │   ├── buttons.css     survol des boutons de tout le site
    │   ├── focus.css       focus clavier de tout le site
    │   └── …               accueil, coach, defis, header, footer, theme…
    ├── js/
    │   ├── main.js         cartes de l'équipe (À propos)
    │   ├── quiz.js         quiz des pages thème
    │   └── defis.js        pop-ups et carrousel de la page Défis
    ├── fonts/              Manrope et Roboto en woff2
    └── img/                logo, icônes, images des défis
```

`functions.php` charge tous les fichiers de `assets/css/components/` avec `glob()`, par ordre alphabétique : pour ajouter un composant, il suffit de créer son fichier.

## Interactions

| Où | Interaction | Fichier |
|---|---|---|
| Tout le site | Menu responsive (bouton ☰ sur mobile) | bloc Navigation de WordPress, `header.css` |
| Tout le site | Bandeau de cookies (accepter, refuser, préférences) | extension Complianz |
| Pages thème | Quiz : une question à la fois, correction et score. Sans JavaScript, les 3 questions restent visibles | `quiz.js`, `theme.css` |
| À propos | Cartes de l'équipe : un bouton ouvre ou ferme la présentation (`aria-expanded`). Sans JavaScript, tout est visible | `main.js`, `apropos.css` |
| Défis | Pop-ups des défis : ouverture par un lien, fermeture par la croix, la touche Échap ou un clic à côté. Le focus revient sur le bouton d'origine (`role="dialog"`, `aria-modal`) | `defis.js` |
| Défis | Pop-up « Bravo » après un défi terminé, carrousel « Tes défis terminés », message « Tu as déjà réussi ce défi ! » lu par les lecteurs d'écran (`aria-live`) | `defis.js` |
| Défis | Contenu selon la connexion (classes `si-connecte` / `si-deconnecte`), défis terminés enregistrés dans le profil du membre, niveaux et progression | `functions.php` |
| Coach | Formulaire de 3 questions fermées, envoyé à l'IA (voir le contrat ci-dessous) | extension Eco IA, `coach.css` |
| Contact | Formulaire de contact | Fluent Forms, `contact.css` |

### Micro-interactions

| Micro-interaction | But | Durée | Propriétés | Mode réduit |
|---|---|---|---|---|
| Coach : la question arrive par la gauche, les réponses par la droite, une par une | Guider (comme une conversation) | 0,45 s et 0,4 s | `transform`, `opacity` | Coupée |
| Coach : la réponse choisie fait un petit « pop » | Récompenser (« ça a marché ») | 0,3 s | `transform` | Coupée |
| Coach : les 3 propositions apparaissent l'une après l'autre | Informer (l'arrivée du résultat) | 0,5 s | `transform`, `opacity` | Coupée |
| Défis : la vignette d'un défi se soulève au survol et au clavier | Guider (« c'est cliquable ») | 0,2 s | `transform` | À ajouter (#40) |

### Survol et focus clavier

Réglés à un seul endroit pour tout le site :

- **Survol** (`buttons.css`) : sur un fond clair, les couleurs du bouton s'inversent ; sur un fond de couleur, le bouton n'a plus de remplissage, seulement un contour. Jamais de cadre au survol.
- **Clavier** (`focus.css`) : les boutons prennent leurs couleurs de survol avec une bordure rose ; les liens deviennent roses ; les autres éléments (logo, flèches, cartes, champs) ont un cadre rose arrondi. Au clic de souris, aucun cadre.

## Contrat JSON du coach IA

L'extension Eco IA (cours DIA) appelle le modèle. La page envoie les réponses du formulaire et affiche les propositions reçues.

**Demande** : `POST /wp-json/eco-ia/v1/equipe`, en-têtes `Content-Type: application/json` et `X-WP-Nonce` (sécurité de WordPress).

```json
{
  "fonction": "coach",
  "entrees": {
    "q1": "gourde",
    "q2": "oubli-gourde",
    "q3": "conseils"
  },
  "mode": "ia"
}
```

- `q1` : le défi qui pose problème (`tenue`, `gourde`, `sac`, `appareils`, `conserver`, `marketing`)
- `q2` : la difficulté rencontrée (12 choix, par exemple `oubli-gourde`)
- `q3` : l'aide souhaitée (par exemple `conseils`, `exemples`, `idees`, `guide`)

Pas de champ libre : on n'envoie ni nom ni adresse e-mail.

**Réponse** :

```json
{
  "source": "ia",
  "resultat": {
    "message": "Message d'encouragement écrit par l'IA",
    "propositions": [
      {
        "emoji": "💧",
        "titre": "Titre de la proposition",
        "en_bref": "Résumé",
        "pour_vous": "Pourquoi elle correspond à vos réponses",
        "precaution": "Précaution éventuelle",
        "url": "https://mindly.emu.isfsc.be/fiche-…/"
      }
    ]
  }
}
```

`source` vaut `ia` (réponse de l'IA), `simule` (version sans IA) ou `plan-b` (l'IA n'a pas répondu).

**Les 4 états**

| État | Ce que voit la personne |
|---|---|
| Chargement | Bouton désactivé « Recherche en cours… » et message « Le coach prépare vos propositions… » |
| Affiché | 3 cartes de propositions, avec la mention « Choisi et rédigé avec une IA (Claude) » et « Message écrit par l'IA » |
| Plan B | Si l'IA ne répond pas (10 s côté serveur), des propositions choisies par des règles fixes, avec le message « Propositions choisies sans IA » |
| Erreur | Après 15 s sans réponse ou sans connexion : message d'erreur et bouton « Réessayer » |

Le texte reçu est affiché avec `textContent` (jamais `innerHTML`). La clé de l'API est enregistrée dans les réglages de WordPress, jamais dans le code ni dans le dépôt.


## Conventions

- Ne pas travailler directement dans `main`.
- Une tâche = une issue et une branche : `feature/…` pour une nouveauté, `fix/…` pour une correction, `chore/…` pour du rangement.
- Noms des branches en minuscules, sans espace ni accent.
- Messages de commits explicites en français, par exemple : `fix: focus clavier centralisé`.
- Ouvrir une pull request vers `main`, avec une description des changements et des vérifications.
- Un autre membre de l'équipe relit et approuve avant la fusion. L'auteur ne valide pas lui-même sa PR.
- Aucun mot de passe ni clé dans le dépôt.
- Le code produit avec l'aide d'une IA est signalé dans le commit, et son autrice doit le comprendre.

## Usage de l'IA

- La fonction Coach utilise une IA (Claude, d'Anthropic) par l'extension Eco IA du cours DIA.
- Une partie du code CSS (focus, survol des boutons) et de ce README a été rédigée avec l'aide de Claude, puis relue et comprise par l'équipe.