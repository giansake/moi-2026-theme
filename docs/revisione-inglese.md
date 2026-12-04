# Revisione dei testi inglesi · MOI 2026

Revisione di workshop.naba.it/en/ (46 pagine) e di languages/en_US.po, 3 dicembre 2026.
Regole: inglese da madrelingua, non letterario, frasi brevi e dirette come l'italiano, spelling britannico, sentence case nei titoli.
Ogni tabella: testo originale, revisione, motivo. Le modifiche vanno fatte in WordPress (pagine e campi dei workshop); il file .po è nel tema.

## Da fare prima di tutto

1. Testi rimasti in italiano nelle pagine EN: /en/archive/ (quasi tutta), /en/the-project/ (intro, Osservare/Immaginare/Dare forma, box dei temi, "Voci dai workshop"), Make It Real (descrizione intera), Editorial team (Contatti, "8 persone", etichette Instagram), "Testo di", "Aula", "Continua tra i racconti", "Foto:", "Rivedi l'apertura".
2. Note di lavoro rimaste online: "(I'll give you an example.)" in Overwhelming Nature, "( faccio esempio)" nella versione IT.
3. Copie EN mancanti: 25 racconti EN contro 40 IT. Mancano workshop nei temi Possible worlds, Beyond the image, Stories to invent, Bodies sounds spaces, New natures, Designing the impossible, e il filtro per lingua in diverse pagine tema.
4. Collegamenti Polylang da controllare: "As If" non è la traduzione di "Come se". I link precedente e successivo nelle schede EN non corrispondono a quelli IT.
5. Nomi da verificare (anche in IT): Pesaro/Pasero (Riot), Serravalle/Seravalle, "Miranda Prisley" va scritto "Miranda Priestly", "From Secret I Fashion".
6. Pagina 404: in inglese mostra ancora il testo standard del tema base, in italiano è vuota.
7. "ottanta workshop" contro "40" in the-project.

## Scelte uniformi per tutto il sito

- Firma dell'autore: sempre "Words by" (al posto di Written by, Edited by, By, Testo di).
- "Teacher:" con un solo docente, "Teachers:" con più docenti.
- "Room" al posto di "Aula".
- Pulsante "Stop motion" da cambiare in "Pause animations".
- Virgolette “ ” al posto di « ».


---

## Revisione interfaccia EN · MOI 2026

## Interfaccia sito

| Originale EN | Revisione | Motivo |
|---|---|---|
| Continua tra i racconti | More stories | Testo rimasto in italiano |
| Foto: Team Media MOI 2026 | Photos: Team Media MOI 2026 | Testo rimasto in italiano (altrove esiste già la versione EN) |
| Testo di | Words by | Testo rimasto in italiano; "Words by" è la firma standard |
| Rivedi l’apertura | Replay intro | Testo rimasto in italiano |
| Stop motion | Pause animations | "Stop motion" è una tecnica di animazione, qui è l'interruttore del movimento |
| Search the stories | Search stories | Etichetta più breve e convenzionale |
| Scroll through the photos · select one to enlarge it | Scroll the photos · select one to enlarge | Più breve, senza ripetizione |
| [aria-label] Gallery photos | [aria-label] Photo gallery | Ordine naturale in inglese |
| [aria-label] Main | [aria-label] Main menu | "Main" da solo è ambiguo per lo screen reader |
| Each theme brings together the workshops that start from the same question. | Each theme brings together workshops that start from the same question. | Articolo superfluo, calco dall'italiano |
| Take one step aside, and the same object becomes something else. | Take one step to the side and the same object becomes something else. | "step aside" significa "farsi da parte" |
| Listening with the skin, drawing with your steps. The body becomes an instrument. | Listen with your skin, draw with your steps. The body becomes an instrument. | Forma coerente (prima "the skin", poi "your"), più diretta |
| Plants, materials, ecosystems. Another way of living alongside what is alive. | Plants, materials, ecosystems. Another way of living alongside living things. | "what is alive" suona calcato |
| Looking isn’t enough. Photo, video and graphics search for what lies behind. | Looking isn’t enough. Photo, video and graphics look for what lies beneath. | "lies behind" resta sospeso; "beneath" è idiomatico |
| What if the world were different? We draw, tell and build what doesn’t exist yet. | What if the world were different? We draw, tell and build what doesn’t exist yet. | Nessuna modifica (ok) |
| [title] MOI 2026 » Comments Feed | (lasciare) | Stringa del core WordPress, non del tema |

Tutte le altre etichette (Menu, Search, Close, Back to top, Skip to content, Next, ← Previous, Dark mode, Follow us, Credits, Editorial team, Teachers, Accessibility statement, 1 min read, ecc.) vanno bene.

## en_US.po

| msgid | msgstr attuale | proposta | motivo |
|---|---|---|---|
| Workshop | Workshop | Workshop (card) / Workshops (titolo archivio) | In archive-workshop.php:22 è il titolo della pagina elenco: in inglese va al plurale; serve un contesto separato (_x) per distinguerlo dalla card |
| Docenti | Teachers | Teachers | Ok, coerente con l'interfaccia |
| Redazione | Editorial team | Editorial team | Ok |
| Tutti i workshop | All workshops | All workshops | Ok |
| Tutti | All | All | Ok |
| MOI Copertina / MOI Due colonne / header tema | (vuoto) | (lasciare vuoto) | Visibili solo in admin, non serve tradurli |

---

## Revisione EN · lotto 1

Spelling di riferimento: britannico (il sito usa già recognisable, jewellery, metres, colour).

## https://workshop.naba.it/en/

| Originale EN | Revisione | Motivo |
|---|---|---|
| Intensive workshop, 30 Nov – 4 Dec. | Workshop week, 30 Nov – 4 Dec. | "Intensive workshop" al singolare suona come un solo corso; è una settimana di workshop |
| Intensive workshop | Workshop week | Come sopra |
| Scroll, press Enter or click to enter. Space pauses the motion. | Scroll, press Enter or click to come in. Press Space to pause the animation. | Evita "enter" ripetuto; "pauses the motion" poco naturale |
| 20 stories / 22 stories / 9 stories / 6 stories / 1 story | (verificare) | I conteggi EN (20, 22, 9, 6, 1) non corrispondono all'IT (24, 32, 20, 12, 2): mancano copie EN di alcuni racconti |
| Rimembrando il Futuro | Rimembrando il Futuro | Nome proprio del collettivo: resta, nessuna modifica (solo nota) |
| Ten workshop themes. Each theme has its own identity module. | Ten workshop themes, each with its own identity module. | Frase più fluida, una sola frase |

## https://workshop.naba.it/en/archive/

| Originale EN | Revisione | Motivo |
|---|---|---|
| Matter of Identity · dal 2018 | Matter of Identity · since 2018 | Testo rimasto in italiano |
| Archivio | Archive | Testo rimasto in italiano (e nell'IT questo titolo non compare: controllare il template) |
| Dal 2018 MOI cambia tema e identità ogni anno. Qui trovi tutte le edizioni, dalla più recente: apri un sito per tornare dentro quell'anno. | Since 2018 MOI has changed its theme and identity every year. Here you'll find every edition, starting from the latest: open a site to step back into that year. | Paragrafo non tradotto |
| Edizione in corso | Current edition | Testo rimasto in italiano |
| Fantasy | Fantasy | Corretto, nessuna modifica (solo nota) |
| 30 nov – 4 dic 2026 | 30 Nov – 4 Dec 2026 | Date in formato italiano |
| Vai all'edizione | Go to this edition | Testo rimasto in italiano |
| (edizione 2025, sito esterno) … (edizione 2018, sito esterno) | (2025 edition, external site) … (2018 edition, external site) | Testo nascosto per screen reader rimasto in italiano, tutte le annate |
| Ogni edizione lascia domande aperte. Quelle di quest'anno sono nei racconti di MOI 2026. | Every edition leaves questions open. This year's are in the MOI 2026 stories. | Testo rimasto in italiano |

## https://workshop.naba.it/en/the-project/

| Originale EN | Revisione | Motivo |
|---|---|---|
| Matter of Identity · edizione 2026 | Matter of Identity · 2026 edition | Testo rimasto in italiano |
| Che cosa succede quando immaginiamo? Per cinque giorni, ottanta workshop mettono alla prova la fantasia. Incontrano altri linguaggi, sbagliano, riprovano e scoprono che forma può prendere un'idea. | What happens when we imagine? For five days, eighty workshops put fantasy to the test. They meet other languages, get things wrong, try again and find out what shape an idea can take. | Paragrafo non tradotto. Nota: "ottanta" contrasta con "40 workshops" subito sotto, verificare anche l'IT |
| The theme in brief | The theme in brief | Ok (solo nota: i blocchi sotto sono in italiano) |
| Da uno sguardo nasce un'idea | An idea starts with a look | Non tradotto |
| Tutto comincia da ciò che percepiamo. Un'immagine, un suono, un gesto suggeriscono qualcosa che ancora non c'è. La fantasia è lo spazio tra quello che vediamo e quello che potrebbe esistere. | It all starts with what we perceive. An image, a sound, a gesture hint at something that isn't there yet. Fantasy is the space between what we see and what could exist. | Non tradotto |
| Osservare | Observe | Non tradotto |
| Fermarsi su un dettaglio, ascoltare un suono, seguire un gesto. La percezione mette in relazione ciò che incontriamo e il modo in cui lo viviamo. | Stop on a detail, listen to a sound, follow a gesture. Perception links what we come across with the way we experience it. | Non tradotto |
| Immaginare | Imagine | Non tradotto |
| Un personaggio o un mondo inventato possono coinvolgerci anche quando sappiamo che non sono reali. È lo spazio del «come se». | An invented character or world can draw us in even when we know it isn't real. This is the space of the "as if". | Non tradotto |
| Dare forma | Give it shape | Non tradotto |
| Un'intuizione diventa una prova, poi una scelta, poi un progetto. Nei workshop le mani e i materiali verificano quello che la mente ha immaginato. | A hunch becomes a test, then a choice, then a project. In the workshops, hands and materials try out what the mind has imagined. | Non tradotto |
| Il «come se» | The "as if" | Non tradotto |
| Dentro un'altra possibilità | Inside another possibility | Non tradotto |
| «tutto possiede il carattere del come-se.» | "Everything bears the character of the as-if." | Citazione non tradotta; allineata alla frase del testo lungo |
| Guido Tattoni e Simone Domenico Liscio | Guido Tattoni and Simone Domenico Liscio | "e" italiano |
| Siamo a teatro. Sappiamo che gli attori interpretano una parte, eppure seguiamo la storia, ci lasciamo coinvolgere. La fantasia rende possibile questa esperienza: entriamo in un mondo che esiste davanti a noi nella forma del «come se». | We're at the theatre. We know the actors are playing a part, yet we follow the story and let ourselves get caught up in it. Fantasy makes this possible: we step into a world that exists in front of us in the form of the "as if". | Non tradotto |
| Esplora il «come se» | Explore the "as if" | Non tradotto |
| The interdisciplinary activities and workshops of the Academy return once again to the question of perception, taken as the theoretical axis and starting point for experimentation across different artistic languages. | The Academy's interdisciplinary activities and workshops return to the question of perception, taken as the theoretical axis and the starting point for experimenting across different artistic languages. | "return once again" ridondante; genitivo più naturale |
| Within this framework, the focus of the current academic year is the concept of fantasy. | Within this framework, this year's focus is the concept of fantasy. | Più asciutto, come l'IT ("il focus dell'anno") |
| In order to give this question a deeper meaning, it is necessary to begin with phenomenology, understood as a descriptive philosophical inquiry into immediate experience "as it manifests itself to consciousness". (Note: free translation from …) | To give this question deeper meaning, we need to start from phenomenology, understood as a descriptive philosophical inquiry into immediate experience "as it manifests itself to consciousness" (our translation; Costa Vincenzo, Franzini Elio, Spinicci Paolo, La Fenomenologia, Torino, Einaudi, 2002). | "In order to… it is necessary" pesante; "Note: free translation from" goffo, vale per tutte le note sotto |
| (Note: free translation from Rozzoni, Claudio, a cura di (2017) …) | (our translation; Rozzoni, Claudio, ed. (2017) …) | "a cura di" non tradotto; formula nota uniforme, applicare a tutte e tre le occorrenze |
| Without entering here into the complex theoretical articulation of the question, what we wish to highlight is the specific value attributed, within this theoretical framework, to performance, a notion that extends across all artistic disciplines. | Without going into the full theoretical detail here, what we want to highlight is the specific value this framework gives to performance, a notion that applies across all artistic disciplines. | Calco dall'italiano, frase appesantita |
| The spectator knows from the very first moment that what they are witnessing is not a real action, but a series of quasi-actions. Seated in the audience, they find themselves inhabiting a space of neutrality. | From the very first moment, spectators know that what they are watching is not real action but a series of quasi-actions. Sitting in the audience, they find themselves in a space of neutrality. | "inhabiting" enfatico; ordine più naturale |
| "Neither I nor my neighbor, at the theatre, can alter the fate of Hamlet". | "Neither I nor the person next to me at the theatre can change Hamlet's fate." | Spelling US "neighbor" in testo UK; virgole e punteggiatura |
| …from design in all its forms to cinema, from new technologies to the most experimental practices. | …from every kind of design to cinema, from new technologies to the most experimental practices. | Lieve, più naturale |
| Building on these theoretical premises, this year's interdisciplinary activities invite students, guests, professionals, and academics to explore the concept of fantasy as a generative device. The dialogue remains open, and the proposals emerging here may continue to develop beyond the boundaries of the individual activities. | Building on these premises, this year's interdisciplinary activities invite students, guests, professionals and academics to explore fantasy as a generative device. The conversation stays open, and the ideas that emerge here may keep developing beyond the individual activities. | Virgola di Oxford non UK; più scorrevole |
| Dieci temi | Ten themes | Non tradotto (in EN compare "Ten themes" sopra: verificare duplicato) |
| Da quale tema vuoi cominciare? | Which theme do you want to start with? | Non tradotto |
| Corpi, immagini, materia, storie: dieci temi attraversano i workshop. Comincia da quello che ti incuriosisce e segui chi ci ha lavorato. | Bodies, images, matter, stories: ten themes run through the workshops. Start with the one that makes you curious and follow the people who worked on it. | Non tradotto |
| Voci dai workshop | Voices from the workshops | Non tradotto |
| Tra le idee e le mani | Between ideas and hands | Non tradotto |

## https://workshop.naba.it/en/themes/bodies-sounds-spaces/

| Originale EN | Revisione | Motivo |
|---|---|---|
| Theme 06 · 2 workshops | (verificare) | IT ha 6 workshop, EN solo 2: mancano 4 copie EN |
| Scores, performance, sound maps and scents: the body listens to space and lives in it. | Scores, performance, sound maps and scents: the body listens to space and inhabits it. | Più fedele a "lo abita"; "lives in it" ambiguo |
| Every workshop has its own story. | Every workshop has its own story. Pick a language to see only those. | Manca la seconda frase e il filtro lingua presenti in IT (e nella pagina tema 03 EN) |
| Towards a Constellation of Fog: Between the Visible and the Invisible | (titolo docente, ok) | Solo nota: in IT è sentence case; in EN Title Case, valutare uniformità |

## https://workshop.naba.it/en/themes/matter-changes-shape/

| Originale EN | Revisione | Motivo |
|---|---|---|
| Theme 03 · 6 workshops / All · 6 / In English · 5 | (verificare) | IT 8 workshop, EN 6: mancano "Dirt, decay…" e "Hybrids…" |
| Corsets, embroidery, felt, inks and jewellery: hands transform matter and give it new meaning. | Corsets, embroidery, felt, inks and jewellery: hands transform matter and give it a new meaning. | Lieve, più vicino all'IT |
| Corsetry: History and Techniques | Corsetry history and techniques | Titolo diverso dall'IT (che è già in inglese): usare lo stesso, sentence case |

## https://workshop.naba.it/en/workshop/

| Originale EN | Revisione | Motivo |
|---|---|---|
| [title] MOI 2026 » Workshop Feed | MOI 2026 » Workshop feed | Sentence case |
| Show 25 stories / 25 stories | (verificare) | IT ha 40 racconti, EN 25: mancano 15 copie EN; anche aree e docenti (27 vs 46) |
| Sort: most recent / title A–Z | Sort by: newest / title A–Z | Più naturale per un'interfaccia |
| 0 active | 0 active | Ok |
| Spin the critic circle. La critica giocando tra opere e realtà | Spin the critic circle. Criticism at play between works and reality | Metà titolo in italiano (e manca la virgola presente in IT); se il docente vuole il titolo IT, lasciare con virgola |
| Becoming Sounds – Sonic Alter Egos and Imaginary Identities | Becoming sound – sonic alter egos and imaginary identities | Titolo docente già inglese in IT: "Sounds" diverso e Title Case; usare quello originale |
| Who Am I? | Who am I? | Sentence case, come IT |
| Make It Real | Make it real — branding as performance | Manca il sottotitolo presente in IT |
| Riot. … acts of reappropriations | Riot. … acts of re-appropriation | Errore: "acts of" vuole singolare/plurale coerente; IT ha "re-appropriations", verificare con docente |
| As If: figurative patterns between fantasy and abstraction | (verificare) | In IT esistono due workshop distinti ("Come-se" di Piero Corva e "Come se" di Natascia Fenoglio): in EN il titolo di Corva è attribuito a Fenoglio |
| Dream Machines: Human Imagination Guiding the Machine | Dream machines: human imagination guiding the machine | Sentence case |
| Overwhelming Nature: Imagining the Anthropocene in Comics | Overwhelming nature: imagining the Anthropocene in comics | Sentence case, come IT |
| Independent publishing: genesis, history, analysis, and creative culture of editorial products outside major publishing groups | Independent publishing: origins, history, analysis and creative culture of publications outside the big publishing groups | "editorial products" calco; virgola di Oxford |

Nota generale: gli altri titoli in Title Case (Jewellery Between Sign and Meaning…, The Pataphysics of the Pixel, An Intergalactic Guide for Illustrators, Towards a Constellation of Fog…, The Trap and the As-If…, Mikrokosmos…, What Is a Cinema?) vanno portati in sentence case per coerenza con il resto del sito.

## https://workshop.naba.it/en/workshop/becoming-sounds-sonic-alter-egos-and-imaginary-identities/

| Originale EN | Revisione | Motivo |
|---|---|---|
| Becoming Sounds – Sonic Alter Egos and Imaginary Identities | Becoming sound – sonic alter egos and imaginary identities | Il titolo originale del docente è già in inglese: "Sounds" è un errore |
| Teachers: Igor Muroni | Teacher: Igor Muroni | Singolare con un solo docente (vale per tutte le schede) |
| Music becomes the starting point for creating a different identity, or perhaps for bringing out something that normally remains hidden. Students work on creating an alter ego, imagining what it might be like, what kind of voice it might have and which sound could represent it. The process also explores the history of music and the evolution of sound. Among the references mentioned are figures such as Marilyn Monroe and Michael Jackson, artists who created a recognisable image through their voice, music and the way they presented themselves to the public. Comparing these figures helps students understand sound as an essential part of identity. | Music becomes the starting point for building a different identity, or maybe for bringing out something that usually stays hidden. Students create an alter ego, imagining what it might be like, what voice it might have and what sound could represent it. The workshop also looks at the history of music and how sound has changed. References include Marilyn Monroe and Michael Jackson, artists who built a recognisable image partly through their voice, their music and the way they presented themselves. Looking at these figures helps students see sound as part of identity. | "creating…creating" ripetuto; "essential" aggiunto rispetto all'IT; più scorrevole |
| "Music can communicate something about who we are without the need to speak." This is what Asia tells us. The alter ego thus becomes an opportunity to step outside one's usual patterns. As she speaks, the student imagines a version of herself who is freer, more confident and stronger, almost the opposite of who she is. It is not simply about inventing a character, but about using sound to explore different possibilities and give shape to another side of one's personality. It is a way of asking which aspects of ourselves we would like to bring to the forefront. | "Music can say something about who we are without us having to speak," Asia tells us. So the alter ego becomes a chance to break out of your usual patterns. As she talks, she imagines a freer, more confident, stronger version of herself, almost her opposite. It isn't just about inventing a character, but about using sound to explore different possibilities and give shape to one side of your personality. It's a way of asking which parts of ourselves we'd like to bring to the front. | "thus", "one's" formali; tono più diretto |

## https://workshop.naba.it/en/workshop/fly-naba-fly-2/

| Originale EN | Revisione | Motivo |
|---|---|---|
| Two tables, one idea: giving new life to unsold sweatshirt fabrics and tote bags by NABA. | Two tables, one idea: giving new life to fabric from unsold NABA sweatshirts and tote bags. | Ordine delle parole innaturale |
| How to do it? Inventing fabrics with reclaimed material, giving it the value it deserves. Because everything can be found and rethought and given new life. | How? By reinventing fabrics with reclaimed material and giving it the value it deserves. | L'ultima frase non c'è in IT: togliere |
| Entering the classroom, there is a lively atmosphere, punctuated by the muscle that makes the work experience with greater transport and enthusiasm. | (eliminare) | Frase senza senso ("the muscle…"), assente in IT |
| It's nice to see everyone collaborating with each other, stealing each other's glue, threads, colors, and ideas. Each has an impressive shelf full of fabrics and leathers useful for creating. Over the course of the two days, scissors and smiles are exchanged from one table to another. Everyone finishes by running the iron over their creations in the corner of the room. | It's great to see everyone working together, pinching each other's glue, thread, colours and ideas. There's a huge shelf full of fabrics and leathers to work with. Over the two days, scissors and smiles pass from table to table. At the end, everyone irons their creations in the corner of the room. | "colors" US; "collaborating with each other" ridondante; frasi più naturali |
| From a tote bag to a shirt bag; this is just one example of what couples and small groups do in this upcycling space. | Turning a tote bag into a shirt bag is just one example of what pairs and small groups do in this upcycling space. | "couples" = coppie sentimentali; punto e virgola errato |
| In this place, fabrics overlap with other fabrics, cultures and ideas, which fly who knows where. | Here, fabrics layer over other fabrics, cultures and ideas, which then fly abroad and spread NABA's values. | Significato diverso dall'IT |
| Edited by Aurora Soragna | Written by Aurora Soragna | Le altre schede usano "Written by"; "Edited" significa curato |
| 1031 characters | (verificare) | Conteggio non coerente con il testo rivisto |

## https://workshop.naba.it/en/workshop/introduction-to-felt-making-2/

| Originale EN | Revisione | Motivo |
|---|---|---|
| For most of us, when we hear the word felt, the first thing that comes to mind is sheep… and what do sheep produce? Wool, right? At this point, the first field of design we tend to associate with wool is fashion design. Am I right? Perhaps. However, this is only a small part of what this material can offer. | When most of us hear the word felt, the first thing we think of is sheep… and what do sheep give us? Wool, right? So the first design field that comes to mind is fashion. Did I guess right? Maybe. But that's only a small part of what this material can do. | Più colloquiale come l'IT |
| Felt is a material with a wide range of physical properties and applications. It can be semi-transparent, rigid, soft or lightweight. It can provide insulation against the cold, is widely available and, above all, is natural. | Felt has many physical properties and uses: it can be semi-transparent, stiff, soft or light. It keeps out the cold, you can find it anywhere and, above all, it's natural. | Più asciutto |
| This material is particularly used in cold regions, such as the Caucasus, where homes are located at altitudes of over 2,000 metres above sea level. It is also used in textiles to create clothing, rugs and decorative elements. But its applications do not stop there: felt is also used in interior design and art. | Felt is especially common in very cold places like the Caucasus, where homes sit more than 2,000 metres above sea level. It's also used in textiles for clothing, rugs and decorations, and beyond that in interior design and art. | "altitudes of over… above sea level" ridondante |
| There are several techniques for working with this material, seven in total. During the workshop, particular attention is given to the wet felting technique, which involves using water and soap. The wool is soaked in this mixture and then pressed with a perforated sheet. Another layer is added on top of the first, creating a layered structure through the interlocking of the fibres. | There are seven techniques for working felt. The workshop focuses on wet felting, which uses water and soap: the wool is soaked, then pressed with a perforated sheet. A second layer goes on top of the first, and the fibres interlock to build up the layers. | "several… seven in total" goffo |
| For their final project, students will be free to create their own felt object in whichever way they prefer: a lampshade, an artwork featuring different patterns, furnishings or panels designed to provide thermal insulation. The possibilities are open, leaving plenty of room for their creativity and imagination. | For the final project, students can make their felt piece however they like: a lampshade, an artwork with different patterns, furnishings, insulating panels… leaving plenty of room for their imagination. | Più diretto; "possibilities are open" aggiunto |
| Testo di Greta Carrera | Written by Greta Carrera | Testo rimasto in italiano |

## https://workshop.naba.it/en/workshop/mikrokosmos-experimental-animation-between-perception-matter-and-synthetic-worlds/

| Originale EN | Revisione | Motivo |
|---|---|---|
| Mikrokosmos – Experimental Animation Between Perception, Matter and Synthetic Worlds | Mikrokosmos – experimental animation between perception, matter and synthetic worlds | Sentence case come IT |
| Well, quite a few… During the very first day of the workshop, students managed to collect over a thousand files, all within the campus. They gathered both natural and synthetic materials, such as tree bark, beads, leaves, insects, ink and much more, using them as starting points for their research. Through microscopic footage, they also extracted granular sounds, eventually creating a collection of textures and photographs. | Quite a few… On the first day alone, students collected over a thousand files without leaving the campus. They gathered natural and synthetic things – bark, beads, leaves, insects, ink and more – to research, and pulled granular sounds from microscopic footage, ending up with a collection of textures and photos. | Più scorrevole, meno "eventually/managed" |
| The aim of the workshop is to produce a video made up of ambiguous perceptual environments, creating a sense of disorientation through the combination of the collected textures. What are we actually looking at? Just textures? Microscopic images? Details of everyday objects? | The goal is to make a video of ambiguous perceptual environments, combining the textures to disorient the viewer. What are we actually looking at? Just textures? Microscopic images? Details of objects? | "everyday" aggiunto rispetto all'IT; più asciutto |
| Students have the opportunity to work both individually and in groups, while also experimenting with whichever texture-application techniques interest them most. This freedom allows each participant to develop a different outcome, moving beyond the workshop's initial concept. | Students can work alone or in groups and apply the textures in whatever way interests them most, reaching results that move away from the workshop's starting idea. | Seconda frase aggiunta rispetto all'IT; più diretto |

## https://workshop.naba.it/en/workshop/the-fantasy-of-her-from-sacred-icon-to-fashion-image-2/

| Originale EN | Revisione | Motivo |
|---|---|---|
| «In a world that continually strives for perfection, imperfection is perhaps the most precious thing we can preserve", says Professor Angelica Moschin. "In the age of artificial intelligence and social filters, we must remember to seek out humanity, what makes us authentic.» | "In a world that's always chasing perfection, imperfection may be the most precious thing we can hold on to," says Angelica Moschin. "In the age of AI and social media filters, we need to remember to look for our humanity, what makes us authentic." | Virgolette miste « " (errore anche in IT); "Professor" non usuale in UK per docenti |
| The workshop The Fantasy of Her – From Secret I Fashion explores possible representations of the feminine through three key concepts: construction, dissolution, and invisibility. A journey that intertwines photography and literature, inspired by the shots of Chen Man and Michelle Kunt and the thought of the writer Cristina Campo. | The Fantasy of Her – From Sacred Icon to Fashion Image explores ways of representing the feminine through three key ideas: construction, dissolution and invisibility. It weaves together photography and literature, drawing on the photographs of Chen Man and Michelle Kunt and the writing of Cristina Campo. | "From Secret I Fashion" è un refuso del titolo (anche in IT); "journey" da evitare; virgola di Oxford |
| From the hyper-constructed, perfect and flawless female image, we move on to the fractures and imperfections introduced by Chen Man, up to the wild, rebellious and liberated feminine of Michelle Kunt. With Cristina Campo, however, invisibility becomes a conscious choice: to escape the gaze, leave the scene and inhabit silence. An idea also evoked by Sara Ramon's shots. | From the hyper-constructed, flawless female image, we move to the cracks and imperfections Chen Man brings in, and on to Michelle Kunt's wild, rebellious, free femininity. With Cristina Campo, invisibility becomes a deliberate choice: slipping out of view, leaving the stage, living in silence. Sara Ramon's photographs evoke the same idea. | "perfect and flawless" ridondante; "however" fuori posto; frase nominale |
| After a theoretical lesson, the participants, divided into small groups, choose a card between construction, dissolution and invisibility and create an «appearance»: an image capable of uniting body, matter and sensations, evoking scents, temperatures and atmospheres. The end result is free, open to photographs, objects and artefacts, leaving room for imagination and personal expression. | After a theory lesson, participants split into small groups, draw a card – construction, dissolution or invisibility – and create an "apparition": an image that brings together body, matter and sensations, evoking scents, temperatures and atmospheres. The final result is open: photos, objects, artefacts, with room for imagination and personal expression. | "apparizione" = apparition; virgolette inglesi; "choose a card between" calco |
| (assente) | Written by Asia Scalone | Manca la firma presente nelle altre schede |

## https://workshop.naba.it/en/workshop/what-is-a-cinema/

| Originale EN | Revisione | Motivo |
|---|---|---|
| What Is a Cinema? | What is a cinema? | Sentence case |
| (assente sotto le date) | Elena Modelli and Aurora Soragna | Manca il nome degli autori in testa, presente in IT |
| If I told you—no more velvet seats, no more scent of popcorn, and no more total darkness—what would you think? Answering this question is the workshop led by instructor and architect Diego Terna. | What if I told you: no more velvet seats, no more smell of popcorn, no more total darkness? What would you think? The workshop led by teacher and architect Diego Terna sets out to answer. | Inversione "Answering this question is…" innaturale; trattini US senza spazi |
| At a time when traditional movie theaters are losing audiences, film screening is being reborn in alternative venues such as floating spaces, late-night microcinemas, and hybrid or underground environments. | At a time when traditional cinemas are losing audiences, screenings are coming back to life in other places: floating spaces, late-night microcinemas, hybrid or underground venues. | "movie theaters" US |
| For Terna, cinema is above all an ambiguous public space, capable of bringing together individual privacy and collectivity. Drawing inspiration from Ettore Sottsass's Metaphors, the instructor steps into the role of the client and sets a tight challenge: in three days, students must experience the entire architectural process, designing and building six small cinemas in the courtyard of the NABA campus using only three materials—rope, wooden slats, and a white sheet. | For Terna, a cinema is above all an ambiguous public space that holds together individual privacy and the collective. Taking his cue from Ettore Sottsass's Metafore, he plays the client and sets a tight challenge: in three days, students go through the whole architectural process, designing and building six small cinemas in the NABA courtyard with just three materials: rope, wooden slats and a white sheet. | "instructor" US/non usato altrove; virgola di Oxford; titolo opera |
| The most intriguing detail is observing who is sitting in the classroom. Although only two participants study interior design, everyone is ready to become an architect for seventy-two hours. On the final day, the projectors will light up for the premiere screening of the short films. | The most interesting thing is who's in the room. Only two participants study interior design, yet everyone is ready to be an architect for seventy-two hours. On the last day, the projectors switch on for the first screening of the short films. | Più naturale; tempo verbale coerente |
| By Elena Modelli and Aurora Soragna | Written by Elena Modelli and Aurora Soragna | Uniformare alla firma delle altre schede |

## Note trasversali

- Molte pagine EN hanno meno workshop/racconti dell'IT: mancano copie EN (non è un problema di testo ma di contenuti).
- "Teachers:" al plurale anche con un solo docente: usare "Teacher:" / "Teachers:" in base al numero (stringa del template).
- Firma degli autori incoerente (Written by / Edited by / By / Testo di): uniformare a "Written by".
- I link "related" in fondo alle schede EN puntano a workshop diversi dall'IT: verificare se è voluto.

---

## Revisione EN · lotto 2

Spelling di riferimento: britannico (il sito usa già *colour*, *programme*, *jewellery*, *self-defence*). Niente virgola di Oxford, trattini lunghi con spazi o due punti come nel resto del sito.

## https://workshop.naba.it/en/?s=design

| Originale EN | Revisione | Motivo |
|---|---|---|
| 5 stories (risultati) | (contenuto) | In EN 5 risultati, in IT 9: mancano le versioni EN di The chain reaction project, Designing with colour intelligence, Souvenir de Milan, Hybrids, From Sustainable Development Goals to action (da verificare in Polylang) |
| Make It Real / Pietro Paciullo | (contenuto) | Card senza date, a differenza delle altre; in IT non compare tra i risultati |
| Jewellery Between Sign and Meaning: A Phenomenological Approach to Design | Jewellery between sign and meaning: a phenomenological approach to design | Facoltativo: title case all'americana, l'IT usa sentence case; titolo del docente, decidere in redazione |

## https://workshop.naba.it/en/credits/

| Originale EN | Revisione | Motivo |
|---|---|---|
| the splash screen and the Home page, the "The project" page. | the splash screen, the home page and the "The project" page. | "home page" minuscolo in inglese; elenco più scorrevole |
| the theme tiles and the motion of their symbols, the row of days with their dates, the first versions of the footer and of the workshop page. Giada also the subtitle field. | the theme tiles and how their symbols move, the row of days with dates, and the first versions of the footer and the workshop page. Giada also built the subtitle field. | "Giada also the subtitle field" è senza verbo; "motion of their symbols" suona tradotto |
| The edition text | Text for this edition | Calco dell'italiano |
| The modules and colours of Matter of Identity 2026 are NABA's visual identity for this edition. | The modules and colours of Matter of Identity 2026 make up NABA's visual identity for this edition. | "are NABA's identity" suona innaturale |

## https://workshop.naba.it/en/themes/

| Originale EN | Revisione | Motivo |
|---|---|---|
| pick one and follow the stories of those who went through it. | pick one and follow the stories of the people who took part. | "went through it" è ambiguo in inglese |

## https://workshop.naba.it/en/themes/changing-perspective/

| Originale EN | Revisione | Motivo |
|---|---|---|
| Archives, riots, borders and criticism: looking at the world from another angle, to read it better. | Archives, riots, borders and criticism: looking at the world from another angle to understand it better. | "read the world" è calco; virgola superflua |
| Every workshop has its own story. Pick a language to see only those. | Every workshop has its own story. Choose a language to filter them. | "to see only those" poco chiaro |
| Riot. Sites of critical engagement, images of disobedience, acts of reappropriations | Riot. Sites of critical engagement, images of disobedience, acts of re-appropriation | Titolo: plurale "reappropriations" scorretto dopo "acts of"; l'IT ha "re-appropriations", allineare |
| Spin the critic circle. La critica giocando tra opere e realtà | Spin the critic circle. La critica, giocando tra opere e realtà | Titolo: manca la virgola presente nell'IT (parte italiana lasciata, workshop in italiano) |
| (titolo grande) | — | L'IT mostra il nome del tema "Cambiare prospettiva" come titolo a due righe, l'EN no: verificare il template |

## https://workshop.naba.it/en/themes/new-natures/

| Originale EN | Revisione | Motivo |
|---|---|---|
| Theme 07 · 1 workshop / The workshop of this theme | Theme 07 · 2 workshops / The 2 workshops of this theme | Manca la versione EN di "From Sustainable Development Goals to action" (IT ne ha 2); mancano anche il filtro lingua |
| Animals, plants and biomaterials: imagining the nature still to come. | Animals, plants and biomaterials: imagining the nature to come. | "still to come" pesante |
| Overwhelming Nature: Imagining the Anthropocene in Comics | Overwhelming nature: imagining the Anthropocene in comics | Facoltativo: sentence case come nell'IT |

## https://workshop.naba.it/en/workshop/an-intergalactic-guide-for-illustrators/

| Originale EN | Revisione | Motivo |
|---|---|---|
| (riga autore sotto Area) | Greta Carrera | Nell'EN manca il nome dell'autrice in testata, presente nell'IT |
| What if, in the future, we could travel across the galaxy and spend our holidays on ten different planets beyond Earth? This illustration workshop divides students into groups, each assigned a planet with a different theme. | What if, one day, we could travel across the galaxy and go on holiday to ten other planets besides Earth? In this illustration workshop students work in groups, and each group gets a planet with its own theme. | Più diretto, meno burocratico |
| The goal is to design the cover of an Intergalactic Guide for the assigned planet, embracing imagination and creativity while drawing inspiration from novels, magazines and publications such as Urania, an Italian science-fiction book series first published in 1952. | The goal is to design the cover of an "intergalactic guide" to your planet, letting your imagination run free and taking ideas from novels, magazines and guides such as *Urania*, an Italian science-fiction series published since 1952. | "embracing imagination and creativity" enfatico; virgolette e corsivo come nell'IT |
| The choice of materials is entirely up to the students: from paper and pen to digital tools such as Procreate. | Materials are up to you: paper, pen or Procreate. | Più breve, seconda persona come il tono del sito |
| In this way, alternative and dystopian worlds come to life, with imagination acting as the driving force behind the creative process and allowing us to envision entirely different realities. | This is how alternative and dystopian worlds come to life: imagination drives the creative work and lets us picture a different reality. | Frase lunga e pomposa ("envision entirely") |

## https://workshop.naba.it/en/workshop/corsetry-history-and-techniques-2/

| Originale EN | Revisione | Motivo |
|---|---|---|
| From Lady Gaga to Miranda Priestly: from those who have made music history to those who have shaped the world of cinema. | From Lady Gaga to Miranda Priestly: from music history to film history. | Più asciutto. Nota: nell'IT "Prisley" è un refuso, va corretto in "Priestly" |
| How many of you will ever get the chance to create a corset, guided step by step by Professor Lorenzo Seghezzi, who has worked directly on the set of The Devil Wears Prada 2? | How often do you get to make a corset step by step with Lorenzo Seghezzi, who worked on the set of *The Devil Wears Prada 2*? | "Professor" + nome è formula poco naturale nel Regno Unito; più diretto |
| Corsetry is an art that requires hand stitching, precision and meticulous measurements. In fact, corset-making is not always part of the curriculum in Fashion Design courses. | Corsetry means hand stitching and meticulous measuring. And corset-making isn't always taught on Fashion Design courses. | "In fact" usato come calco di "infatti" |
| So, how do you create your own corset from scratch? | Here's how to make your own corset from scratch. | L'IT è un'affermazione, non una domanda |
| The workshop begins with an exploration of the corset's socio-historical significance, the materials used and the elements that define it. The professor also gives students the opportunity to explore his personal corsetry archive, allowing them to gain a deeper understanding of traditional construction techniques. | You start by looking at the social and historical importance of the corset, its materials and what defines it. Seghezzi also lets you go through his own archive of corsets, so you can really understand how they are made. | Seconda persona come l'IT; meno nominale |
| From creating the mock-up to developing technical samples in canvas: layout, cutting, busks and lacing systems. Starting from a pre-existing pattern, students work in groups to craft their own unforgettable corset. | From the mock-up to technical samples in canvas: layout, cutting, busks and lacing. Starting from a pattern provided, you work in groups to make your own unforgettable corset. | Seconda persona; "pre-existing" è calco di "già fornito" |

## https://workshop.naba.it/en/workshop/hacker-pedagogies/

| Originale EN | Revisione | Motivo |
|---|---|---|
| Every day, we use social networks, applications and artificial intelligence tools, often without really understanding the mechanisms behind how they work. Hacker Pedagogies, led by Maresa Lippolis and Agnese Trochi, encourages participants to pause and reflect on this very aspect through a programme focused on digital awareness and self-defence. The aim of the workshop is to develop a more conscious approach to technology. | Every day we use social media, apps and AI tools, often without really knowing how they work. Hacker Pedagogies, led by Maresa Lippolis and Agnese Trochi, stops to look at exactly this, through a programme on digital awareness and self-defence. The aim is to look at technology more consciously. | Più breve e diretto; "this very aspect" pesante |
| We often use applications and platforms without considering the mechanisms that govern how they work or the effects they may have on our habits. During the workshop, participants are invited to analyse social networks, artificial intelligence tools and their interfaces, going beyond simply using them on a regular basis. Attention then shifts towards the material systems that allow these technologies to exist and function. The programme unfolds through lectures, discussions in small groups and collective writing activities. The analysis is guided by an ecological perspective that questions the way digital tools are designed and used. The goal is not to give up technology, but to understand it better, recognise its limitations and develop a genuine new form of awareness. A true form of digital self-defence education, which begins with a simple gesture: asking questions about the tools we use every day. | We often use apps and platforms without thinking about the rules behind them or how they shape our habits. In the workshop you analyse social media, AI tools and their interfaces, going beyond everyday use. Then the focus moves to the physical systems that let these technologies exist and run. There are lectures, small-group discussions and collective writing. The analysis takes an ecological view that questions how digital tools are designed and used. The goal isn't to give up technology but to know it better, see its limits and build a new, genuine kind of awareness. It's a real education in digital self-defence, and it starts with a simple gesture: asking questions about the tools we use every day. | Ripete l'inizio del primo paragrafo, "unfolds" e "genuine new form" enfatici; ultima frase senza verbo |

## https://workshop.naba.it/en/workshop/jewellery-between-sign-and-meaning-a-phenomenological-approach-to-design/

| Originale EN | Revisione | Motivo |
|---|---|---|
| Testo di Greta Carrera | Written by Greta Carrera | Testo rimasto in italiano |
| Jewellery Between Sign and Meaning: A Phenomenological Approach to Design | Jewellery between sign and meaning: a phenomenological approach to design | Facoltativo: sentence case; titolo del docente |
| "You can only see one side of an object, yet you perceive it as a whole…" | "You only ever see one side of a volume, yet you perceive it whole…" | Più vicino all'IT ("volume") e più naturale |
| Jewellery is a field of design that opens up new perspectives on contemporary culture and personal interests, giving students the opportunity to explore this type of design for the very first time. | Jewellery is a branch of design that opens new views on the contemporary world and on students' own passions; here they get to try this kind of design for the first time. | "personal interests" generico; "very first time" enfatico |
| During the first step, paper is used with folds and cut-out lines, allowing students to create a prototype directly from a 2D paper template provided by the professor. By folding and cutting the paper, they experiment with a technique similar to origami. | In the first stage students work with paper, folds and cut lines, making a prototype straight from a 2D template provided by the teacher, with a technique close to origami. | "step" è calco; passivo pesante |
| At the beginning of the second step, each student is given three pieces of paper featuring geometric shapes, which will serve as inspiration for their jewellery design. The final prototype is created using the same method introduced by the professor on the first day: first, a 2D digital drawing; then, the design is printed onto cardboard with cutting and folding guidelines; finally, the 3D construction takes shape. | At the start of the second stage, each student gets three cards with a geometric shape on each: these are the starting point for their piece. The final prototype follows the method shown on day one: first a 2D digital drawing, then a print on card with cut and fold lines, and finally the 3D construction. | Più scorrevole; "cardboard" sbagliato per "cartoncino" (card) |
| What is still cardboard, and what is already becoming an object? How does my body change when I wear it? | What is still card, and what is almost an object? How does my body change when I wear it? | "cartoncino" = card; "quasi-oggetto" |
| On one hand, the prototype is refined through careful decisions about paper weight, colour, finishing, scale and the relationship with the body. On the other, the finished jewellery pieces are photographed in still-life compositions and brought together in a catalogue, highlighting how jewellery can enhance the body and give it character, transforming its appearance and the way it is perceived. | On one side, the prototype is refined, with careful choices about paper weight, colour, finish, scale and body. On the other, the finished pieces are shot as still lifes and collected in a catalogue that shows how jewellery enhances the body and gives it character, changing how it looks and how it is seen. | Più asciutto, "On one hand" senza "the" contrapposto corretto |

## https://workshop.naba.it/en/workshop/overwhelming-nature-imagining-the-anthropocene-in-comics/

| Originale EN | Revisione | Motivo |
|---|---|---|
| (riga autore sotto Area) | Asia Scalone | Manca il nome dell'autrice in testata, presente nell'IT |
| Edited by Asia Scalone | Written by Asia Scalone | Coerenza con le altre pagine ("Testo di") |
| The workshop consists of precisely this: creating a short comic that tells an aspect of the Anthropocene through the eyes of those participating. | That's exactly what this workshop is about: making a short comic that shows one aspect of the Anthropocene through the participants' eyes. | "consists of precisely this" pesante |
| The journey is divided into two phases: the first theoretical part introduces the foundations of contemporary ecological philosophy, with particular attention to the Anthropocene, understood as the expression of a profoundly changed relationship between humans and nature, between nature and culture. | The workshop has two parts. The first, theoretical part introduces the basics of contemporary ecological philosophy, focusing on the Anthropocene as the sign of a deeply changed relationship between humans and nature, and between nature and culture. | "journey" da evitare; frase troppo lunga |
| The second, practical part is dedicated to creating a short comic book, where students will be guided through a double exercise in imagination: intuiting and interpreting the state of affairs, identifying an aspect of the Anthropocene that strikes them, and translating this intuition into a sign, building a visual narrative capable of expressing one's point of view. (I'll give you an example.) | The second, practical part is about making a short comic. Students are guided through a double exercise in imagination: sensing and reading how things stand, picking an aspect of the Anthropocene that strikes them, and turning that intuition into drawing, with a visual story that expresses their own point of view. | Rimuovere "(I'll give you an example.)": nota redazionale rimasta (anche nell'IT "( faccio esempio)"); "one's" incoerente con "them" |
| Comics thus become a tool aimed at observing, understanding, and reinventing the present, transforming an ecological reflection into a personal and shared story. | Comics become a way to observe, understand and reinvent the present, turning an ecological reflection into a personal and shared story. | Meno nominale; niente virgola di Oxford |
| Overwhelming Nature: Imagining the Anthropocene in Comics | Overwhelming nature: imagining the Anthropocene in comics | Facoltativo: sentence case come nell'IT |

## https://workshop.naba.it/en/workshop/the-pataphysics-of-the-pixel/

| Originale EN | Revisione | Motivo |
|---|---|---|
| (riga autore sotto Area) | Greta Carrera | Manca il nome dell'autrice in testata |
| How does the pixel contribute to our perception of space? The workshop starts with this very question, exploring simple yet challenging concepts that Serravalle addresses through the analysis of numerous artworks and the research presented in her book The Pixel. | How does the pixel shape the way we perceive space? The workshop starts right there, with questions that are simple but tricky, which Seravalle answers by analysing many artworks and the research in her book *The Pixel*. | Refuso nel cognome "Serravalle" (anche nell'IT); titolo del libro in corsivo |
| Let's take a closer look: by directly manipulating pixels, students create narratives that offer different interpretations of the same subject. These range from the use of pixels in gaming and the transformation of sound into a technological game, to the challenges of finding a home in Milan, and much more.In a way, these are forms of "pataphysics": a science that explores imaginary solutions, allowing us to look at everyday life from entirely new perspectives. Through the pixel, what we know is broken down and reinterpreted, giving rise to new possibilities and meanings. | For example: working directly on the pixel, students build stories that read the same theme in different ways, from pixels in gaming to turning sound into a tech game to how hard it is to find a flat in Milan, and much more. In a way, these are forms of "pataphysics", the science of imaginary solutions, which lets us look at our lives from a brand-new angle. Through the pixel, what we know is broken down and reinterpreted, opening up new possibilities and meanings. | "Facciamo un esempio" = "For example"; manca lo spazio in "more.In" |
| It is precisely through this process that imagination becomes a tool for pushing beyond the boundaries of reality and discovering new ways of seeing the world. | It's in this process that imagination becomes a way to go beyond the limits of reality and find new ways of seeing the world. | Meno enfatico |

## https://workshop.naba.it/en/workshop/who-am-i-2/

| Originale EN | Revisione | Motivo |
|---|---|---|
| Even before crossing the threshold, an invisible energy fills the hallway. The music draws me in. Inside, the desks are pushed up against the walls, leaving only an empty space in the center, marked out by lines of masking tape on the floor. This is the stage for Who Am I?, Anna Serlenga's workshop dedicated to biofiction and autofiction as practices for rewriting oneself. | Before I even step through the door, an invisible energy fills the corridor. The music pulls me in. Inside, the desks are pushed against the walls and only an empty space is left in the centre, marked out with masking tape on the floor. This is the stage for *Who Am I?*, Anna Serlenga's workshop on biofiction and autofiction as ways of rewriting yourself. | Participio sospeso; spelling americano (center, hallway) |
| Doesn't creativity require absolute freedom? It may seem paradoxical, yet the truth is that it is born precisely out of limits and rules—just like that perimeter of tape. In a society that constantly demands we invent something new, the secret is to study the past in order to transform it, without being afraid to challenge ourselves. Some are here out of a love for dance or theater, while others have chosen to step outside their comfort zone. | But doesn't creativity need total freedom? It sounds like a paradox, but it actually comes from limits and rules, like that outline of tape. In a society that keeps asking us to invent something new, the secret is to study the past to transform it, without being afraid to test ourselves. Some are here because they love dance or theatre; others have chosen to step out of their comfort zone. | Spelling britannico (theatre); trattino lungo senza spazi incoerente; meno enfatico |
| Students who start out as strangers discover that their bodies can communicate everything, especially when they truly begin to listen. Through auditions, interviews, and self-tapes, each participant reinvents their own identity, ultimately composing a unique stage portrait. Moving close to one another, something profound happens—you feel the living presence of the other and the genuine joy of being together. | Students who start out as strangers find that their bodies can say everything, especially when they really start to listen. Through auditions, interviews and self-tapes, each of them reinvents their identity and builds a unique stage portrait. As they move close together, something deep happens: you feel the living presence of the other person and the real joy of being together. | Participio sospeso ("Moving close… something happens"); virgola di Oxford; trattino lungo |
| By Elena Modelli | Written by Elena Modelli | Coerenza con le altre pagine |

---

## Revisione EN · lotto 3

Ortografia di riferimento: britannica (il sito usa già "realising", "Jewellery").

Note trasversali (valgono per tutte le schede workshop):
- La firma è scritta in tre modi diversi: "Edited by", "Written by", "By". In italiano è sempre "Testo di", quindi in inglese va usato sempre **"Words by"** (oppure sempre "Text by").
- "Teachers:" compare anche quando c'è un solo docente. Se il campo è singolare, meglio "Teacher:"; se l'etichetta è fissa, si può lasciare.
- Le virgolette «» vanno rese in inglese con le virgolette curve “ ”.

## https://workshop.naba.it/en/about-us/

| Originale EN | Revisione | Motivo |
|---|---|---|
| Sample text. Here the editorial team introduces who worked on the Matter of Identity 2026 website. | Placeholder text. This is where the editorial team introduces the people who worked on the Matter of Identity 2026 website: editors, photographers, videographers, designers and developers. | Manca l'elenco dei ruoli presente in IT; "Sample text" suona meno naturale di "Placeholder text" |
| (assente) | This text can be edited in the dashboard, on the “About us” page. | Manca la seconda frase dell'IT (nota per la redazione: valutare se toglierla in entrambe le lingue) |

## https://workshop.naba.it/en/does-not-exist-xyz/

| Originale EN | Revisione | Motivo |
|---|---|---|
| Oops! That page can’t be found. | Sorry, we can’t find that page. | Testo di default di Understrap, va adattato al tono del sito (diretto, poco enfatico) |
| It looks like nothing was found at this location. Maybe try a search? | There’s nothing at this address. Try a search instead. | Più breve e diretto |
| Try looking in the monthly archives. 🙂 | (togliere) | Widget "Archivi" e emoji non hanno senso su questo sito (archivio mensile inesistente) |
| Archives / Select Month | (togliere) | Come sopra; inoltre "Month" in maiuscolo non è sentence case |

Nota: il campo IT della pagina 404 è vuoto, quindi non è stato possibile confrontarlo. Verificare che anche la 404 italiana esista e sia tradotta.

## https://workshop.naba.it/en/themes/artificial-futures/

| Originale EN | Revisione | Motivo |
|---|---|---|
| Dreaming machines, hacker pedagogies and earth data: technology, when imagination leads it. | Dreaming machines, hacker pedagogies and earth data: technology, with imagination in charge. | "when imagination leads it" è un calco con un pronome finale goffo |
| The 2 workshops of this theme | The 2 workshops in this theme | Preposizione più naturale |
| Every workshop has its own story. | Each workshop has its own story. | "Each" è più naturale per elementi presi uno a uno (vale per tutte le pagine tema) |
| Dream Machines: Human Imagination Guiding the Machine | Dream machines: human imagination guiding the machine | Title case all'americana; l'IT usa il sentence case (titolo del docente, cambia solo le maiuscole) |

## https://workshop.naba.it/en/themes/designing-the-impossible/

| Originale EN | Revisione | Motivo |
|---|---|---|
| Theme 09 · 1 workshop | Theme 09 · 3 workshops | In IT i workshop sono 3: mancano due schede EN (Souvenir de Milan, The chain reaction project) o non sono collegate al tema |
| Imaginary stores, chain reactions and souvenirs: design tries to make the “as if” real. | Imaginary shops, chain reactions and souvenirs: design tries to make the “as if” real. | "shops" è la forma britannica |
| The workshop of this theme | The 3 workshops in this theme | Va allineato al numero dell'IT |
| (assente) | Choose a language to see only those. / Workshop language / All · 3 / In Italian · 1 / In English · 2 | Manca il filtro per lingua presente in IT |
| Make It Real | Make it real — branding as performance | Titolo incompleto e in title case rispetto all'IT |

## https://workshop.naba.it/en/themes/possible-worlds/

| Originale EN | Revisione | Motivo |
|---|---|---|
| Theme 01 · 3 workshops | Theme 01 · 5 workshops | In IT sono 5: manca la scheda EN di "Post nubila Phoebus. Fantasy as hope" e di uno dei due "Come se" |
| Fantasies, shape-shifting creatures and “as if” worlds: building what does not exist yet, to see better what already does. | Fantasies, shape-shifting creatures and “as if” worlds: we build what doesn’t exist yet, to see more clearly what does. | "to see better" è ambiguo e la frase senza soggetto è un calco |
| The 3 workshops of this theme | The 5 workshops in this theme | Numero e preposizione |
| (assente) | Choose a language to see only those. / Workshop language / All · 5 / In Italian · 3 / In English · 2 | Manca il filtro per lingua |
| As If: figurative patterns between fantasy and abstraction | “Come-se”: figurative patterns between fantasy and abstraction | Il titolo del docente è già in inglese con "Come-se": non va tradotto (verificare con la redazione) |

## https://workshop.naba.it/en/workshop/arcane-work/

| Originale EN | Revisione | Motivo |
|---|---|---|
| (assente nella testata) | Aurora Soragna | In IT il nome dell'autrice compare sotto le date, in EN manca |
| Standing in a circle without dividing benches, without giving one’s back, without barriers, just words. Words that you only welcome with active listening to the other. | Sitting in a circle, with no desks in between, no one turning their back, no barriers: just words. Words you can only take in by really listening to each other. | "giving one’s back" è un calco; "banchi" sono desks, non benches |
| Silence, words and waiting.  The silence of deep reasoning. The words expressed on a theme that is caught by the tarot: Death, Justice and Temperance. And the anticipation that exists as we reflect, together, compare and clash, focusing on the emotions that pulsate within us triggered by a word, a theme, a trauma. All of this emerges through personal stories that actors and actresses take turns exchanging, talking about themselves and their feelings. Feelings that come out thanks to the place that makes all this possible, a place made up of people, near, next to, in front of. | Silence, words and waiting. The silence of thinking things through. The words spoken about a theme drawn from the tarot: Death, Justice and Temperance. And the waiting, while we think together, compare views and clash, focusing on the emotions a word, a theme or a trauma stirs up inside us. It all comes out through personal stories that the actors take turns sharing, talking about themselves and how they feel. Feelings that surface thanks to the place that makes this possible, a place made of people: close by, side by side, face to face. | Doppio spazio, "caught by the tarot" è errato (pescata = drawn), "pulsate", "near, next to, in front of" sono calchi |
| This way you are able to free yourself from blocks, unrolling piece by piece the ball that is inside us. Having the ability to reconnect people to their deep motivation, what drives them to do what they do. We often do things by inertia, but we have to find the inertia within ourselves to move forward. | This way you can break through your blocks, unwinding the tangle inside you bit by bit, and reconnect with your deeper motivation: what drives you to do what you do. We often do things out of inertia, but we need to find our own momentum to move forward. | Frase senza verbo principale ("Having the ability…"), cambio di persona you/us; "inertia" ripetuto non funziona in inglese |
| Edited by Aurora Soragna | Words by Aurora Soragna | Firma uniforme (vedi note trasversali) |
| As If: figurative patterns between fantasy and abstraction / Create a fantasy concept | “Come-se”: figurative patterns between fantasy and abstraction / Post nubila Phoebus. Fantasy as hope | I link precedente/successivo non coincidono con l'IT (verificare l'ordine) |

## https://workshop.naba.it/en/workshop/create-a-fantasy-concept-2/

| Originale EN | Revisione | Motivo |
|---|---|---|
| The workshop takes students on a journey to discover new ideas, stimulating creativity and encouraging freedom of expression. | The workshop takes students in search of new ideas, sparking creativity and encouraging freedom of expression. | Evitare "journey" |
| The journey comes to life through the comparison and sharing of themes, images, and suggestions, and then develops with brainstorming activities and primary and secondary research. A process of observation, experimentation, and unexpected associations, in which every insight can transform into a new design possibility. | It starts with discussing and sharing themes, images and ideas, then moves on to brainstorming and primary and secondary research. It’s a process of observation, experimentation and unexpected connections, where any idea can turn into a new design possibility. | Ancora "journey"; "suggestions" è un falso amico di "suggestioni"; virgola seriale non coerente col resto |
| This is where pattern meets fantasy: thoughts intertwine, insights take shape, and ideas begin to build a personal visual universe. Each student thus becomes the author and protagonist of his own imagination, free to explore, experiment and create without pre-established limits. Because designing is not just about shaping a product, but about transforming an idea into a vision, making visible what previously existed only in the imagination. | This is where structure meets fantasy: thoughts intertwine, insights take shape and ideas start to build a personal visual world. Each student becomes the author and main character of their own imagination, free to explore, experiment and create without set limits. Because design isn’t just about shaping a product: it’s about turning an idea into a vision, making visible what used to exist only in the imagination. | "schema" qui è la mappa mentale, non "pattern"; "his own" non inclusivo (IT: studenti e studentesse); "pre-established" pesante |
| Edited by Asia Scalone | Words by Asia Scalone | Firma uniforme |

## https://workshop.naba.it/en/workshop/haute-couture-embroidery-2/

| Originale EN | Revisione | Motivo |
|---|---|---|
| In the NABA campus comes the sophisticated charm of Parisian embroidery. | The sophisticated charm of Parisian embroidery arrives on the NABA campus. | Inversione calcata dall'italiano |
| Here, students have the opportunity to immerse themselves in the world of Haute Couture Lunéville, a refined embroidery technique born in the 18th century in the French town of Lunéville and which, over time, has become one of the most precious expressions of haute couture craftsmanship, and used by fashion houses such as Chanel and Dior to create the decorations in their dresses. | Here, students can dive into the world of Haute Couture Lunéville, a refined embroidery technique that began in the 18th century in the French town of Lunéville. Over time it has become one of the finest expressions of haute couture craftsmanship, used by fashion houses such as Chanel and Dior to decorate their garments. | Frase unica troppo lunga con errore grammaticale ("and which… and used") |
| Crafted with a special hook, the Crochet de Lunéville, this technique allows for the creation of intricate and precious decorations, embellishing fabrics and clothing through the application of beads, sequins, and other ornamental elements. A savoir-faire that has conquered the great houses of Haute Couture, helping to define the aesthetics and elegance of iconic creations. | Worked with a special hook, the Crochet de Lunéville, this technique creates intricate, precious decorations, embellishing fabrics and garments with beads, sequins and other ornaments. It’s a savoir-faire that won over the great haute couture houses and helped define the look and elegance of iconic pieces. | Nominalizzazioni pesanti ("allows for the creation", "through the application"); frase senza verbo; "Haute Couture" maiuscolo incoerente |
| Through practical exercises and moments of creative experimentation, students approach the gestures and secrets of this ancient art, rediscovering the value of manual labor and attention to detail. | Through hands-on exercises and creative experiments, students learn the gestures and secrets of this age-old craft, rediscovering the value of handwork and attention to detail. | "manual labor" (ortografia US e senso di lavoro fisico); "approach" è un calco |
| Edited by Asia Scalone | Words by Asia Scalone | Firma uniforme |
| (assente) | Asia Scalone in testata è presente; mancano però le date | Né IT né EN riportano le date del workshop: da verificare |
| Corsetry: History and Techniques | Hybrids: object-based mediation lab | Link al workshop precedente diverso dall'IT; se resta Corsetry, usare sentence case "Corsetry: history and techniques" |

## https://workshop.naba.it/en/workshop/lets-give-new-life-to-old-clothes-freehand-screen-printing-and-painting-on-textiles-3/

| Originale EN | Revisione | Motivo |
|---|---|---|
| …sets aside rigid design planning to return to «thinking with your hands». | …sets rigid design planning aside to get back to “thinking with your hands”. | Virgolette inglesi; "get back to" più naturale |
| Amid utility knives, acetate sheets, and paints, freehand screen printing becomes pure action: no exams, just the freedom to dive right in, layering marks and textures. The idea was born from the instructor’s very first job, when she began her career printing on old military garments. | Among craft knives, acetate sheets and paints, freehand screen printing becomes pure action: no exams, just the freedom to jump straight in, layering marks and textures. The idea comes from the teacher’s very first job: she started her career printing on old military clothing. | "craft knives" (UK); "instructor" incoerente con "Teachers"; virgola seriale |
| «A small mistake is part of the game—you can cover it up or turn it into your starting point,» Maria Walter Nielsen confides. | “A small mistake is part of the game: you can cover it up or make it your starting point,” Maria Walter Nielsen tells us. | Virgolette inglesi; "confides" è un calco enfatico |
| Between one brushstroke and the next, and a quick «can you hold this steady for me?», everyone marvels at what their neighbor has made. Before the final photoshoot, the most precious detail remains: the joy of creating together, imperfect and fully present. | Between brushstrokes and the odd “can you hold this for me?”, everyone is amazed by what the person next to them has made. Before the final photo shoot, what’s left is the most precious detail: the joy of making things together, imperfect and fully present. | Virgolette, "neighbor" (US), "marvels" troppo letterario |
| By Elena Modelli | Words by Elena Modelli | Firma uniforme |
| Haute couture embroidery | Corsetry: history and techniques | Link precedente diverso dall'IT (verificare) |

## https://workshop.naba.it/en/workshop/riot-sites-of-critical-engagement-images-of-disobedience-acts-of-reappropriations/

| Originale EN | Revisione | Motivo |
|---|---|---|
| Riot. Sites of critical engagement, images of disobedience, acts of reappropriations | Riot. Sites of critical engagement, images of disobedience, acts of re-appropriations | Titolo del docente: in IT è "re-appropriations", allineare la grafia (lasciare il plurale scelto dal docente) |
| The workshop, Pesaro explains to me, explores the concept of Riot not simply as an idea of a protest that leads to violence, but as a moment when in urban space we can read about events that make violence visible in the systems we inhabit. | The workshop, Pasero tells me, looks at the idea of *riot* not simply as a protest that turns violent, but as a moment when, in urban space, we can read events that make visible the violence in the systems we live in. | Refuso nel cognome (Pesaro → Pasero, anche in IT); "read about" cambia il senso |
| During the two-day workshop, each student is invited to identify an event –personal or historical, but always perceived as a form of revolt– and analyze it through their discipline: visual arts, graphics, sculpture, or cinema… | Over the two days, each student picks an event – personal or historical, but always felt as a form of revolt – and analyses it through their own discipline: visual arts, graphic design, sculpture or film. | Spazi attorno ai trattini, "analyze" (US), "graphics" impreciso, puntini superflui |
| Starting from the theoretical insights provided by the professor and individual research, each participant develops a personal project on the topic, building a visual storytelling capable of telling a story of revolt through images. | Starting from the teacher’s theoretical input and their own research, each participant develops a personal project, building a visual narrative that tells a story of revolt through images. | "a visual storytelling" è sgrammaticato; "storytelling… telling a story" ripetitivo |
| Each project therefore takes shape through a subjective interpretation, in which each individual’s sensitivity and imagination become tools for developing a unique visual narrative and giving voice to a personal point of view. | Each project takes shape through a personal reading, where everyone’s sensibility and imagination become tools for building a unique visual story and giving voice to their own point of view. | "sensitivity" è falso amico di "sensibilità"; "therefore" superfluo |
| The result is a collection of different visions that investigate the meaning of the revolt, transforming it into a gesture of expression, taking a stand and awareness. | The result is a collection of different visions that explore what revolt means, turning it into an act of expression, a stand and a form of awareness. | Elenco finale non parallelo ("taking a stand and awareness") |
| Edited by Asia Scalone | Words by Asia Scalone | Firma uniforme; in IT la firma finale manca, aggiungerla |
| Spin the critic circle. La critica giocando tra opere e realtà | Spin the critic circle. La critica, giocando tra opere e realtà | Titolo con parte in italiano: è del docente, ma manca la virgola presente in IT |
| Let’s give new life to old clothes – freehand screen printing and painting on textiles | Dirt, decay & the resistance of the fantastical body | Link successivo diverso dall'IT (verificare) |

## https://workshop.naba.it/en/workshop/the-trap-and-the-as-if-exhibition-design-expanded-cinema-and-the-performative-nature-of-the-spectator/

| Originale EN | Revisione | Motivo |
|---|---|---|
| The Trap and the As-If: Exhibition Design, Expanded Cinema and the Performative Nature of the Spectator | The trap and the as-if: exhibition design, expanded cinema and the performative nature of the spectator | Title case all'americana; l'IT è in sentence case (solo maiuscole) |
| (assente nella testata) | Elide Alessia Panzeri | In IT il nome dell'autrice compare in testata |
| This is one of the central reflections behind The Trap and the As-If, the workshop led by Giulio Bursi, which explores the relationship between cinema, exhibition spaces and spectator behaviour. | This is one of the key ideas behind *The trap and the as-if*, the workshop led by Giulio Bursi, which links cinema, exhibition spaces and how audiences behave. | "central reflections" è un calco; titolo in corsivo e sentence case |
| During the activities, students are exploring different cinematic strategies, focusing in particular on the working and documentation methods used by various filmmakers. | Students are looking at different cinematic strategies, focusing mainly on how various filmmakers work and document their work. | "During the activities" superfluo, nominalizzazioni |
| …The final outcome will be a multimedia performance, in which students\nwill be able to give shape to their reflections through images, devices and structures. A way of transforming the exhibition space from a place to simply observe into an experience to be lived. | …The final outcome will be a multimedia performance in which students give shape to their ideas through images, devices and structures: a way of turning the exhibition space from a place you simply look at into an experience you live. | A capo spurio a metà frase; frase finale senza verbo |
| Written by Elide Alessia Panzeri | Words by Elide Alessia Panzeri | Firma uniforme |
| Towards a Constellation of Fog: Between the Visible and the Invisible / Jewellery Between Sign and Meaning: A Phenomenological Approach to Design | Towards a constellation of fog: between the visible and the invisible / Moving sound mapping lab (verificare titolo EN) | Sentence case; il link successivo in IT è "Laboratorio di cartografia sonora in movimento", non Jewellery |

---

## Revisione EN · lotto 4

Nota generale: in tutte le schede workshop resta "Aula" (es. "Aula L0.4"): in EN usare "Room L0.4". Firma del testo da uniformare ovunque in "Written by …" (ora convivono "Edited by", "By", "Testo di").

## https://workshop.naba.it/en/accessibility-statement/

Nessuna modifica

## https://workshop.naba.it/en/editorial-team/

| Originale EN | Revisione | Motivo |
|---|---|---|
| Around the workshop tables there are ideas, gestures and voices to collect. The MOI 2026 editorial team tells them through texts, photographs, videos and animations. Here you meet the teams who give these stories their shape. | While eighty workshops take shape, someone is listening, taking photos and writing. We are the MOI 2026 editorial team: NABA students and teachers telling the week from inside the classrooms. | L'EN non corrisponde al testo IT attuale |
| Six teams, different ways of telling the same week. Explore their work and meet the people behind MOI. | Six teams, six ways of looking at the same week. Open a team to meet the people working in it. | Allineato all'IT |
| Copy team / Interviews and stories | Copy team / The words of the workshops | Sottotitolo diverso dall'IT (vale in card e pannello) |
| Social team / Stories and social content | Social team / The week, day by day | Sottotitolo diverso dall'IT |
| Media team / Filming and editing | Media team / Gestures and voices on video | Sottotitolo diverso dall'IT |
| Motion team / Animation and identity in motion | Motion team / Identity that moves | Sottotitolo diverso dall'IT |
| Web team / Website design and development | Web team / The site that brings it all together | Sottotitolo diverso dall'IT |
| Supervisors / Coordination and review | Supervisors / The eye that holds it together | Sottotitolo diverso dall'IT |
| 8 persone (e 6, 7 persone) | 8 people (6 people, 7 people) | Testo rimasto in italiano |
| (Instagram di Alessia Pilo, si apre in una nuova scheda) | (Alessia Pilo on Instagram, opens in a new tab) | Testo rimasto in italiano, vale per tutti i link Instagram |
| A story starts in the classroom, between a question and a gesture. Then it goes through writing, choosing the images and review. | Every story starts in the classroom, from a question or a gesture. Then it becomes writing, images and review, in three steps. | Allineato all'IT |
| We watch what happens: a test, a discussion, a detail. We gather notes, images and questions. | We go into the classrooms while the work is happening: a test, a mistake, a detail. We take notes, photos and questions. | Allineato all'IT ("errore", non "discussione") |
| Interviews and filming / Interviews give room to the voices of the workshops. Photos and footage follow their gestures, steps and people. | Interviews and filming / We ask participants what they are looking for. Photos and footage follow the hands, the materials, the ideas as they change. | Allineato all'IT |
| Texts and images are brought together. Review makes the story clear and takes care of attributions and credits. | We put words and images in order and check names and credits. That way the story also reaches people who weren't in the room. | Allineato all'IT |
| Hai visto un errore in un racconto o vuoi chiedere una correzione? Parla con la redazione durante la settimana dei workshop, dal 30 novembre al 4 dicembre 2026 a NABA Milano, oppure scrivici sui canali social di MOI 2026. | Spotted a mistake in a story or want to ask for a correction? Talk to the editorial team during workshop week, 30 November – 4 December 2026 at NABA Milan, or message us on the MOI 2026 social channels. | Testo rimasto in italiano |
| Per informazioni su NABA e sui suoi corsi: | For information about NABA and its courses: | Testo rimasto in italiano |

## https://workshop.naba.it/en/themes/beyond-the-image/

| Originale EN | Revisione | Motivo |
|---|---|---|
| Theme 04 · 4 workshops / The 4 workshops of this theme | Theme 04 · 7 workshops / The 7 workshops of this theme | In EN mancano 3 workshop rispetto all'IT (colour intelligence, regia degli attori, lettering anamorfico): mancano le traduzioni o non sono collegate |
| (filtro lingua assente) | Pick a language to see only those. / All · In Italian · In English | In IT c'è il filtro lingua, in EN no (verificare dopo aver collegato i workshop) |
| An Intergalactic Guide for Illustrators | An intergalactic guide for illustrators | Sentence case (titolo IT in sentence case) |
| Mikrokosmos – Experimental Animation Between Perception, Matter and Synthetic Worlds | Mikrokosmos – experimental animation between perception, matter and synthetic worlds | Sentence case, come l'IT |
| The Pataphysics of the Pixel | The pataphysics of the pixel | Sentence case |
| What Is a Cinema? | What is a cinema? | Sentence case |

## https://workshop.naba.it/en/themes/identity-in-motion/

| Originale EN | Revisione | Motivo |
|---|---|---|
| Becoming Sounds – Sonic Alter Egos and Imaginary Identities | Becoming sound – sonic alter egos and imaginary identities | Il titolo del docente (pagina IT) è "Becoming sound" al singolare, sentence case |
| Who Am I? | Who am I? | Sentence case, come l'IT |

## https://workshop.naba.it/en/themes/stories-to-invent/

| Originale EN | Revisione | Motivo |
|---|---|---|
| Theme 05 · 1 workshop / The workshop of this theme | Theme 05 · 2 workshops / The 2 workshops of this theme | Manca "Fiction as a brand" in EN (non collegato o non tradotto) |
| (filtro lingua assente) | Pick a language to see only those. / All · 2 / In Italian · 1 / In English · 1 | Presente in IT, assente in EN |
| Independent publishing: genesis, history, analysis, and creative culture of editorial products outside major publishing groups | Nessun cambio al testo | Titolo corretto; solo nota: virgola seriale va bene |

## https://workshop.naba.it/en/workshop/as-if-figurative-patterns-between-fantasy-and-abstraction/

Problema grave: la pagina EN non è la traduzione della pagina IT collegata. L'IT è "“Come se”" (ceramica, vasi con i piedi, testo di Greta Carrera, 8 foto); l'EN parla di pattern in bianco e nero, Paul Klee e colori, con firma Aurora Soragna e 10 foto. Va verificato in Polylang quale è la coppia giusta: o l'EN è collegato al workshop sbagliato, o il testo EN va sostituito con la traduzione dell'IT. Correzioni al testo EN attuale, se resta:

| Originale EN | Revisione | Motivo |
|---|---|---|
| (Dates: 30 November – 4 December presente) manca la firma in testa | Greta Carrera / 1738 characters (se si traduce l'IT) | Autore e battute diversi dall'IT |
| There are places where perfection, rationality, and morality are at the center, but that is not the case with As if. In fact, as Corva argues: “It is not a laboratory that teaches a technique, on the contrary everyone has the opportunity to manifest what he or she feels with complete freedom.” | Some places are all about perfection, rationality and rules. As If isn't one of them. As Corva puts it: “It's not a workshop that teaches a technique. Here everyone is free to express what they feel.” | Calchi dall'italiano, "laboratory" sbagliato, frase pesante |
| Here, people are encouraged to let their hand navigate the paper with a few small rules: draw in black and white, start with simple shapes like lines, dots, and curves, and, above all, don't think. These are the concepts of the Bauhaus conveyed by the painter Paul Klee, taken up and reinterpreted in a contemporary key, giving free rein to his imagination. | Here you let your hand move across the paper, following a few simple rules: draw in black and white, start from basic shapes like lines, dots and curves, and above all, don't think. These are Bauhaus ideas passed on by the painter Paul Klee, picked up and reworked in a contemporary way, leaving imagination free. | "his imagination" errato, "in a contemporary key" calco |
| The fantasy that becomes in color only on the second and last day of the laboratory. Everyone concludes the course by combining what they created in the initial phase, coloring with their favorite techniques: watercolors, china, crayons, colored pencils, and markers. The result is a universe of patterns that arise from free personal interpretations, indeed from sensations that come to life and become art. | Colour only arrives on the second and final day. Everyone finishes by combining what they made at the start and colouring it with their favourite technique: watercolours, Indian ink, crayons, coloured pencils and markers. The result is a world of patterns born from free, personal interpretations, from feelings that come to life and become art. | Prima frase sgrammaticata, "china" = Indian ink, spelling britannico come nel resto del sito |
| Edited by Aurora Soragna | Written by Aurora Soragna | Uniformare la firma |
| Arcane work (link successivo) | Post nubila Phoebus. Fantasy as hope | Link di navigazione diverso dall'IT (coerente col problema di collegamento) |

## https://workshop.naba.it/en/workshop/dream-machines-human-imagination-guiding-the-machine/

| Originale EN | Revisione | Motivo |
|---|---|---|
| Dream Machines: Human Imagination Guiding the Machine | Dream machines: human imagination guiding the machine | Sentence case come il titolo IT del docente |
| The work begins with three different briefs, each focusing on a specific theme. Among them, one group is developing a project centred on a Hermès fragrance, creating a visual concept designed for an event. | The work starts from three different briefs, each with its own theme. One group is developing a project around a Hermès fragrance, building a visual world for an event. | Più asciutto (nota: in IT "Hermés" è un refuso, corretto "Hermès") |
| The first phase focused on image research and brainstorming to establish a shared creative direction. Artificial intelligence then becomes part of the process through the generation of images and sounds, which will be used to create the final video. As the students explain, at least initially, technology mainly served to give shape to something they had already imagined, translating their ideas into images. This is precisely the focus of the workshop: not allowing the machine to make the decisions, but learning how to guide it through a personal vision. Because even when the tools change, the idea behind a project must remain human. | The first phase was about image research and brainstorming, to find a shared creative direction. AI then comes into the process by generating images and sounds that will be used for the final video. As the students explain, at least at first, the technology mainly helped give shape to something they already had in mind, turning their ideas into images. That's exactly the point of the workshop: not letting the machine decide, but learning to guide it with a personal vision. Because even when the tools change, the idea behind a project has to stay human. | Tempi verbali coerenti, meno formale |
| Aula T3.1 | Room T3.1 | Italiano |

## https://workshop.naba.it/en/workshop/independent-publishing-genesis-history-analysis-and-creative-culture-of-editorial-products-outside-major-publishing-groups/

| Originale EN | Revisione | Motivo |
|---|---|---|
| (manca la firma in testa) | Elena Modelli and Aurora Soragna | In IT gli autori compaiono sotto l'area |
| While kiosks are disappearing from cities and print seems like a relic of the past, the world of independent magazines remains surprisingly alive. This is the heart of Letizia Schatzinger's workshop: a journey that begins with partisan gazettes and punk fanzines, stops along the way at fashion magazines, and arrives at Italian publishing today—told through the voices of those working at Cabana, The Greatest, and Outpump. | Newsstands are disappearing from our cities and print feels like a memory, yet independent magazines are surprisingly alive. That's the heart of Letizia Schatzinger's workshop: a route that starts with partisan newsletters and punk fanzines, stops off at fashion magazines and ends with Italian publishing today, told through the voices of people working at Cabana, The Greatest and Outpump. | "journey" da evitare, "relic" enfatico, trattino lungo |
| «Newspapers have become brands!» | “Newspapers have become brands!” | Virgolette inglesi |
| The final challenge is to team up and bring a new independent magazine to life—because traditional newsstands may be changing their face, but the desire to capture ideas on paper, in an era of fleeting screens, remains deeply human. | The final challenge is to team up and launch a new independent magazine. Newsstands may be changing, but the wish to pin ideas down on paper, in an age of fleeting screens, is still deeply human. | Frase più breve, "changing their face" calco |
| By Elena Modelli and Aurora Soragna | Written by Elena Modelli and Aurora Soragna | Uniformare la firma |
| Make It Real (link precedente) | Fiction as a brand | Link di navigazione diverso dall'IT |
| Aula D2.1 | Room D2.1 | Italiano |

## https://workshop.naba.it/en/workshop/make-it-real/

| Originale EN | Revisione | Motivo |
|---|---|---|
| Make It Real | Make it real — branding as performance | Titolo del docente troncato e in title case (vale per title, h1) |
| Ti sei mai reso conto di quanto un film famoso come Avatar, Dune, Monsters & Co… crei un brand che non esiste realmente, ma che nel contesto funziona così bene? | Have you ever noticed how a famous film like Avatar, Dune or Monsters, Inc. creates a brand that doesn't really exist, yet works so well in context? | Testo rimasto in italiano |
| La cinematografia crea mondi paralleli, portando così l'immagine sullo schermo ad assomigliare alla realtà. Molte pellicole costruiscono brand immaginari, resi reali grazie alla loro credibilità. Il workshop lavora proprio su questo; si prende gioco del reale, inserendo nuovi scenari all'interno della nostra realtà. | Cinema builds parallel worlds, making what's on screen look like reality. Many films create imaginary brands that feel real because they're believable. This workshop works on exactly that: it plays with reality by dropping new scenarios into our world. | Testo rimasto in italiano |
| Non capita spesso che, chi lavora nel mondo della creatività e del design abbia la possibilità di "costruire" e di lavorare su scenari, sensazioni e mondi immaginari. | People working in creativity and design don't often get the chance to "build" and work on imaginary scenarios, feelings and worlds. | Testo rimasto in italiano |
| In questo laboratorio, la possibilità esiste. Studenti e studentesse lavorano su un "mondo" con la propria grafica e struttura che crea un'evidenza e, proprio come nei film, l'esistenza di un percorso. La creazione del logo è il primo passo per costruire il nostro mondo immaginario. Una volta definito questo, si trova concretezza in un elemento reale: tutto ciò che rappresenta è l'immaginario. Obbligatorio lasciare spazio alla fantasia! | In this workshop, they do. Students work on a "world" with its own graphics and structure, which makes it tangible and, just like in films, gives it a story. Designing the logo is the first step in building the imaginary world. Once that's set, it takes shape in a real object: everything it stands for is imaginary. Leaving room for fantasy is a must! | Testo rimasto in italiano (resa fedele ma semplificata di un IT poco chiaro) |
| Greta Carrera (firma in testa) / Written by Greta Carrera | da verificare | In IT non c'è autore: controllare chi ha scritto il testo |
| 1121 characters | 1090 characters | Diverso dall'IT, aggiornare dopo la traduzione |
| Hacker Pedagogies / Corsetry: History and Techniques | Souvenir de Milan / The chain reaction project | Link di navigazione diversi dall'IT |
| Aula A2.3 | Room A2.3 | Italiano |

## https://workshop.naba.it/en/workshop/spin-the-critic-circle-la-critica-giocando-tra-opere-e-realta-2/

| Originale EN | Revisione | Motivo |
|---|---|---|
| Spin the critic circle. La critica giocando tra opere e realtà | Spin the critic circle. La critica, giocando tra opere e realtà | Titolo del docente: manca la virgola presente in IT (lasciato in italiano perché scelto dal docente; segnalare se si vuole "Criticism as play, between works and reality"). Lo slug termina con "-2": duplicato da pulire |
| Books, films, works of art, cultural references and personal experiences – such as a favourite cocktail, the worst night of our lives and much more – become things to evaluate, but above all, starting points that allow us to understand a little more about ourselves. | Books, films, artworks, cultural references and personal experiences, like your favourite cocktail or the worst night of your life, become things to judge, but above all they help us understand ourselves a little better. | Più diretto, meno incisi |
| The activity offers a free approach to criticism, without following a single method or school of thought. Through moments of discussion, shared readings and writing exercises, students are encouraged to explore their own tastes and reflect on what influences their judgments. The topics can range from deeply poetic moments to rather embarrassing situations, showing how criticism can extend beyond art and become a way of giving meaning to everyday experiences and the things around us. | The approach to criticism is free, with no single method or school of thought. Through discussion, shared reading and writing, students explore their own taste and think about what shapes their judgements. Topics range from deeply poetic moments to downright embarrassing ones, showing how criticism can go beyond art and become a way to make sense of everyday experiences and the things around us. | Spelling britannico "judgements", più asciutto |
| Testo di Elide Alessia Panzeri | Written by Elide Alessia Panzeri | Testo rimasto in italiano |
| Riot. Sites of critical engagement, images of disobedience, acts of reappropriations | Riot. Sites of critical engagement, images of disobedience, acts of re-appropriation | Grafia del docente in IT "re-appropriations"; "acts of re-appropriation" è la forma corretta (segnalare al docente) |
| Becoming Sounds – Sonic Alter Egos and Imaginary Identities (link) | Dirt, decay & the resistance of the fantastical body | Link di navigazione diverso dall'IT |
| Aula A1.6 | Room A1.6 | Italiano |

## https://workshop.naba.it/en/workshop/towards-a-constellation-of-fog-between-the-visible-and-the-invisible/

| Originale EN | Revisione | Motivo |
|---|---|---|
| Towards a Constellation of Fog: Between the Visible and the Invisible | Towards a constellation of fog: between the visible and the invisible | Sentence case come l'IT |
| (manca la firma in testa) | Elide Alessia Panzeri | Presente in IT |
| The focus is not / [galleria] / only on what is visible, … | Spostare la galleria dopo il paragrafo, senza spezzare la frase "The focus is not only on what is visible…" | La galleria interrompe una frase a metà (in IT sta dopo tutto il testo) |
| During the discussion, Anastasia highlights an interesting aspect of the project: archives are never entirely neutral. | During the discussion, Anastasia points out something interesting: even archives are never completely neutral. | Più naturale, recupera "anche" |
| She gives the example of a historical Italian photograph in which a woman, standing in front of an audience with Togliatti in the background, was initially left unidentified. An important presence, yet one that remained without an identity. | She mentions a historical Italian photo in which a woman, standing before an audience with Togliatti behind her, couldn't at first be identified. An important presence, left without a name. | Più scorrevole |
| Students are therefore creating a narrative set in a parallel world, populated by these very figures. | So the students are building the story of a parallel world, peopled by these same figures. | "therefore" formale |
| Areas | Areas | ok (IT "Aree") |
| Aula D1.1 | Room D1.1 | Italiano |
| The Trap and the As-If… / An Intergalactic Guide for Illustrators (link) | Laboratorio di cartografia sonora in movimento / Scenari mnestici | Link di navigazione diversi dall'IT |
