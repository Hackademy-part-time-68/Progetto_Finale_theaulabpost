<h2>Il tuo articolo è stato pubblicato</h2>

<p>Ciao {{ $article->user->name ?? 'utente' }},</p>

<p>Il tuo articolo <strong>{{ $article->title }}</strong> è stato approvato e pubblicato.</p>

<p>Grazie per il tuo contributo!</p>