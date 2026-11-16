# Règles de contribution — PiePHP

## Style PHP : PSR-12

Nous appliquons PSR-12 pour conserver un style commun et faciliter nos revues de code.
Nous retenons les règles suivantes et nous nous référons à
[la norme officielle PSR-12](https://www.php-fig.org/psr/psr-12/).

- Nous utilisons 4 espaces par niveau d’indentation, sans tabulations.
- Nous plaçons les accolades ouvrantes des classes et des méthodes sur une nouvelle ligne.
- Pour une condition simple, nous plaçons l’accolade ouvrante sur la ligne du `if`.
- Nous déclarons explicitement la visibilité des propriétés et méthodes : `public`, `protected` ou `private`.
- Nous nommons les classes en PascalCase et les méthodes en camelCase.
- Nous utilisons les fins de ligne LF et supprimons les espaces en fin de ligne.
- Dans un fichier contenant uniquement du PHP, nous n’ajoutons pas la balise fermante `?>`.

Avant chaque intégration, nous faisons relire nos modifications par l’autre membre du binôme,
qui vérifie notamment le respect de ces règles.
