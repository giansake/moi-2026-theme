# MOI 2026 · Valutazione degli esperti

1 dicembre 2026 · sito locale, tema `moi-2026-theme` (branch `loveth-redaelli`), file Figma di progetto e deck del design system.
Cinque gruppi di esperti hanno lavorato in parallelo, in sola lettura, ognuno dal proprio punto di vista: contenuti, esperienza, tecnica, visual, prodotto e servizio.

## In una frase

Il sito ha una buona base: struttura chiara, accessibilità sopra la media, identità coerente e codice pulito. Però **promette racconti che ancora non ci sono**. Gli 80 workshop hanno solo titolo e tema, i giorni non portano a niente, mancano le pagine legali e la parte inglese. E la settimana è già cominciata.


## Gli esperti della lista, in breve

La lista indicata copre circa 60 ruoli. Qui sono raggruppati in 9 famiglie, con cosa guardano e quanto contano per MOI 2026: **alta** (decisiva), **media** (utile), **bassa** (marginale) o **no** (non pertinente).

| Famiglia | Ruoli | Cosa guardano | Per MOI |
|---|---|---|---|
| Strategia e contenuti | Content Strategist, Web Editor / Copywriter, UX Writer / Microcopy, SEO, Digital Publishing | cosa si dice, a chi, con che tono; titoli, link, etichette, ricerca organica | alta |
| Esperienza e ricerca | UX Designer, UX Researcher, Cognitive Psychologist / Behavioral Designer, Eye-tracking & Usability | flussi, carico cognitivo, leggi di Hick e Fitts, pattern di lettura F e Z, test con utenti veri | alta |
| Architettura dell’informazione | Information Architect, Taxonomy / Knowledge Graph, Card sorting e Tree testing | organizzazione, etichette, navigazione, ricerca e filtri (Rosenfeld & Morville) | alta |
| Interfaccia, visual e motion | UI Designer, Visual / Graphic Designer, Motion Designer, Interaction Designer, Digital Typographer, Information Designer / Data Viz, Creative Technologist | colore, tipografia, componenti, micro-interazioni, animazioni, sperimentazione (WebGL) | alta |
| Sistema e inclusione | Design Systems Architect, Accessibility Specialist, Inclusive & Ethical Designer, Sustainable Web Designer | coerenza tra codice, Figma e documenti; WCAG 2.2; niente dark pattern; peso delle pagine | alta |
| Sviluppo e infrastruttura | Front-End, Back-End, CMS / WordPress, Web Performance / Core Web Vitals, DevOps, Cybersecurity, QA & Device Tester | codice, velocità, sicurezza, test su browser e dispositivi | alta |
| Servizio e comunità | Service Designer, Community Manager, Newsletter & Audience Development, Multimedia / Transmedia, Podcast / Sound | percorso prima, durante e dopo; canali social; audio e video | media (niente obiettivi dopo la settimana) |
| Governance e dati | DPO / Privacy, Digital Rights & Copyright, AI & Ethics, Metadata / Schema.org, Archivista digitale, Fact-checker | diritti delle immagini, uso dell’AI, metadati, verifica delle fonti | media (niente raccolta di dati, quindi niente privacy e cookie) |
| Business e distribuzione | Product / Project Manager, Web Analyst, CRO, AdTech, Monetization, E-commerce, Distribution, Gamification, Spatial / AR, Conversation Design, Recommendation | ricavi, conversioni, pubblicità, store, app, chatbot | bassa o no: sito didattico aperto, di una settimana |

## Voti per area

| Area | Voto medio | Punto forte | Punto debole |
|---|---|---|---|
| Contenuti e SEO | 2,6 | testi di Redazione e Il progetto, etica dell’AI (4/5) | pagine vuote, nessuna anteprima social (0 og:, 0 JSON-LD) |
| Esperienza e accessibilità | 2,8 | filtri come link, focus, tab e menu accessibili (3,5/5) | “cosa succede oggi e dove” non ha risposta |
| Tecnica | 2,8 | escaping e ricerca sicura (3,5/5), niente servizi esterni | jQuery e font in 404, pagine legali assenti |
| Visual e design system | 2,7 | stati dei controlli uguali ovunque, moduli come materia del sito | token incompleti, Figma e codice non allineati |
| Prodotto e servizio | 1,9 | temi come chiave di navigazione | niente giorno, novità, firma; nessun piano per il “dopo” |

## I 10 problemi che tornano in più aree

1. **Workshop vuoti.** Tutti gli 80 workshop hanno solo il titolo: niente docenti, aula, giorno o testo. Lo segnalano tutti e cinque i gruppi.
2. **Giorni finti.** Le 5 card “Racconti del giorno” portano tutte a `/workshop/`, i giorni non hanno la data e non esiste un campo “giorno”.
3. **Ordine senza senso.** “Ultimi racconti” è casuale, l’archivio è alfabetico (in cima i titoli tra virgolette), “Racconti vicini” cambia a ogni visita.
4. **Pagine legali assenti.** Privacy, Cookie, Crediti e Accessibilità danno 404, quindi la riga legale del footer è vuota. Mancano anche liberatorie e consenso per le foto e un contatto per correzioni e rimozioni.
5. **Inglese annunciato ma assente.** Polylang non è installato, il file .po traduce 11 testi su circa 145 e i titoli inglesi non hanno `lang="en"`. In più 中文 compare in Figma e nel CSS, contro la regola “solo IT ed EN”.
6. **Condivisione povera.** Nessuna meta description, nessun Open Graph, tagline vuota. La sitemap espone ancora Hello world, Sample page e /author/admin/.
7. **Peso inutile.** jQuery, migrate e Bootstrap JS vengono caricati senza servire; ci sono 18 KB di CSS dei blocchi e la doppia immagine del simbolo in ogni card. I file Proxima Nova mancano: 3 richieste in 404 per visita, e serve comunque la licenza web.
8. **Design system disallineato.** In `:root` ci sono solo i colori. Il componente Figma della card mostra ancora “Tema · Formato · Giorno”. Le durate del movimento sono diverse tra codice e Figma. Restano i grigi freddi `#eaeaea` dentro una palette calda, e il deck è in Figtree.
9. **Etichette incoerenti.** “Racconti” nel menu e nell’H1, “Workshop” nel title e nell’URL. Il codice ITA-05 non è spiegato. “Intensive workshop” compare in inglese su pagine italiane.
10. **Dopo il 4 dicembre.** Non ci sono un flusso redazionale scritto (ruoli, revisione, checklist), indirizzi con l’anno, una pagina archivio o colophon, né un canale per le correzioni.

## Dove gli esperti non sono d’accordo (decidi tu)

- **Hover dei simboli al 50%.** Il motion designer dice che il simbolo che si rimpicciolisce sembra “ritirarsi” e che in hover partono 3 feedback insieme (card che sale, simbolo, sottolineatura). Propone un solo feedback, con il simbolo che cresce o ruota.
- **Bordo più ombra sulla card.** Per la UI sono due modi di staccarla: ne basta uno.
- **Raggi.** Oggi convivono 0, 8 e 999px: la proposta è un raggio unico.

## Vittorie rapide (sforzo piccolo, si fanno subito)

| # | Cosa | Chi |
|---|---|---|
| 1 | Card dei giorni oneste: data visibile e un solo link “Tutti i racconti” finché non c’è il filtro per giorno | chi insegna (home) |
| 2 | “Ultimi racconti” per data di pubblicazione, “Racconti vicini” in ordine fisso | chi insegna, Coppia 5 |
| 3 | 404.php del tema con frase MOI, ricerca e temi | chi insegna |
| 4 | Togliere jQuery, migrate, CSS dei blocchi, emoji; `loading="lazy"` sul simbolo premuto; togliere `console.log` | chi insegna |
| 5 | `.movimento-fermo` messo da uno script nell’head (niente animazioni per un attimo) e filtri chiusi già nel CSS su mobile (niente salto) | Coppia 1, Coppia 4 |
| 6 | Meta description e Open Graph (titolo, descrizione, immagine) dal tema, senza plugin | chi insegna |
| 7 | Etichette: “Racconti” anche nel title, “ITA/ENG” → “In italiano / In English”, frase fissa tutta in italiano, spazio prima delle frecce | Coppie 1, 4, 5 |
| 8 | Pulizia in bacheca: tagline, cancellare Hello world, Sample page, Uncategorized; un solo gruppo di campi “Workshop” | redazione, chi insegna |
| 9 | Nome del tema in testo nella card (anche solo per i lettori di schermo); bordo dei bottoni lingua almeno 3:1 | Coppie 1, 4 |

## Decisioni da prendere (servono a te o a NABA)

1. **Campi nuovi:**
   - “giorno” (da 1 a 5);
   - “In breve” (155 caratteri, per card, meta e social);
   - team autore e crediti come elenco ruolo/nome;
   - sottotitoli .vtt IT/EN e trascrizione;
   - audio;
   - autore e licenza delle foto.
2. **Lingue:** installare Polylang e completare il .po, e decidere su 中文 (toglierlo o scriverlo nelle regole).
3. **Font:** licenza web di Proxima Nova oppure un font OFL simile. Finché manca, togliere gli `url()` ai file assenti.
4. **Pagine legali e contatti:** Privacy, Cookie (con `localStorage` e il cookie di Polylang), Crediti, Accessibilità, un’email della redazione e una riga su consenso e rimozione.
5. **Hosting:** non pubblicare README, CLAUDE.md, setup/, esercizi/, docs/. Nascondere l’elenco utenti REST, `readme.html` e il generator; aggiungere gli header di sicurezza e la cache lunga sugli statici.
6. **Archivio dopo la settimana:** indirizzi con l’anno, pagina archivio e colophon, copia statica conservata, canale per le correzioni.

## Piano di ricerca con utenti (2–4 dicembre, in sede, senza strumenti esterni)

- **Chi:** 8–10 persone (5 studenti, 2 docenti, 2 visitatori o giornalisti, 1 persona con lettore di schermo o ingrandimento), 15 minuti a testa.
- **Test di usabilità (mercoledì–giovedì):** 4 compiti sul telefono personale:
  1. “Cosa c’è oggi pomeriggio e dove?”
  2. “Trova i workshop di un docente”
  3. “Trova un workshop di moda”
  4. “Da un articolo torna al tuo tema”
- **Tree test su carta (giovedì):** il menu di oggi contro “Workshop / Oggi / Temi / Redazione / Il progetto”.
- **Card sorting (venerdì):** 30 titoli da raggruppare, per verificare i 10 temi.
- **Misura senza tracciamento esterno:** log del server NABA (pagine viste, parole cercate), `?utm_source` nei link social, conteggio dei pezzi pubblicati dall’API di WordPress.

## Ruoli della lista non pertinenti

Monetizzazione e paywall, AdTech, e-commerce e distribuzione negli store, conversation design e recommendation engine: un racconto didattico di un’accademia resta aperto, non vende nulla, dura una settimana e ha circa 80 contenuti. Basta un sito mobile. Gamification: solo un leggero “scopri tutti i temi” con i 10 simboli, niente punti o badge.
