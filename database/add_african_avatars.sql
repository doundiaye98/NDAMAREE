-- ============================================
-- Ajout d'images d'avatars africains
-- Utilise le service DiceBear Avatars avec style "avataaars"
-- ============================================

USE ndaamaree;

-- Mise à jour des photos des clients avec des avatars africains
UPDATE clients SET photo = CONCAT('https://api.dicebear.com/7.x/avataaars/svg?seed=', 
    LOWER(REPLACE(CONCAT(nom, prenom, id), ' ', '')), 
    '&backgroundColor=b6e3f4,c0aede,d1d4f9,ffd5dc,ffdfbf&skinColor=edb98a,fdbcb4,fd9841') 
WHERE id IN (1, 2, 3, 4, 5);

-- Mise à jour des photos des prestataires avec des avatars africains
UPDATE prestataires SET photo = CONCAT('https://api.dicebear.com/7.x/avataaars/svg?seed=', 
    LOWER(REPLACE(CONCAT(nom, prenom, id), ' ', '')), 
    '&backgroundColor=b6e3f4,c0aede,d1d4f9,ffd5dc,ffdfbf&skinColor=edb98a,fdbcb4,fd9841') 
WHERE id BETWEEN 1 AND 20;

-- Alternative: Utilisation d'un service avec des visages africains plus réalistes
-- Si vous préférez des images plus réalistes, décommentez ces lignes et commentez celles ci-dessus

/*
-- Clients avec avatars africains réalistes
UPDATE clients SET photo = CONCAT('https://i.pravatar.cc/300?img=', 
    CASE id 
        WHEN 1 THEN '12'  -- Femme africaine
        WHEN 2 THEN '33'  -- Homme africain
        WHEN 3 THEN '47'  -- Femme africaine
        WHEN 4 THEN '58'  -- Homme africain
        WHEN 5 THEN '65'  -- Femme africaine
    END) 
WHERE id IN (1, 2, 3, 4, 5);

-- Prestataires avec avatars africains réalistes
UPDATE prestataires SET photo = CONCAT('https://i.pravatar.cc/300?img=', 
    CASE id 
        WHEN 1 THEN '11'  -- Homme africain
        WHEN 2 THEN '22'  -- Homme africain
        WHEN 3 THEN '34'  -- Homme africain
        WHEN 4 THEN '45'  -- Homme africain
        WHEN 5 THEN '56'  -- Homme africain
        WHEN 6 THEN '13'  -- Homme africain
        WHEN 7 THEN '24'  -- Homme africain
        WHEN 8 THEN '35'  -- Homme africain
        WHEN 9 THEN '46'  -- Homme africain
        WHEN 10 THEN '57' -- Homme africain
        WHEN 11 THEN '14' -- Homme africain
        WHEN 12 THEN '25' -- Homme africain
        WHEN 13 THEN '36' -- Homme africain
        WHEN 14 THEN '48' -- Homme africain
        WHEN 15 THEN '59' -- Homme africain
        WHEN 16 THEN '15' -- Homme africain
        WHEN 17 THEN '26' -- Homme africain
        WHEN 18 THEN '37' -- Homme africain
        WHEN 19 THEN '49' -- Homme africain
        WHEN 20 THEN '60' -- Homme africain
    END) 
WHERE id BETWEEN 1 AND 20;
*/

-- Option avec Random User API (visages africains variés)
-- Décommentez cette section si vous voulez utiliser Random User API

/*
-- Génération d'URLs avec Random User API pour clients africains
UPDATE clients SET photo = CONCAT('https://randomuser.me/api/portraits/', 
    CASE WHEN id % 2 = 0 THEN 'men' ELSE 'women' END, 
    '/', (id + 10), '.jpg') 
WHERE id IN (1, 2, 3, 4, 5);

-- Génération d'URLs avec Random User API pour prestataires africains
UPDATE prestataires SET photo = CONCAT('https://randomuser.me/api/portraits/men/', 
    (id + 20), '.jpg') 
WHERE id BETWEEN 1 AND 20;
*/

