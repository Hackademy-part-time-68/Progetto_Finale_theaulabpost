<!DOCTYPE html>
<html>
<head>
    <title>Nuovo Contatto</title>
    <style>
        {!! file_get_contents(resource_path('css/email.css')) !!}
    </style>
</head>
<body>
    <div class="email-header">
        <div class="header-row">
            <span class="header-label">From:</span> {{ $name }} &lt;{{ $email }}&gt;
        </div>
        <div class="header-row">
            <span class="header-label">To:</span> admin@example.com
        </div>
        <div class="header-row">
            <span class="header-label">Subject:</span> Nuovo contatto ricevuto dal blog {{ config('app.name') }}
        </div>
        <div class="header-row">
            <span class="header-label">Date:</span> {{ now()->format('D, d M Y H:i:s') }}
        </div>
        <div class="header-row">
            <span class="header-label">Tags:</span> Contatto, Form, {{ $name }}
        </div>
    </div>

    <div class="email-body">
{{ $messageContent }}
    </div>
</body>
</html>
