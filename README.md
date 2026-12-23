# Processing

**Lavorazioni generiche per l'ecosistema Laraxot: macchine, ordini di lavorazione e bilancio di massa.**

Il modulo gestisce le macchine e gli ordini di lavorazione che consumano e producono unità di magazzino, con bilancio di massa, genealogia dei lotti e tracciabilità a monte e a valle.

## Struttura

Modulo nwidart/laravel-modules standard: `app/`, `config/`, `database/`,
`lang/`, `routes/`, `tests/`. Nessuna dipendenza esterna oltre PHP, come dichiarato in `composer.json`.

## Documentazione

- [Indice della documentazione](docs/README.md)

## Sviluppo

- Branch di lavoro: `dev`
- Stack: Laravel 13, Filament 5, PHP

## Contribuire

Apri una issue su [GitHub](https://github.com/laraxot/module_processing_fila5/issues)
per proporre modifiche.

## Licenza

MIT, come dichiarato in `composer.json`.

## Confini
Macchine, ordini di lavorazione, bilancio di massa e genealogia lotti: stock in Warehouse, etichette in Labeling, rifiuti normativi in Waste.

## Documentazione
Manuali per tipo di utente in [`docs/manuals/`](docs/manuals/).
