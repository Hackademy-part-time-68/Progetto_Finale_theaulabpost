<h2>Nuova candidatura ricevuta</h2>

<p><strong>Nome:</strong> {{ $application->name }}</p>
<p><strong>Email:</strong> {{ $application->email }}</p>
<p><strong>Messaggio:</strong></p>
<p>{{ $application->message }}</p>

@if($application->cv_path)
    <p><strong>CV:</strong> Allegato alla mail.</p>
@endif