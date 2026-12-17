# Fiche technique : Mindly

**Équipe :** Ioana Bogos & Sarah Mhamdia
**Projet :** EMU2 – Eco-challenge
**Site en ligne :** https://mindly.emu.isfsc.be
**Dépôt GitHub :** https://github.com/ioiiobo/mindly

## 1. Présentation

Mindly sensibilise les jeunes adultes francophones (18 à 30 ans, débutants dans la démarche écologique) à la surconsommation. Les utilisateurs s'informent sur les enjeux (mini-articles, vidéos, quiz), puis passent à l'action grâce à de petits défis. Une fois membres, ils suivent leur progression, montent de niveau et peuvent demander de l'aide à un coach IA quand ils bloquent sur un défi.

**Environnement :**
- WordPress, thème enfant `mindly` de Twenty Twenty-Five ;
- HTML / CSS / JavaScript / PHP, base de données MySQL ;
- site de travail en local (LocalWP), site en ligne sur le serveur de l'ISFSC ;
- VS Code, GitHub (GitHub Desktop, branches et Pull Requests), FileZilla pour envoyer les fichiers du thème sur le serveur ;
- extensions : Profile Builder (inscription et connexion), Eco IA (coach IA, cours Déploiement IA).

## 2. Pages à produire

| Page | Quoi ? | Comment ? | Pourquoi ? |
|---|---|---|---|
| Accueil | Bannière, chiffres clés, Mindly en trois étapes (s'informer, comprendre, agir), dernières actualités, thèmes, fonctionnement des défis | Page WordPress définie comme page d'accueil, style dans `accueil.css` | Accueillir le visiteur et lui donner une vision globale du concept |
| À propos | L'équipe (cartes membres qui s'ouvrent), pourquoi on a créé Mindly, nos missions | Page WordPress + `main.js` pour ouvrir et fermer les cartes | Créer la confiance : l'utilisateur sait qui est derrière le projet |
| Comprendre | 5 thèmes : vêtements, plastique, appareils électroniques, gaspillage alimentaire, publicité et achats impulsifs. Chaque thème propose une partie Lire, Voir et Jouer (article, vidéo, quiz) | Page parente + 5 pages enfants (une par thème) | S'informer de différentes manières : lire, regarder, jouer |
| Actualités | Un article « À la une » et les derniers articles sur la surconsommation | Articles WordPress affichés avec des boucles de requête (article épinglé + 12 derniers articles) | Suivre l'actualité sur la surconsommation |
| Défis | Visiteur : 1 défi d'introduction et une invitation à créer un compte. Membre : les défis disponibles selon son niveau, les défis terminés et sa progression | Page WordPress dont le contenu change selon la connexion, codes courts PHP du thème | Passer à l'action et donner envie de créer un compte |
| Coach | 3 questions à choix, puis 3 propositions de fiches avec un conseil personnalisé | Page réservée aux membres, code court de l'extension Eco IA | Aider la personne qui bloque sur un défi |
| Comment fonctionne notre coach ? | Explication du coach, de l'IA utilisée et des données envoyées | Page WordPress | Être transparent sur l'usage de l'IA |
| Fiches (24) | Une fiche par solution : conseil, précaution éventuelle, source et date de vérification | Pages WordPress avec le modèle « Fiche » (`page-fiche.html` + `fiche.css`) | Donner des conseils sourcés, vers lesquels le coach renvoie |
| Précautions | Les précautions à respecter (hygiène, sécurité électrique, alimentation) | Page WordPress | Éviter qu'un conseil mette l'utilisateur en danger |
| Données personnelles | Quelles données sont envoyées au coach IA et pourquoi | Page WordPress | Respecter la vie privée et informer l'utilisateur |
| Mentions légales | Éditeur du site, hébergement, utilisation de l'IA | Page WordPress | Obligation légale et transparence |
| Contact | Formulaire de contact et informations | Page WordPress avec le modèle « Page sans titre » | Permettre aux utilisateurs de nous écrire |
| Connexion | Formulaire : pseudo + mot de passe | Extension Profile Builder (textes traduits en français dans `functions.php`) | Accéder à ses défis, à son niveau et au coach |
| Inscription | Formulaire : pseudo + e-mail + mot de passe | Extension Profile Builder (rôle « Abonné ») | Rejoindre Mindly pour débloquer tous les défis |

## 3. Sections et composants

| Composant | Quoi | Comment | Pourquoi (adaptation aux supports) |
|---|---|---|---|
| Menu de navigation | À propos, Comprendre, Actualités, Défis, Connexion, Inscription. Une fois connecté : « Mes défis » et « Déconnexion » à la place de « Défis », « Connexion » et « Inscription » | Bloc Navigation de WordPress + classes `si-connecte` / `si-deconnecte` (PHP et CSS) | Se repérer vite sur tous les écrans, avec une version burger sur mobile |
| Carte de défi | Image, titre, niveau, objectif, explication et bouton | Code court `[mindly_defis_disponibles]` | Même présentation pour tous les défis, lisible sur petit écran |
| Pop-up de défi | Détail du défi et bouton « Terminer » ; pop-up « Bravo » après un défi terminé | Code court PHP + `defis.js` (ouvrir, fermer, touche Échap) | Garder la page légère et montrer le détail seulement quand on le demande |
| Carrousel des défis terminés | Les défis déjà réussis, avec des flèches | Code court `[mindly_defis_termines]` + `defis.js` | Voir ses réussites sans prendre trop de place, sur ordinateur comme sur mobile |
| Barre de progression et niveau | Niveau atteint, badge et nombre de défis avant le niveau suivant | Code court `[mindly_progression]` | Rendre l'avancée visible d'un coup d'œil |
| Grille de défis | Plusieurs colonnes sur ordinateur, une seule sur mobile | CSS (`defis.css`) | Rester lisible sur 375 / 1280 px |
| Quiz interactif | 3 questions par thème, une à la fois, correction et score | `quiz.js` + contenu WordPress ; sans JavaScript, les questions restent visibles | Apprendre de façon ludique sur n'importe quel support |
| Lecteur vidéo | Vidéos YouTube intégrées | Bloc Gutenberg (intégration) | Illustrer les enjeux, vidéo qui s'adapte à la largeur de l'écran |
| Aperçu d'article | Image, titre, extrait, date | Boucle de requête Gutenberg | Parcourir rapidement plusieurs contenus sur mobile |
| Formulaires | Inscription, connexion, contact | Profile Builder + CSS | Champs lisibles et faciles à remplir sur smartphone |
| Coach IA en conversation | Les questions s'affichent en bulles une à une, la réponse choisie devient une bulle « envoyée », puis 3 cartes de résultat (la meilleure mise en avant) | CSS additionnel (une question à la fois) + `coach.css` (bulles, animations) + `coach-ordre.js` | Utilisable au pouce sur mobile, sans champ libre à remplir |
| Pied de page | Liens utiles et réseaux sociaux | Thème enfant | Navigation complémentaire |

## 4. Contenus et médias

| Élément | Quoi ? | Comment ? | Pourquoi ? (interactions attendues) |
|---|---|---|---|
| Couleurs | Primaire `#340042`, primaire clair `#500066`, texte `#1C0024`, accent `#CDFC84`, secondaire `#003022`, tertiaire `#EEFCD8`, fond `#FDF9F2`, survol des liens `#C901FF`, erreur `#860E48` | Palette déclarée dans `theme.json` | Le client choisit les couleurs dans Gutenberg sans code ; le vert lime attire l'œil sur les éléments cliquables |
| Polices | Manrope (titres, boutons, menu), Roboto (texte) | Déclarées dans `theme.json`, fichiers dans `assets/fonts/` ; tailles fluides entre la maquette mobile (402 px) et desktop (1440 px) | Manrope ExtraBold en majuscules donne du caractère aux titres, Roboto reste lisible pour les textes longs ; 2 familles = respect de la contrainte |
| Espacements | Marges et espaces entre les sections | Échelle d'espacements dans `theme.json` | Des espaces cohérents partout, qui s'adaptent à la taille de l'écran |
| Images | Illustrations des défis, des niveaux et des pages, pour une ambiance storytelling | Médiathèque WordPress et dossier `assets/img/` du thème, texte alternatif sur chaque image, mention quand une image est générée par IA | Créer une ambiance unique qui raconte une histoire |
| Effets | Survol des boutons, focus visible, animations des bulles du coach, cartes membres qui s'ouvrent | CSS dans le thème enfant ; animations coupées si l'utilisateur a choisi de réduire les animations | L'utilisateur voit ce qui est cliquable, l'expérience devient vivante |

**Ambiance :** unique, storytelling, avec beaucoup d'images.

**Règles d'usage :**
- Texte aubergine sur fond crème ou vert lime : bon contraste.
- Jamais de texte vert lime sur fond crème : contraste insuffisant.
- Manrope pour les titres, les boutons et le menu ; Roboto pour les paragraphes.

**Organisation du CSS :** un fichier par page ou composant dans `assets/css/components/`, chargé automatiquement par `functions.php`.

## 5. Gestion d'états

| État | Quoi | Comment | Pourquoi (informations à transmettre) |
|---|---|---|---|
| Menu | Ouvert / fermé (mobile) | Bloc Navigation de WordPress (menu burger) | Accéder à la navigation sans encombrer l'écran |
| Utilisateur | Connecté / non connecté | PHP (WordPress : blocs `si-connecte` / `si-deconnecte`) + CSS (classe `logged-in`) | Afficher les bons liens et le bon parcours (premier défi ou progression) |
| Défi | Disponible / réalisé | PHP : liste des défis réalisés dans le compte de l'utilisateur ; pop-up « Bravo » après validation ; message « Tu as déjà réussi ce défi ! » | Confirmer la réussite et faire avancer le niveau |
| Niveau | Curieux (0 défi), Explorateur (2 défis), Apprenti (5 défis) | PHP : calcul selon le nombre de défis réalisés | Motiver à continuer en débloquant de nouveaux défis |
| Quiz | Question en cours, bonne ou mauvaise réponse, score final | `quiz.js` | Donner un retour immédiat pour apprendre |
| Formulaires | Champ invalide, envoi réussi, erreur | Profile Builder + messages du coach (question oubliée) | Dire clairement à l'utilisateur ce qui ne va pas ou que c'est bon |
| Coach IA | Questions une à une, attente (bulle avec 3 points animés, bouton « Recherche en cours… »), résultat, erreur | CSS + JavaScript de l'extension Eco IA ; version de secours sans IA si l'IA ne répond pas en 10 secondes | Ne jamais laisser l'écran vide si le coach met du temps ou ne répond pas |

## 6. Données dynamiques

| Quoi | Comment | Pourquoi (valeur pour l'éco-challenge) |
|---|---|---|
| Liste des défis (titre, image, niveau, objectif, explication) | Tableau PHP dans `functions.php` (`mindly_liste_defis`) | Un seul endroit pour gérer tous les défis ; limite : ajouter un défi demande de modifier le code |
| Progression (défis réalisés, niveau) | Enregistrée dans le compte de l'utilisateur (méta utilisateur `mindly_defis_realises`, base MySQL) | Rendre l'action ludique et encourager à continuer |
| Fiches du coach (24) | Tableurs CSV importés dans l'extension Eco IA (base de fiches + questions), pages « fiche » liées | L'équipe modifie les conseils sans toucher au code |
| Actualités | Articles WordPress (base MySQL) | Les administrateurs publient de nouvelles actualités depuis WordPress |
| Vidéos YouTube | Service externe (intégration) | Illustrer les enjeux de façon vivante |

Les résultats des quiz ne sont pas enregistrés : le quiz sert à apprendre, pas à noter.

## 7. Fonction « intelligente »

| Fonction | Quoi ? | Comment ? | Pourquoi ? (ce qu'elle apporte vraiment) |
|---|---|---|---|
| Coach IA | Page réservée aux membres. La personne répond à 3 questions à choix (le défi qui lui pose problème, sa difficulté, l'aide dont elle a besoin). Le coach propose 3 fiches avec, pour chacune, un conseil « Pour vous » | Extension WordPress Eco IA (cours Déploiement IA). L'IA (Claude, d'Anthropic) est appelée par le serveur, jamais par le navigateur. Elle choisit 3 fiches parmi nos 24 fiches sourcées et rédige les conseils. Le site classe ensuite les fiches par pertinence selon les réponses (`coach-ordre.js`) et met la meilleure en avant. Si l'IA ne répond pas, une version sans IA prend le relais | Aider la personne au moment où elle bloque, avec des conseils adaptés à sa situation. Les conseils viennent de nos fiches sourcées : l'IA n'invente pas d'information. Répond à la « lassitude des utilisateurs » identifiée dans notre SWOT |

**Données envoyées à l'IA :** uniquement les 3 réponses et le catalogue des fiches. Ni nom, ni adresse e-mail. Les précautions et les sources sont toujours ajoutées par le site, jamais par l'IA. La clé d'API reste hors du dépôt GitHub.

## 8. Contraintes

**Contraintes du projet (cahier des charges)**
- **Temps :** informations et défis rapides à consulter et à réaliser
- **Simplicité :** contenu compréhensible par des débutants
- **Accessibilité :** navigation intuitive, informations faciles à trouver
- **Motivation :** défis réalistes, variés et simples

**Contraintes techniques**
- Site responsive (ordinateur, smartphone), testé en 375 / 1280 px, sans défilement horizontal
- Contenus éditables par l'administrateur depuis WordPress (pages, actualités, fiches du coach)
- HTML valide, titres sans saut de niveau
- Référencement : balises title, meta description (générée automatiquement à partir de l'extrait ou du premier paragraphe de chaque page), sitemap, textes alternatifs pertinents
- Performance : images optimisées, scripts chargés en « defer »
- Sécurité : mots de passe gérés par WordPress, droits administrateur limités, aucune clé ni mot de passe dans le dépôt
- Méthode : une branche par fonctionnalité, Pull Request relue par la binôme, mise en ligne uniquement depuis `main`

---

*Cette fiche a été mise à jour avec l'aide d'une IA (Claude, Anthropic), puis relue par l'équipe.*
