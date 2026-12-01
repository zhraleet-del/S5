# Découpage du travail — Sprint S5

## 1. Mission globale

Mettre en place une page PHP organisée en plusieurs fichiers pour récupérer et afficher 3 articles sur la page d’accueil du Blog à partir d’un tableau PHP.

## 2. Plan des sous-tâches

### Étape 1 — Préparer les données
- **Action :** Définir un tableau PHP avec les informations de 3 articles.
- **Fichier :** `data/articles.php`
- **Validation :** Vérifier que le tableau `$articles` contient bien 3 articles avec des données correctes.

### Étape 2 — Créer une fonction
- **Action :** Développer une fonction qui prend un article en paramètre et génère son code HTML.
- **Fichier :** `includes/functions.php`
- **Validation :** S’assurer que le HTML généré affiche le titre et le résumé de chaque article.

### Étape 3 — Intégrer les articles
- **Action :** Ajouter les inclusions des fichiers nécessaires et parcourir le tableau avec une boucle `foreach`.
- **Fichier :** `index.php`
- **Validation :** Vérifier que les 3 articles sont parcourus correctement, sans erreur PHP.

### Étape 4 — Effectuer les tests
- **Action :** Ouvrir la page dans le navigateur pour contrôler le résultat de l’affichage.
- **Fichier :** Navigateur Web
- **Validation :** Confirmer que les 3 articles apparaissent correctement et qu'aucune erreur PHP n'est affichée.

## 3. Vérification finale

La dernière étape consiste à contrôler visuellement la page d’accueil du Blog pour s’assurer que les 3 articles sont bien affichés et que le résultat correspond au travail demandé.