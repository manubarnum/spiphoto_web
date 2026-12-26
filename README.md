# SPIPHOTO FSE

**Thème WordPress Full Site Editing** du club photo SPIPHOTO de Gournay-en-Bray : mode sombre par défaut, palette olive & mauve prune, mise en page magazine pensée pour la photographie.

> **Réutilisation.** Ce thème est né pour [www.spiphoto.fr](https://www.spiphoto.fr) et il est générique : libre (GPL v2 ou ultérieure), il s'installe sur n'importe quel site WordPress. Ce qui est propre à chaque site se règle dans l'administration : voir [Adapter le thème à un autre site](#-adapter-le-thème-à-un-autre-site). Les textes du thème sont en anglais et traduits en français (`languages/`) : un site en français l'affiche en français, un site dans une autre langue en anglais.

Version actuelle : **1.8.13** (voir l'en-tête de `style.css`).

---

## ✨ Caractéristiques

### Design & UX
- **Mise en page magazine** : sur l'accueil, le dernier article occupe toute la largeur, puis une grille de cartes sur deux colonnes (9 articles par page, soit 1 + 8) ; les articles épinglés sont dans la barre latérale
- **En-tête en trois niveaux** : barre supérieure (menu + recherche), logo, barre de catégories
- **Mode sombre par défaut**, avec bouton **Jour / Nuit** ; le choix est mémorisé dans le navigateur, et la préférence système sert de valeur initiale
- **Menu réservé aux membres** : un menu différent s'affiche dans la barre supérieure quand on est connecté
- Pied de page sur quatre colonnes

### Performance
- Polices **hébergées localement** (`assets/fonts/`, woff2), sans appel à Google Fonts (RGPD) ; les deux polices critiques sont préchargées
- JavaScript vanilla, sans dépendance, chargé en `defer`

### Accessibilité
- Lien d'évitement vers le contenu
- Labels ARIA sur les éléments interactifs ajoutés par le thème
- Respect de `prefers-reduced-motion` : les animations d'apparition sont alors entièrement désactivées
- Lisibilité vérifiée en mode sombre et en mode clair

### Référencement
- Fil d'Ariane balisé en Schema.org `BreadcrumbList` (microdonnées)
- Les données structurées des articles (JSON-LD), le nettoyage de l'en-tête HTML et les en-têtes HTTP de sécurité relèvent d'une extension (SEO, sécurité, performance), comme le demandent les règles des thèmes WordPress

### Interface
- Animations discrètes, au service des photos :
  - les cartes d'articles apparaissent en fondu au défilement, en léger décalé ;
  - les photos s'affichent en fondu à la fin de leur chargement ;
  - au survol d'une carte, un léger voile sombre s'efface sur la photo et le titre passe en mauve ;
  - le filet olive sous les titres de section se trace de gauche à droite quand la section apparaît ;
  - à l'ouverture d'un article, le titre puis le bloc auteur-date apparaissent en fondu, suivis de la photo à la une avec un très léger dézoom (une seule fois, en CSS seul) ;
  - les boutons s'enfoncent légèrement au clic.
  Sans JavaScript, tout reste visible ; ce qui est déjà à l'écran au chargement n'est jamais masqué.
- Barre de progression de lecture
- Bouton de retour en haut de page
- Défilement doux vers les ancres, en tenant compte de l'en-tête fixe
- Surbrillance de la section active dans le bloc Table des matières
- Styles de blocs supplémentaires : boutons *Outline* et *Ghost*, image *Shadow*, groupe *Card*, citation *Pull Quote*, liste *Check List*
- Compositions prêtes à l'emploi, dans l'inséreur de blocs sous « SPIPHOTO – … » :

| Catégorie | Composition |
|---|---|
| En-têtes | En-tête de page (surtitre, titre, chapô) |
| Sections | Infos pratiques (lieu, réunions, contact) |
| Articles | Derniers articles en grille · À ne pas manquer (articles épinglés) |

---

## 📁 Structure des fichiers

```
spiphoto_web/
├── style.css          # En-tête du thème + styles globaux (dont le mode clair)
├── LICENSE            # GPL v2
├── screenshot.jpg     # Capture d'écran (Apparence → Thèmes)
├── theme.json         # Palette, typographies, espacements, templates personnalisés
├── functions.php      # Setup, scripts, menus, réglages, styles de blocs, galerie et idées de recherche
├── readme.txt         # Présentation au format wordpress.org (en anglais)
├── templates/
│   ├── index.html       # Accueil (mise en avant + grille + barre latérale)
│   ├── single.html      # Article
│   ├── archive.html     # Catégories, étiquettes, archives
│   ├── search.html      # Résultats de recherche
│   ├── page.html        # Page standard
│   ├── full-width.html  # Page pleine largeur
│   ├── no-sidebar.html  # Article ou page sans barre latérale
│   ├── blank.html       # Contenu seul, sans en-tête ni pied de page
│   └── 404.html         # Page introuvable
├── patterns/            # Compositions (une par fichier, en-tête Title/Slug/Categories)
│   ├── part-*.php       # Contenu des parties header, footer, sidebar (masquées dans l'inséreur)
│   └── template-*.php   # Contenu des modèles 404, archive, index, search, single (masquées)
├── parts/
│   ├── header.html      # En-tête + bouton Jour/Nuit
│   ├── footer.html      # Pied de page
│   └── sidebar.html     # Colonne de droite
├── languages/           # Catalogue (.pot) et traduction française (.po, .mo, .json)
├── bin/i18n.py          # Mise à jour des traductions
└── assets/
    ├── fonts/           # Playfair Display, Source Serif 4, DM Sans (woff2 + licences OFL)
    └── js/main.js       # Comportements de l'interface
```

---

## 🚀 Installation

1. Copiez le dossier du thème dans `wp-content/themes/`.
2. Activez-le dans **Apparence → Thèmes**.
3. Personnalisez-le dans **Apparence → Éditeur**.

### Menus

Les menus sont des menus Navigation (objets `wp_navigation`) désignés **par leur slug**, jamais par leur identifiant, qui change d'une installation à l'autre. Le thème choisit le menu à l'affichage d'après la classe du bloc Navigation (`functions.php`, section 3) :

| Emplacement | Classe du bloc | Slug du menu | Fichier de référence |
|---|---|---|---|
| Barre supérieure (visiteurs) | `topbar-navigation` | `menu-principal` | Accueil et pages |
| Barre supérieure (membres connectés) | `topbar-navigation` | `loggedmenu` | Accueil, pages, connexion |
| Barre des catégories | `cats-navigation` | `categorie` | Les 10 catégories principales |

- **Création automatique** : à l'activation du thème, et à la première page d'administration après une mise à jour, le thème crée les menus absents avec le contenu ci-dessus, à modifier ensuite dans **Apparence → Éditeur → Navigation**. Un menu existant n'est jamais modifié. Le filtre `spiphoto_fse_menu_content` (contenu, slug) permet à une extension de fournir un autre contenu de départ.
- **Liens portables** : chaque lien vers une page ou une catégorie porte son identifiant, et son adresse est recalculée à l'affichage sur le site courant (site local ou production). Les adresses enregistrées sont relatives (`/agenda/`) et servent de repli.
- Dans l'en-tête (`patterns/part-header.php`), le `ref` de chaque bloc Navigation est l'identifiant du menu de même slug sur le site courant.

### Bon à savoir

Les modifications faites dans **Apparence → Éditeur** sont enregistrées dans la base de données et **prennent le pas sur les fichiers** `templates/` et `parts/`. Si une modification d'un fichier semble sans effet, vérifiez que le template ou la partie n'a pas été personnalisé dans l'éditeur (option « Réinitialiser »).

---

## 📋 Exigences

| Logiciel  | Version minimum |
|-----------|-----------------|
| WordPress | 6.5 (testé jusqu'à 7.1) |
| PHP       | 8.1 |

Extension recommandée : **[Planche Contact](https://github.com/manubarnum/planche-contact)** (0.3.0 ou plus), libre et disponible sur GitHub. Elle présente les membres et les partenaires d'une association : pellicule des sites des adhérents dans l'en-tête, logos des partenaires dans le pied de page. Sans elle, ces deux emplacements ne s'affichent pas, et le thème fonctionne normalement.

---

## 🔁 Adapter le thème à un autre site

**Réglages → Général**, section « Thème SPIPHOTO FSE » :

| Réglage | Affichage | Vide |
|---|---|---|
| Présentation (pied de page) | Texte sous le nom du site | Rien n'est affiché |
| Année de création | « © Nom du site 2004–2026 » | « © Nom du site 2026 » |
| Licence des photographies | Mention en bas du pied de page (liens autorisés) | Rien n'est affiché |
| Idées de recherche | Une par ligne, sous le champ de recherche ; les trois premières servent de texte d'exemple | Les 9 étiquettes les plus utilisées |

Le nom et le slogan viennent de **Réglages → Général** (titre et slogan du site), le logo de l'éditeur du site. Après « Propulsé par WordPress · Thème SPIPHOTO FSE » (lien vers ce dépôt), le pied de page affiche un lien vers la page de **Réglages → Confidentialité**, si elle est publiée.

Les menus sont créés avec un contenu neutre (voir [Menus](#menus)). Les compositions « En-tête de page » et « Infos pratiques » contiennent des textes entre crochets à remplacer.

### Pour les développeurs

Chaque réglage passe par un filtre, appelé avec la valeur saisie (vide si rien n'est saisi) : une extension peut ainsi fournir les textes d'un site sans rien écrire en base. C'est ce que fait l'extension privée SPIPHOTO Site pour spiphoto.fr.

| Filtre | Valeur |
|---|---|
| `spiphoto_fse_footer_about`, `spiphoto_fse_founding_year`, `spiphoto_fse_photo_license` | Texte du réglage |
| `spiphoto_fse_search_ideas` | Tableau des idées de recherche |
| `spiphoto_fse_search_placeholder` | Texte d'exemple du champ de recherche de l'en-tête |
| `spiphoto_fse_footer_links` | Liens après « Propulsé par WordPress » : tableau de `['label' => …, 'url' => …]` |
| `spiphoto_fse_menu_content` | Contenu de départ d'un menu créé par le thème (contenu, slug) |

Le modèle d'article et la page de résultats utilisent des groupes dont le thème complète le contenu au rendu, d'après leur classe (« Classes CSS additionnelles ») :

| Classe du groupe | Rendu |
|---|---|
| `sp-article-galerie` | Les galeries de l'article (son contenu, un texte d'aide, est remplacé) ; rien sans galerie. À associer à un bloc Contenu de classe `sp-galerie-a-part`, qui les retire du texte |
| `sp-search-ideas` | Son paragraphe sert de libellé, suivi des idées de recherche en liens |
| `sp-search-ideas--results` | En plus de `sp-search-ideas` : seulement si la recherche a des résultats |

Les paragraphes du pied de page sont liés à ces réglages par une liaison de bloc (source `spiphoto-fse/site`, clés `footer_about`, `copyright`, `photo_license`).

---

## 🌐 Traductions

Les textes source sont en anglais (domaine `spiphoto-fse`) ; la traduction française est livrée dans `languages/`.

- Les modèles et parties qui contiennent du texte (`header`, `footer`, `sidebar`, `404`, `archive`, `index`, `search`, `single`) ne font qu'appeler une composition masquée, `patterns/part-*.php` ou `patterns/template-*.php`, où chaque texte passe par `esc_html_e()` ou, dans les attributs d'un bloc, par `\SpiphotoFSE\json_attr( __() )`. **C'est dans ces compositions qu'on modifie la mise en page.**
- Après un changement de texte : `python3 bin/i18n.py` (nécessite gettext et `pip install polib`). Le script met à jour `spiphoto-fse.pot` et `fr_FR.po`, liste les chaînes à traduire, puis compile `fr_FR.mo` et les fichiers JSON des scripts de l'éditeur. Compléter `fr_FR.po` (à la main ou avec Poedit) et relancer le script.
- Pour une autre langue : partir de `languages/spiphoto-fse.pot`, enregistrer `languages/<locale>.po` et `.mo`.

---

## ⚖️ Licences

- Code du thème : **GNU GPL v2 ou ultérieure** (fichier `LICENSE`).
- Polices Playfair Display, Source Serif 4 et DM Sans : **SIL Open Font License 1.1** (fichiers `assets/fonts/OFL-*.txt`).
- Photographies de `screenshot.jpg` : domaine public (CC0), [répertoire de photos WordPress](https://wordpress.org/photos/) : [vallée](https://wordpress.org/photos/?p=218975), [rue](https://wordpress.org/photos/?p=134430), [cheval](https://wordpress.org/photos/?p=251568), [escalier](https://wordpress.org/photos/?p=239782), [tournesol](https://wordpress.org/photos/?p=259510), [chapelle](https://wordpress.org/photos/?p=263132), [lampadaire](https://wordpress.org/photos/?p=253454), [herbes](https://wordpress.org/photos/?p=265744), [montagne](https://wordpress.org/photos/?p=257190), [paniers](https://wordpress.org/photos/?p=255457), [fleurs](https://wordpress.org/photos/?p=262447). Textes et noms de la capture fictifs.

---

## 🎨 Palette de couleurs

Définie dans `theme.json`. Les couleurs de marque sont les mêmes dans les deux modes ; seuls les fonds et les textes changent en mode clair (redéfinis dans `style.css`).

| Couleur | Slug | Mode sombre | Mode clair |
|---|---|---|---|
| Vert olive | `primary` | `#4b5a22` | — |
| Olive foncé | `primary-dark` | `#3a4519` | — |
| Olive clair | `primary-light` | `#6a7e30` | — |
| Mauve prune | `secondary` | `#936893` | — |
| Mauve foncé | `secondary-dark` | `#7a5579` | — |
| Mauve clair | `secondary-light` | `#b08ab0` | — |
| Fond | `bg` | `#0d0e09` | `#f7f3ec` |
| Surface | `surface` | `#161a0e` | `#ffffff` |
| Surface haute | `surface-raised` | `#1e2412` | `#eee9df` |
| Surface top | `surface-top` | `#252c15` | `#e5dfd3` |
| Bordure | `border` | `#2a3118` | `#ddd8cb` |
| Texte principal | `text` | `#f2efe8` | `#1c1e0f` |
| Texte secondaire | `text-secondary` | `#9e9a8e` | `#3e4028` |
| Texte atténué | `text-muted` | `#959185` | `#605c48` |

Hors palette, dans `style.css` : `--sp-accent-text`, le mauve des liens et des textes (`#a67ca6` en sombre, `#744f74` en clair). Le mauve prune de la palette n'est pas assez contrasté pour du texte ; il reste celui des filets et des aplats.

---

## 🔤 Typographies

| Police           | Usage                          |
|------------------|--------------------------------|
| Playfair Display | Titres                         |
| Source Serif 4   | Corps de texte                 |
| DM Sans          | Interface, navigation, méta    |

---

## 📝 Changelog

### 1.8.13 — première image des listes moins lourde
- Accueil, archives et recherche : la première image à la une annonce sa vraie largeur d'affichage (attribut `sizes`). WordPress annonçait toute la largeur de l'écran, et le navigateur téléchargeait sur ordinateur un fichier de 1440 à 1920px pour une carte de 781px au plus sur l'accueil, 400px ailleurs. Les écrans haute densité reçoivent toujours une version plus grande ; les fichiers des photos ne changent pas
- Cartes d'articles : l'image garde toujours son format 16/9, même si le fichier est moins large que la carte ; elle était alors moins haute que ses voisines

### 1.8.12 — encadré auteur et date plus compact
- Articles : l'encadré « Par … » et date, sous le titre, est nettement moins haut. Le séparateur en pointillés, si large qu'il passait seul à la ligne, est retiré ; « Par » et le nom sont sur la même ligne, suivis de la date quand la place le permet ; marges et photo de l'auteur (28px au lieu de 40) sont réduites

### 1.8.11 — bouton Jour/Nuit et encadré « Série »
- Bouton Jour/Nuit : son nom pour les lecteurs d'écran annonce l'action et reprend le mot affiché (« Passer en mode jour » ou « Passer en mode nuit », selon le mode en cours), au lieu de « Basculer thème clair/sombre ». La commande vocale le reconnaît donc par son texte visible
- Encadré « Série : … » sous les articles : le titre garde le même aspect qu'il soit en `h2` ou en `h3`, car l'extension SPIPHOTO Site le passe en `h2` à partir de sa version 1.13.3 (ordre des titres)

### 1.8.10 — couleurs écrasées par WordPress
- Page 404 : en mode sombre, le bouton « ← Retour à l'accueil » était illisible (texte et fond de la même couleur). Il prend le style normal des boutons du thème. Le « 404 » retrouve son mauve et le message la couleur du texte secondaire ; les couleurs suivent maintenant le mode Jour/Nuit au lieu d'être écrites en dur
- Titre de l'article dans le fil d'Ariane, mentions « ← Précédent » et « Suivant → » en bas d'article, description des catégories : ils prennent la couleur du texte secondaire prévue par les modèles, grâce à la couleur `text-secondary` de la palette. Une couleur libre serait écrasée, comme pour les dates (voir 1.8.9)

### 1.8.9 — couleur des dates
- Dates des articles (cartes, colonne de droite, article, archives, recherche) et des commentaires : elles prennent enfin la couleur du texte atténué prévue par les modèles. Elles s'affichaient dans la couleur du texte principal : la couleur `text` de la palette génère dans WordPress une classe `.has-text-color` prioritaire, du même nom que celle de tout bloc à couleur personnalisée

### 1.8.8 — contraste des textes atténués
- Texte atténué de la palette (`text-muted` : slogan, légendes, pied de page) : `#959185` en mode sombre et `#605c48` en mode clair, au lieu de `#6b6860` et `#7a7660`. Le contraste était sous le minimum de 4,5 sur presque tous les fonds (2,6 à 3,5 en sombre, 3,2 à 4,6 en clair) ; il est maintenant d'au moins 4,6 sur tous les fonds du thème
- Texte d'exemple de la recherche de l'en-tête : couleur du texte secondaire, au lieu d'un gris presque invisible (1,75 en sombre, 1,57 en clair). La variable `--sp-text-disabled`, qui ne servait qu'à lui, est supprimée
- Textes d'exemple des champs : pleine opacité dans Firefox, qui les atténue par défaut

### 1.8.7 — accessibilité de l'en-tête
- Menu du haut : les liens prennent la couleur du texte secondaire, et celle du texte principal au survol. En mode clair, leur contraste était de 4,04, sous le minimum de 4,5 ; il passe à environ 8. En mode sombre, ils sont plus discrets au repos (6,9 de contraste) et s'éclairent au survol : le style du bloc Navigation de WordPress annulait jusqu'ici la couleur prévue par le thème. Quatre couleurs écrites en dur disparaissent
- Recherche de l'en-tête : le bouton loupe porte un nom (« Rechercher ») pour les lecteurs d'écran ; son `aria-label` était vide. L'affichage ne change pas
- Champ de recherche : l'attribut `aria-expanded`, interdit sur un champ de ce type, n'est plus posé par `main.js` ; l'ouverture des idées de recherche ne change pas

### 1.8.6 — contraste des liens et fil d'Ariane
- Liens, étiquettes de catégorie et bouton « Ghost » : nouveau mauve de texte `--sp-accent-text`, plus foncé en mode clair (`#744f74`) et plus clair en mode sombre (`#a67ca6`). Le mauve prune (`#936893`) donnait 4,1 de contraste sur le fond clair, sous le minimum de 4,5 ; la palette ne change pas
- Survol des liens en mode clair : `#5f3f5f`, pour rester distinct de la nouvelle couleur ; en mode sombre, le survol des liens généraux s'éclaircit au lieu de s'assombrir
- Bouton Jour/Nuit et intitulé « Partenaires » du pied de page : couleur du texte secondaire, plus lisible dans les deux modes
- Fil d'Ariane des articles : « Accueil » est un paragraphe avec lien, au lieu d'un bloc « Lien d'accueil » qui produisait un `<li>` hors de toute liste

### 1.8.5 — paragraphes « medium » des pages
- Les anciens paragraphes et listes marqués `has-medium-font-size` (16 pages) restent à 20px sur mobile, comme dans les articles depuis la 1.8.3 : ils descendaient à 14,5px. Sur ordinateur, rien ne change. Le texte normal des pages reste à 17px
- La règle de `style.css` vaut pour tout bloc Contenu, éditeur compris ; le filtre de l’éditeur d’article ne règle plus que la taille de base

### 1.8.4 — taille des titres du contenu
- Les titres `h2` et `h3` des articles et des pages ont de nouveau une taille propre : le `theme.json` appelait `--wp--preset--font-size--5xl` et `--3xl`, alors que WordPress génère `--5-xl` et `--3-xl`. Ces titres prenaient donc la taille du texte (17 ou 20px). Les références utilisent maintenant la forme `var:preset|font-size|…`, que WordPress convertit lui-même
- Échelle réduite d’un cran pour rester sous le titre de l’article (44px) : `h2` en `3xl` (24 à 30px), `h3` en `2xl` (20 à 24px). Le bloc Citation (`2xl`) est corrigé de la même façon. Les titres des modèles (cartes, colonne de droite) ont leur propre taille et ne changent pas ; « À lire aussi », qui n’en avait pas, reçoit le preset `md` (16px, comme avant)

### 1.8.3 — texte des articles plus grand
- Le texte des articles passe de 17px à 20px (preset `xl` sur le bloc Contenu du modèle d’article, `patterns/template-single.php`). Les pages, les légendes et les titres de l’article ne changent pas ; les titres du contenu, sans taille propre (variables du `theme.json` à corriger à part), suivent le texte
- Les anciens paragraphes marqués `has-medium-font-size` (354 articles sur 447 ; preset fluide de WordPress, de 14 à 20px) sont eux aussi à 20px dans les articles, sur mobile compris
- Éditeur d’article : même taille de texte (style ajouté par le filtre `block_editor_settings_all`, articles seulement)

### 1.8.2 — diaporama des partenaires sur téléphone seulement
- Le diaporama des partenaires du pied de page ne remplace plus la grille qu'à 600px et moins (900px auparavant) : sur tablette, la grille reste

### 1.8.1 — diaporama des partenaires sur mobile
- Sous 900px, la grille des partenaires du pied de page devient un diaporama (mode `diaporama` de Planche Contact) : un logo à la fois, carré, 140px au plus, centré, comme l’intitulé « Partenaires ». Au-dessus de 900px, la grille est inchangée

### 1.8.0 — règles des thèmes WordPress (Theme Check)
- Blocs « Galerie de l'article » et « Idées de recherche » remplacés par des groupes (classes `sp-article-galerie`, `sp-search-ideas`, `sp-search-ideas--results`) complétés au rendu : un thème ne doit pas déclarer ses propres blocs. Affichage inchangé ; dossier `blocks/` supprimé
- Retirés du thème, car réservés aux extensions : suppression des émojis, des liens oEmbed, de wlwmanifest et de RSD ; en-têtes HTTP de sécurité ; données structurées JSON-LD des articles (filtre `spiphoto_fse_schema_article` supprimé). Pour spiphoto.fr, l'extension SPIPHOTO Site 1.11.0 reprend les deux premiers, et SEO Engine produit déjà le JSON-LD
- `readme.txt` au format wordpress.org (description, crédits, licences, changelog)
- Étiquettes du thème corrigées (`dark`, `magazine` et `block-themes` n'existent plus ou pas) ; ajout de `translation-ready`, `block-patterns`, `block-styles`, etc.

### 1.7.2 — capture d'écran neutre
- `screenshot.jpg` : site fictif « Photo Club » en anglais, photos du domaine public (répertoire de photos WordPress, CC0) ; plus aucune photo ni aucun nom d'adhérent de SPIPHOTO. Crédits dans « Licences »

### 1.7.1 — lien vers le dépôt
- Pied de page : « Thème SPIPHOTO FSE », en lien vers le dépôt GitHub, après « Propulsé par WordPress »
- `.gitattributes` : `bin/` et les fichiers Git exclus des archives (zip des versions publiées sur GitHub)

### 1.7.0 — thème traduisible (anglais, traduction française)
- Textes source en anglais, traduction française livrée (`languages/fr_FR.po`, `.mo` et JSON des scripts de l'éditeur) : un site en français reste identique
- Modèles et parties à texte (`header`, `footer`, `sidebar`, `404`, `archive`, `index`, `search`, `single`) : contenu déplacé dans des compositions masquées `patterns/part-*.php` et `patterns/template-*.php`, où les textes passent par les fonctions de traduction ; fonction `json_attr()` pour les textes dans les attributs de blocs
- En-tête : le `ref` des menus est calculé dans la composition (menu de même slug sur le site courant) ; suppression de la correction des `ref` dans les modèles transmis à l'éditeur, devenue inutile
- Traduits aussi : `theme.json` (couleurs, tailles, modèles et parties), titres et descriptions des blocs et des compositions, description du thème, styles de blocs, catégories de compositions, bouton Jour/Nuit, libellés d'accessibilité (retour en haut, progression de lecture, recherche : jusqu'ici en anglais sur le site)
- Menus créés par le thème : titres traduisibles (« Menu principal », « Menu des membres », « Catégories ») ; les menus existants ne changent pas
- Bloc « Idées de recherche » : libellé par défaut traduit (attribut `label` vide par défaut)
- `bin/i18n.py` : mise à jour du catalogue et des traductions ; README : section « Traductions »

### 1.6.0 — thème générique
- **Nécessite SPIPHOTO Site 1.10.0** sur spiphoto.fr (textes et menus du club) : à installer avant cette version
- Nouveaux réglages dans **Réglages → Général**, section « Thème SPIPHOTO FSE » : présentation du pied de page, année de création, licence des photographies, idées de recherche. Chacun passe par un filtre `spiphoto_fse_*`, que l'extension SPIPHOTO Site utilise pour fournir les textes du club
- Pied de page : présentation, copyright et licence liés à ces réglages (liaison de blocs, source `spiphoto-fse/site`) ; copyright construit depuis le nom du site et l'année de création ; liens après « Propulsé par WordPress » : page de confidentialité par défaut, filtre `spiphoto_fse_footer_links`
- Recherche : idées issues du réglage, du filtre ou des étiquettes les plus utilisées (la liste du club est passée dans SPIPHOTO Site) ; texte d'exemple de l'en-tête tiré des idées (filtre `spiphoto_fse_search_placeholder`) ; page 404 : « Rechercher sur <nom du site>… »
- Menus : contenu neutre à la création (accueil et pages, catégories principales), filtre `spiphoto_fse_menu_content` ; les menus du club (`menus/`) sont passés dans SPIPHOTO Site. Les menus existants ne changent pas
- Compositions « En-tête de page » et « Infos pratiques » : textes du club remplacés par des textes entre crochets
- README : Planche Contact recommandée (lien GitHub), réglages et filtres documentés
- WordPress 6.5 au minimum (liaisons de blocs)

### 1.5.5 — réutilisation par d'autres sites
- Fichier `LICENSE` (GPL v2) et licences OFL des trois polices dans `assets/fonts/`
- Sans l'extension Planche Contact, la pellicule de l'en-tête et la colonne « Partenaires » du pied de page ne s'affichent pas, au lieu du texte brut du shortcode
- En-tête du thème : adresse du thème vers le dépôt GitHub (au lieu de la préproduction) ; étiquettes `translation-ready` et `accessibility-ready` retirées (le thème n'est pas traduisible et n'a pas été audité)
- Capture d'écran en JPEG 1200 × 900 (148 Ko au lieu de 1 Mo en PNG)
- README : sections « Adapter le thème à un autre site » et « Licences », extension facultative dans « Exigences »
- `.gitignore` : ligne `.idea/*.bak*` séparée en `.idea/` et `*.bak*`

### 1.5.4 — nuage de mots-clés rétabli
- Nuage de mots-clés ramené à 30 mots-clés dans la colonne de droite et 25 sous les articles : le nombre de mots-clés du nuage n'a aucun effet sur la carte, qui affiche toutes les étiquettes-communes ayant un article (extension spiphoto-site)

### 1.5.3 — nuage de mots-clés
- Nuage de mots-clés : 50 mots-clés au lieu de 30 dans la colonne de droite (`parts/sidebar.html`) et de 25 sous les articles (`templates/single.html`), soit tous les mots-clés du site (48 en production)

### 1.5.2 — ménage
- Modèle `patterns/footer-partners.php` supprimé : la copie en base du pied de page qui l'appelait a été réinitialisée en production, et `parts/footer.html` ne l'utilise plus depuis la 1.5.0

### 1.5.1 — partenaires du pied de page en production
- Modèle `patterns/footer-partners.php` rétabli : en production, le pied de page enregistré en base par l'éditeur de site l'appelle encore, et la colonne « Partenaires » était vide. Il affiche désormais l'intitulé et `[planche_contact categorie="partenaire"]`, comme `parts/footer.html`

### 1.5.0 — adhérents et partenaires avec Planche Contact
- **Nécessite l'extension Planche Contact (0.3.0 ou plus)** et SPIPHOTO Site 1.9.0 : les adhérents et les partenaires sont des membres Planche Contact au lieu de liens
- En-tête : pellicule `[planche_contact categorie="adherent,bienfaiteur" affichage="pellicule"]` au lieu de `[sites_adherents]` ; sous 900 px, la mise en page suit la classe `plco-film--mobile` et la marge `--plco-film-gutter` (au lieu de `sps-film`)
- Pied de page : logos `[planche_contact categorie="partenaire"]` sous l'intitulé « Partenaires » ; modèle `patterns/footer-partners.php` (lecture des liens) supprimé. Ordre, logos et liens se règlent dans Planche Contact → Membres ; tailles dans Planche Contact → Réglages. Le thème garde l'alignement (à droite, à gauche sous 900 px) et l'atténuation des logos

### 1.4.30 — colonne de droite des archives
- Les pages de catégorie, d'étiquette, de série et de date utilisent la colonne de droite partagée (`parts/sidebar.html`) : « À ne pas manquer » y reste affiché au lieu d'être remplacé par « Toutes les catégories » ; « Séries » et « Lieux & régions » sont inchangés
- Styles de la liste des catégories retirés de `style.css` (y compris ceux du pied de page) : plus aucun modèle ni contenu n'affiche ce bloc

### 1.4.29 — menus de l'en-tête dans l'éditeur
- Hors du site local, l'éditeur de site affichait « Le menu de navigation a été supprimé ou n'est pas disponible » : le `ref` de `parts/header.html` est l'identifiant du menu en local. Il est désormais remplacé, dans les modèles fournis à l'éditeur, par l'identifiant du menu de même slug (`menu-principal`, `categorie`)

### 1.4.28 — pied de page
- Copyright « © SPIPHOTO 2004–2026 » : l'année de fin suit l'année en cours (filtre sur le paragraphe `footer-copyright`) ; il affichait « 2025 » écrit en dur
- Logos des partenaires en blocs « HTML personnalisé » au lieu de blocs « Image » : l'éditeur de site ne signale plus « Le bloc contient du contenu invalide » ; rendu public inchangé

### 1.4.27 — menu principal sur téléphone
- Sous 900 px, un second bouton de menu, à droite de la barre des catégories, ouvre le menu principal (LoggedMenu pour un membre connecté), jusqu'ici inaccessible sur téléphone avec la barre du haut masquée
- Son volet a le même style que celui des catégories ; au-dessus de 900 px, le bouton est masqué
- Lecteurs d'écran : les boutons s'appellent « Ouvrir le menu des catégories » et « Ouvrir le menu principal » au lieu de deux « Ouvrir le menu »
- Carte interactive : la carte (Leaflet) passait par-dessus les volets des menus et l'en-tête collant ; ses couches sont désormais enfermées dans la carte (`isolation: isolate`)

### 1.4.26 — pellicule des adhérents sur téléphone
- Sous 900 px, la ligne du logo laisse la place à la pellicule de l'extension SPIPHOTO Site (1.5.0 ou plus) : titre et boutons en haut, pellicule dessous, d'un bord à l'autre de l'écran
- La marge latérale du thème est transmise à la pellicule (`--sps-film-gutter`) : la première vue reste alignée sur le titre
- Sans la classe `sps-film--mobile` (réglage « Sur téléphone » de l'extension), rien ne change

### 1.4.25 — site encadré
- Comme Hueman en mode « boxed » : au-delà de 1 264 px de large, le site est encadré (fond du site, ombre légère) et les marges extérieures prennent une autre couleur
- Nouvelle couleur de palette « Fond extérieur » (`outside`) : #1f2416 en sombre, #ddd6c7 en clair ; modifiable dans Styles → Couleurs
- Propre au site public : l'éditeur garde son fond habituel

### 1.4.24 — colonne de droite sur les pages
- Toutes les pages affichent la colonne de droite de l'accueil (« À ne pas manquer », « Séries », « Lieux & régions »)
- La colonne de droite devient une partie de modèle (`parts/sidebar.html`, « Colonne de droite ») partagée par l'accueil et les pages : une seule à modifier dans l'éditeur de site

### 1.4.23 — optimisation du code (aucun changement visuel)
- Modèles : 31 blocs déclaraient dans leurs réglages des styles absents de leur HTML (marges, polices, bordures, couleurs) ; l'éditeur de site les affichait autrement que le site et les aurait réécrits à la première sauvegarde. Réglages retirés, HTML inchangé : l'éditeur montre désormais exactement le site
- En-tête : le script du bouton Jour/Nuit, de l'ombre au défilement et du lien actif passe du bloc HTML de `parts/header.html` à `main.js` (chargé en différé et mis en cache) ; l'en-tête ne contient plus que des blocs natifs ; le marquage du lien actif, qui comparait des adresses complètes au chemin de la page, fonctionne enfin
- `theme.json` : modèles « page », « search » et « 404 » retirés des modèles personnalisés (ce sont des modèles de la hiérarchie, pas des choix à proposer) ; dégradés (3) et ombres (5) retirés, utilisés nulle part (thème ni contenus)
- Accueil, archives, recherche : la première image à la une est chargée tout de suite, en priorité haute (plus grand élément visible, LCP) ; sur l'accueil elle était en chargement différé
- Partenaires : logos en taille « medium » avec leurs dimensions (pas de décalage à l'affichage), reconnus par leur chemin dans le dossier des médias quel que soit le domaine
- Sous 900 px : loupe alignée sur le bouton Jour/Nuit (le champ masqué la remontait de 4 px) et ronde comme lui (la règle générale des boutons lui imposait 4 px d'arrondi), les deux boutons espacés de 0,5 rem au lieu de 2,5 rem
- CSS : règles mortes retirées (`.skip-to-content`, WordPress utilise `.skip-link` ; variable `--sp-header-h`, plus utilisée)

### 1.4.22
- Pied de page : les partenaires viennent du gestionnaire de liens (catégorie « Nos partenaires », liens publics, dans l'ordre du champ « Note » du lien (1 en premier ; non notés ensuite, par ordre alphabétique) ; logo = « Adresse de l'image » du lien, ou le nom en texte à défaut) au lieu d'une liste écrite dans le thème ; sans partenaire public, l'intitulé « Partenaires » disparaît aussi

### 1.4.21
- Feuille de style et script : leur adresse (`?ver=`) comprend désormais la date de modification du fichier ; un cache (Cloudflare, navigateur) ne peut plus servir une ancienne version après une mise à jour sans changement de numéro

### 1.4.20
- Corps des pages : marge latérale de 16 à 32 px, comme l'en-tête et le pied de page ; sous 1 200 px de large, articles et colonne de droite ne touchent plus les bords de la fenêtre
- Pied de page : bloc « Partenaires » aligné sur le bord droit (à gauche sous 900 px, colonnes empilées)
- Article : la colonne du texte défile au rythme de la galerie, souvent bien plus longue ; les deux colonnes finissent ensemble en bas (au-dessus de 1 024 px, quand elles sont côte à côte)
- Colonne de droite (accueil, catégories) : défilement synchronisé avec les articles ; les deux colonnes partent ensemble en haut et finissent ensemble en bas, la colonne de droite restant visible entre les deux (plus de vide de 134 px au-dessus d'elle)
- Grille commune : en-tête, corps et pied de page alignés sur 1 200 px de contenu, avec la même marge latérale (variables `--sp-gutter` et `--sp-frame`) ; l'en-tête et le pied de page n'ont plus 32 px de retrait par rapport au corps sur grand écran
- Pied de page resserré : plus d'espace automatique de 32 px entre ses blocs, ni entre le titre, l'accroche, le texte et les logos, ni entre le copyright et la licence ; marges du bloc principal de 40 à 28 px ; la place du bouton « retour en haut » est réservée à droite de la licence au lieu de 74 px de vide en bas
- En-tête : plus d'espace automatique de 2rem (32 px) entre la barre du haut, la ligne du titre et de la pellicule, et la barre des catégories (espacement global du thème appliqué au groupe de l'en-tête) ; chaque bande garde ses propres marges
- Recherche : le champ propose des exemples (« Randonnée, moto, Gerberoy… ») et, au clic, une liste d'idées de recherche cliquables ; la liste est fixée dans `functions.php` (`SEARCH_IDEAS`)
- Page de résultats : « Autres idées » sous le titre, et « Essayez plutôt » quand rien n'est trouvé (nouveau bloc « Idées de recherche »)
- Téléphone et tablette : une loupe à droite du logo, qui déplie le champ de recherche (la barre supérieure, qui le contenait, est masquée sous 900 px)
- Bouton Jour/Nuit : il flottait à une distance fixe du bord droit et chevauchait la loupe de recherche tant que la fenêtre ne laissait pas de marge à droite du site (en dessous d'environ 1 350 px). Il est désormais rangé dans l'en-tête : après le champ de recherche de la barre du haut, ou sous 900 px dans la ligne du logo, juste avant la loupe, en bouton rond

### 1.4.19
- Recherche : 9 résultats par page au lieu de 8, soit trois rangées complètes sur la grille de trois colonnes ; les archives gardent 8 articles par page (quatre rangées de deux)

### 1.4.18
- Barre des catégories : les intitulés sont inclinés et posés sur un pas fixe, pour que la barre tienne en largeur (elle gagne un peu en hauteur) : 20 degrés à partir de 850 px de large, sur une barre d'environ 770 px (800 px au plus), 30 degrés et entrées serrées entre 600 et 850 px ; les catégories sont classées de l'intitulé le plus long au plus court, pour un profil régulier et plus d'espace entre elles ; la catégorie en cours est surlignée en olive. Le menu mobile garde ses intitulés à l'horizontale

### 1.4.17
- Page d'article : le texte (30 %) et la galerie (70 %) s'affichent côte à côte ; sous 1 024 px, la galerie passe sous le texte. La photo à la une n'est plus affichée sur la page de l'article (elle reste utilisée pour les cartes et les partages)
- « À lire aussi » : 6 articles au lieu de 3 (plus l'article épinglé, qui s'y ajoutait), choisis d'abord parmi ceux qui partagent à la fois un lieu (étiquette) et une catégorie avec l'article, puis un lieu seul, puis la catégorie seule, puis parmi les plus récents ; sans l'article affiché ni les articles épinglés
- Les galeries (Meow Gallery ou galerie WordPress) restent dans le contenu des articles : elles sont retirées du texte au rendu et affichées par le nouveau bloc « Galerie de l'article » ; un article sans galerie s'affiche sur une seule colonne
- Les encadrés de la barre latérale passent sous l'article : « À ne pas manquer » à gauche, « Séries » et « Lieux » l'un sous l'autre à droite, les deux colonnes finissant à la même hauteur

### 1.4.3
- Galeries Meow : elles occupent toute la largeur de la colonne de l'article au lieu de la largeur de lecture du texte ; en mise en page « justified », les photos ne s'affichent plus une par ligne

### 1.4.2
- Liste des catégories : le nombre d'articles reste sur la ligne de sa catégorie, aligné à droite (il passait à la ligne)
- Encadrés de la barre latérale : retour de l'espacement et du filet court sous le titre, perdus avec le passage en pile flex de la 1.4.1

### 1.4.1
- Boutons : texte en `--sp-on-brand` (le texte sombre sur fond olive était illisible en mode clair)
- Templates et parties : plus aucun bloc invalide dans l'éditeur (JSON réparé, commentaires retirés de l'intérieur des blocs, styles alignés sur les attributs) ; le rendu public est inchangé
- Éditeur de site : les groupes déclarés en `"layout":{"type":"vertical"}` (type inexistant, qui faisait planter l'aperçu de l'en-tête, des cartes et des encadrés) passent en pile flex verticale ; leurs espacements `blockGap` s'appliquent désormais, d'où un en-tête et des cartes un peu plus compacts
- Barres latérales : balise `<aside>` portée par un groupe, la colonne ne pouvant pas changer de balise
- Citations : correction d'une variable de couleur inexistante dans `theme.json`

### 1.4.0
- Quatre compositions réparties dans trois catégories « SPIPHOTO » : en-tête de page, infos pratiques, derniers articles, articles épinglés ; la catégorie CTA, restée vide, est retirée
- Styles de bloc : retrait de ceux qui étaient sans effet ou faisaient doublon avec WordPress ; CSS pour *Shadow*, *Card*, *Pull Quote* et *Check List*
- Retrait du CSS inutilisé de la section « hero »

### 1.3.0
- Palette olive & mauve prune, mode sombre par défaut avec bouton Jour/Nuit
- Polices hébergées localement (suppression de Google Fonts)
- Menu de la barre supérieure réservé aux membres connectés
- Nouveaux templates : pleine largeur, sans barre latérale, vide
- Corrections de lisibilité dans les deux modes
- Retrait du code inutilisé (zones de widgets, chargement AJAX « Load more », variations de blocs)

### 1.0.0
- Première version du thème FSE
