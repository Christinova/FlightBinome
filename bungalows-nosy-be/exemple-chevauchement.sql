-- Exemple : une demande du 10 au 14 janvier pour le bungalow 1.
-- Les dates de départ/fin sont exclues des nuits occupées.
SELECT COUNT(*) AS conflits
FROM reservation
WHERE id_bungalow = 1
  AND statut = 'CONFIRMEE'
  AND arrivee < '2027-01-14'
  AND depart > '2027-01-10';

-- Les fermetures suivent les mêmes bornes : debut inclus, fin exclue.
SELECT COUNT(*) AS conflits
FROM fermeture
WHERE id_bungalow = 1
  AND debut < '2027-01-14'
  AND fin > '2027-01-10';
