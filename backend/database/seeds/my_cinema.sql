USE piephp;

-- Add demo genres without duplicating existing names.
INSERT INTO genres (name)
SELECT 'Comédie'
WHERE NOT EXISTS (SELECT 1 FROM genres WHERE name = 'Comédie');

INSERT INTO genres (name)
SELECT 'Drame'
WHERE NOT EXISTS (SELECT 1 FROM genres WHERE name = 'Drame');

INSERT INTO genres (name)
SELECT 'Science-fiction'
WHERE NOT EXISTS (SELECT 1 FROM genres WHERE name = 'Science-fiction');
