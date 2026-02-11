<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
 
</head>
<body>
   <div class="container mt-5">
       <a href="{{ route('articles') }}" class="btn btn-secondary mb-4">← Torna agli articoli</a>
       
       <div class="mt-4">
           <small class="text-info">{{ $category }}</small>
           <h1>{{ $title }}</h1>
       </div>

       <div class="mt-5">
           {!! $content !!}
       </div>
   </div>
    




















         <x-anonimo-navbar />  


</body>
</html>