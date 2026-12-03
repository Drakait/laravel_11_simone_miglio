ALL'ATTENZIONE DEL DOCENTE 

Ho corretto il salvataggio dell'immagine (`store('img', 'public')`) e rimosso l'autore dagli articoli, come indicato.

Nel controller ho lasciato commentato un blocco con `Storage::disk('public')->delete()`, che a lezione non abbiamo visto, lo avevo usato per cancellare dal disco l'immagine vecchia quando un articolo viene modificato o eliminato, per non lasciare file inutilizzati in `storage`.

Ho lavorato con Laravel 13, mentre a lezione si usa Laravel 11. Il file `.env` non è nel repository, e in `.env.example` ho impostato `FILESYSTEM_DISK=public`, perché con Laravel 13 il valore di base è `local` e le immagini non si vedevano con `Storage::url()`, per questo inizialmente avevo trovato una via alternativa utilizzando asset('storage/' . ...)

ps: ho sempre testato il progetto prima di inviarlo ed a me funzionava tutto , altrimenti non lo avrei proprio pushato e rinviato, avrei preferito rinviare per quando avrei avuto più tempo per verificare il tutto , mi scuso se sono sembrato "superficiale" ma vi assicuro non essere così... buon lavoro e grazie sempre per ciò che ci insegnate.