-- 1. Les livres de Jules Verne, du plus ancien au plus récent
SELECT * FROM livre WHERE auteur = 'Jules Verne' ORDER BY annee ASC;
-- 2. Le nombre de livres par genre
SELECT genre, COUNT(*) AS nb_livres FROM livre GROUP BY genre;
-- 3. Les emprunts en cours, avec le nom de l'adhérent et le titre du livre.
SELECT adherent.nom, livre.titre, emprunt.date_emprunt FROM emprunt JOIN adherent ON emprunt.adherent_id = adherent.id JOIN livre ON emprunt.livre_id = livre.id WHERE emprunt.date_retour IS NULL;
-- 4. Les 5 livres les plus empruntés, avec leur nombre d'emprunts.
SELECT livre.titre, COUNT(emprunt.id) AS nb_emprunts FROM livre JOIN emprunt ON emprunt.livre_id = livre.id GROUP BY livre.id, livre.titre ORDER BY nb_emprunts DESC LIMIT 5;
-- 5. Les adhérents qui n'ont jamais emprunté de livre.
SELECT adherent.* FROM adherent LEFT JOIN emprunt ON emprunt.adherent_id = adherent.id WHERE emprunt.id IS NULL;