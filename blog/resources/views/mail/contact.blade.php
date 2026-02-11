<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    Hai ricevuto una nuova richesta dal sito {{ config('app.name') }}.<br>
    <br>
    <br>
    Nome: {{ $nome }} <br>
    Email: {{ $email }} <br>
    Messaggio: {{ $messaggio }} <br>
    
</body>
</html>