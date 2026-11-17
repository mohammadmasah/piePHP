# Apache local — un seul port

Nous utilisons Apache sur `http://localhost:8080` avec `backend/` comme DocumentRoot.
PHP est exécuté par PHP-FPM. Les Alias exposent les ressources statiques de
`frontend/js`, `frontend/css` et `frontend/assets` sur le même serveur.
Nous n’utilisons plus le serveur temporaire PHP sur le port 8000.

## Configuration du poste du collègue

Nous copions `piephp-local.conf.example` dans le dossier de configuration Apache
local et remplaçons la valeur de `PIEPHP_ROOT` par le chemin absolu de notre clone.
Sur le Mac Homebrew de Mohammad, le fichier installé est :
`/opt/homebrew/etc/httpd/extra/piephp-local.conf`.

Nous ajoutons une seule fois dans `httpd.conf`, hors des blocs existants :

```apache
Include /opt/homebrew/etc/httpd/extra/piephp-local.conf
```

Nous adaptons ces chemins si notre installation Apache utilise un autre préfixe.
Le DocumentRoot et le bloc Directory du backend doivent eux aussi viser le clone
local, avec `AllowOverride All`, `mod_rewrite` et le gestionnaire PHP-FPM actifs.
Nous validons avec `httpd -t` avant de redémarrer Apache.

## Vérifier

```bash
curl -I http://localhost:8080/preview/register
curl -I http://localhost:8080/frontend/js/register.js
```

Nous attendons HTTP 200 pour les deux ressources. Dans le navigateur, les règles
du mot de passe doivent se cocher pendant la saisie. Une modification du fichier
JavaScript est disponible après rafraîchissement, sans commande de copie.

La route `/preview/register` est un aperçu de développement, pas une action MVC
d’inscription. Elle ne sauvegarde aucune donnée. Nous conservons le routage métier
existant et compléterons le Controller séparément.

Référence : [documentation officielle Apache — Alias](https://httpd.apache.org/docs/2.4/mod/mod_alias.html#alias).
