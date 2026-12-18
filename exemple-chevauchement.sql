-- Paramètres à remplacer pour l'exemple :
-- :id_bungalow = 1
-- :arrivee = '2027-01-10'
-- :depart = '2027-01-14'

SELECT COUNT(*) AS conflits
FROM reservation
WHERE id_bungalow = :id_bungalow
  AND statut = 'CONFIRMEE'
  AND arrivee < :depart
  AND depart > :arrivee;