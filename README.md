# TP Bibliotech
**Ivan Raphaël HEI**

Partie 1, Modélisation

# 1. Dictionnaire de données

## Entité ADHERENT

| **Code** | **Signification** | **Type** | **Taille** | **Contraintes** |
|---|---|---|---|---|
| id_adherent | Identifiant de l'adhérent | Integer | | Identifiant, auto-incrémenté, obligatoire |
| nom | Nom de l'adhérent | String | 50 | Obligatoire |
| ville | Ville de l'adhérent | String | 50 | Facultatif |
| email | Email de l'adhérent | String | 100 | Facultatif, unique |

## Entité LIVRE

| **Code** | **Signification** | **Type** | **Taille** | **Contraintes** |
|---|---|---|---|---|
| id_livre | Identifiant du livre | Integer | | Identifiant, auto-incrémenté, obligatoire |
| titre | Titre du livre | String | 100 | Obligatoire |
| auteur | Auteur du livre | String | 100 | Obligatoire |
| genre | Genre du livre | String | 50 | Obligatoire |
| annee | Année de parution | String | | Obligatoire |
| resume | Résumé du livre | Text | | Facultatif |
| couverture | URL de l'image de couverture | String | 255 | Facultatif |
| exemplaires | Nombre d'exemplaires possédés | Integer | | Obligatoire, supérieur ou égal à 0 |

## Entité EMPRUNT

| **Code** | **Signification** | **Type** | **Taille** | **Contraintes** |
|---|---|---|---|---|
| id_emprunt | Identifiant de l'emprunt | Integer | | Identifiant, auto-incrémenté, obligatoire |
| date_emprunt | Date et heure de l'emprunt | Datetime | | Obligatoire |
| date_retour | Date et heure du retour du livre | Datetime | | Facultatif, vide tant que le livre n'est pas rendu |

# 2. MCD

![alt text](mcd_bibliotech.png)

Un adhérent effectue 0,n emprunts. Un emprunt est effectué par 1,1 adhérent. Un emprunt concerne 1,1 livre. Un livre est concerné par 0,n emprunts.

# 3. MLD

**ADHERENT (id_adherent, nom, ville, email)**

**LIVRE (id_livre, titre, auteur, genre, annee, resume, couverture, exemplaires)**

**EMPRUNT (id_emprunt, date_emprunt, date_retour, #id_adherent, #id_livre).**