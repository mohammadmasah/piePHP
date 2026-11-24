USE piephp;

-- Local demo account only; password: CinemaDemo2026!
-- Keep existing accounts unchanged when rerunning this seed.
INSERT INTO users (first_name, last_name, email, password)
SELECT 'Demo', 'Cinema', 'demo@piephp.test',
       '$argon2id$v=19$m=65536,t=4,p=1$NnhJOEo4c3lYYlNZU2pwZQ$oAkZxQQN1S1zxsnWau5KaZlSHbg2Qxgd0H0oFx49iMo'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email = 'demo@piephp.test');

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

-- Resolve genre IDs by name and skip existing demo films.
INSERT INTO films (genre_id, title, description, director, duration, release_year)
SELECT id, 'Le voyage inattendu', 'Une aventure comique entre amis.', 'Camille Martin', 95, 2024
FROM genres
WHERE name = 'Comédie'
  AND NOT EXISTS (
      SELECT 1 FROM films WHERE title = 'Le voyage inattendu' AND director = 'Camille Martin' AND release_year = 2024
  );

INSERT INTO films (genre_id, title, description, director, duration, release_year)
SELECT id, 'Un nouveau départ', 'Une famille reconstruit sa vie dans une nouvelle ville.', 'Alex Bernard', 110, 2023
FROM genres
WHERE name = 'Drame'
  AND NOT EXISTS (
      SELECT 1 FROM films WHERE title = 'Un nouveau départ' AND director = 'Alex Bernard' AND release_year = 2023
  );

INSERT INTO films (genre_id, title, description, director, duration, release_year)
SELECT id, 'Au-delà des étoiles', 'Un équipage explore une planète inconnue.', 'Louise Robert', 125, 2025
FROM genres
WHERE name = 'Science-fiction'
  AND NOT EXISTS (
      SELECT 1 FROM films WHERE title = 'Au-delà des étoiles' AND director = 'Louise Robert' AND release_year = 2025
  );

-- Add two watched films for the demo user without duplicate history entries.
INSERT INTO historiques (user_id, film_id)
SELECT users.id, films.id
FROM users
CROSS JOIN films
WHERE users.email = 'demo@piephp.test'
  AND (
      (films.title = 'Le voyage inattendu' AND films.director = 'Camille Martin' AND films.release_year = 2024)
      OR (films.title = 'Au-delà des étoiles' AND films.director = 'Louise Robert' AND films.release_year = 2025)
  )
  AND NOT EXISTS (
      SELECT 1 FROM historiques
      WHERE historiques.user_id = users.id AND historiques.film_id = films.id
  );
