# PiePHP — Framework MVC & My Cinema

## Organisation et suivi du projet

La planification et la répartition des tâches ont été préparées avant le début
du développement. Notre tableau Trello centralise les étapes du projet, les
sous-tâches, les critères d’acceptation, les priorités et les dates cibles.

**[Consulter le tableau Trello du projet](https://trello.com/b/kmslRPuB/piephp-framework-mvc-my-cinema)**

## Documentation

[Inscription : fonctionnement, décisions et validations](docs/IMPLEMENTATION.md)

## Lancement avec Docker

Nous préparons `.env` une fois en suivant le [guide Docker](docs/DOCKER.md), puis :

```bash
docker compose up -d --build --wait
```

Nous ouvrons ensuite **http://localhost:8081**. Compose démarre les images
frontend et backend ainsi qu'une base MySQL dédiée.
