-- Refuse une réservation confirmée qui partage au moins une nuit avec une
-- réservation confirmée du même bungalow. Les périodes sont [arrivee, depart).
CREATE TRIGGER IF NOT EXISTS reservation_sans_chevauchement
BEFORE INSERT ON reservation
WHEN NEW.statut = 'CONFIRMEE'
BEGIN
    SELECT RAISE(ABORT, 'CHEVAUCHEMENT')
    WHERE EXISTS (
        SELECT 1
        FROM reservation AS existante
        WHERE existante.id_bungalow = NEW.id_bungalow
          AND existante.statut = 'CONFIRMEE'
          AND existante.arrivee < NEW.depart
          AND existante.depart > NEW.arrivee
    );
END;

-- Démonstration à lancer après avoir créé le schéma et chargé seed.sql.
-- Exécuter le premier INSERT : il doit réussir.
-- Exécuter ensuite le second séparément : il doit échouer avec CHEVAUCHEMENT.
-- Les noms et courriels ci-dessous sont fictifs.
--
-- INSERT INTO reservation
--     (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
--      statut, net, taxe, verse, cree_le)
-- VALUES
--     (1, 'Client test A', 'test-a@exemple.mg', '2027-05-10', '2027-05-13',
--      1, 0, 'CONFIRMEE', 300000, 6000, 90000, '2027-01-01');
--
-- INSERT INTO reservation
--     (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
--      statut, net, taxe, verse, cree_le)
-- VALUES
--     (1, 'Client test B', 'test-b@exemple.mg', '2027-05-12', '2027-05-14',
--      1, 0, 'CONFIRMEE', 200000, 4000, 60000, '2027-01-01');
