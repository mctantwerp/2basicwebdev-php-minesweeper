# Mijnenveger in PHP

Het bekende spel Mijnenveger, gebouwd met gewone PHP en een sessie. Geen database, geen JavaScript.

## Zo werkt het spel

- Een veld van 10 op 10 vakjes, rijen A tot J en kolommen 1 tot 10. Bij de start liggen er 10 mijnen op willekeurige plaatsen.
- Je draait een vakje om. Ligt daar een mijn, dan ben je dood en is het spel gedaan.
- Geen mijn? Dan zie je hoeveel mijnen er rond dat vakje liggen. Dat zijn de acht buren, de diagonalen tellen dus mee.
- Denk je dat ergens een mijn ligt, zet er dan een vlag op. Een vakje met een vlag kan je niet omdraaien, tot je de vlag weer weghaalt.
- Je wint als alle vakjes zonder mijn omgedraaid zijn.

![Flow chart](flow_chart.png)

## De bestanden

| Bestand | Wat het doet |
| --- | --- |
| `minesweeper.php` | De logica. Start de sessie en houdt het spel bij in `$_SESSION['game']`. |
| `index.php` | Toont het veld. Elk vakje is een knop in een POST formulier. |
| `reveal.php` | Draait het vakje om dat je aanklikte en stuurt je terug naar `index.php`. |
| `flag.php` | Zet een vlag of haalt ze weg. |
| `reset.php` | Start een nieuw spel. |

Alles wat uit het formulier komt, wordt gecontroleerd. Een vakje dat niet bestaat, geeft een melding die je één keer ziet (een flash message, zoals in de les).

## Lokaal draaien

Clone de repo in je Herd map met `git clone <url> php-minesweeper` en surf naar `php-minesweeper.test`. Of start de ingebouwde server van PHP in de map:

```bash
php -S 127.0.0.1:8000
```

## Opdracht

Speel eerst een paar potjes. Lees daarna `minesweeper.php` en zoek uit hoe het spel onthoudt waar de mijnen liggen, terwijl elke klik een nieuwe request is.

Bouw het daarna uit. Kies er zelf een paar:

- Je eerste klik is nooit een mijn. Leg de mijnen pas na die eerste klik.
- Draai je een vakje met 0 om, dan gaan de buren vanzelf mee open (flood fill, een mooie plek voor recursie).
- Een timer: bewaar in de sessie wanneer het spel begon en toon na het winnen hoe lang je deed.
- Je beste tijd blijft bewaard in een cookie, ook als je de browser sluit.
- Een moeilijkheidsgraad met meer mijnen of een groter veld.
