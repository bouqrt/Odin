# Présenter Odin

## Présentation en une minute

« Odin est une bibliothèque personnelle qui évite de perdre des ressources dans une longue liste de favoris. Chaque utilisateur classe ses liens dans des dossiers et peut leur associer plusieurs étiquettes. Le point intéressant du projet est la réunification de deux branches. L’une apportait des étiquettes et l’autre protégeait les opérations par propriétaire. La modernisation assistée a combiné les deux, ajouté la recherche multicritère, les favoris et un format d’échange JSON. J’ai étudié la sécurité de la recherche et les tests d’accès entre utilisateurs. Le recruteur peut explorer une bibliothèque fictive en mode clair ou sombre et comparer la grille à la liste. »

## Architecture et contributions

La base Laravel fournissait les comptes, les ressources liens et catégories. Larabookmark ajoutait la sélection de tags. La maintenance corrigeait la casse Linux et les contrôles d’accès. La modernisation a résolu le conflit, étendu la validation, ajouté la synchronisation des tags en édition, les favoris, le transfert JSON et la démonstration isolée.

Suivre la route dashboard dans DashboardController pour voir la construction des filtres. Comparer ensuite la validation de linkcontroller avec LibraryTest. L’import valide le fichier puis regroupe les écritures en transaction. Docker sépare la compilation Vite du serveur Apache.

## Quinze questions et réponses

1. **Quel besoin couvre Odin ?** Retrouver une ressource même si l’on a oublié son titre exact.
2. **Pourquoi un dossier et des étiquettes ?** Le dossier représente le classement principal. Les étiquettes traversent plusieurs dossiers.
3. **Quelle relation unit liens et tags ?** Une relation plusieurs-à-plusieurs via link_tag.
4. **Comment identifier la personne connectée ?** Le middleware auth vérifie sa session. Le contrôle de statut exclut les comptes désactivés.
5. **Comment empêcher une modification étrangère ?** Chercher le lien parmi ceux du compte avant toute opération.
6. **Pourquoi vérifier les tags ?** Un identifiant valide peut appartenir à un autre compte.
7. **Que fait sync ?** La liste des pivots correspond exactement aux identifiants sélectionnés.
8. **Pourquoi grouper les OR ?** Pour conserver la restriction du propriétaire sur toutes les branches de recherche.
9. **Comment éviter les requêtes répétées ?** Charger catégories et étiquettes par anticipation.
10. **Pourquoi protéger les dossiers occupés ?** La cascade SQL pourrait détruire plusieurs liens lors de la suppression.
11. **Que contient le JSON ?** Les titres, URL, notes, favoris et noms des dossiers et étiquettes. Aucun identifiant de compte.
12. **Comment traiter les doublons ?** Conserver le premier lien ayant la même URL dans le compte.
13. **Pourquoi valider avant la transaction ?** Rejeter une entrée incorrecte avant de créer des dossiers ou des liens.
14. **Pourquoi Linux posait-il problème ?** La casse des noms de fichiers doit correspondre exactement à celle des classes autoloadées.
15. **Comment vérifier la fusion ?** Examiner les deux parents de 8901238 et tester les tags et les autorisations sur la même installation.
