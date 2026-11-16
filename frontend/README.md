# Ressources frontend

Nous conservons une seule source JavaScript : `js/register.js`.
Apache la sert directement à l’adresse `/frontend/js/register.js` sur le port 8080.
Nous n’avons aucune copie à maintenir dans `backend/webroot/`.

Nous utilisons le même serveur pour le frontend et le backend :

- Aperçu de la vue : http://localhost:8080/preview/register
- JavaScript : http://localhost:8080/frontend/js/register.js

La route d’aperçu est temporaire : elle affiche uniquement la vue, sans traitement
ni création de compte. Nous la retirerons lorsque le rendu MVC sera disponible.

Configuration à reproduire sur chaque poste : [guide Apache](../docs/apache/README.md).
