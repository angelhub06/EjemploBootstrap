<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projecto laravel</title>
    @vite(['resources/css/app.css','resource/js/app.js'])
</head>
<body>
    
<div class="container-fluid p-5 bg-warning text-white text-center">
  <h1>My First Bootstrap Page</h1>
  <p>Resize this responsive page to see the effect!</p> 
</div>
  
<div class="container mt-5">
  <div class="row">
    @component('_components.card')
    @slot('im', asset('assets/img/evnd.avif'))
    @slot('titulo','EVND')
    @slot('contenido','Entornos virtuales')
    @endcomponent

    @component('_components.card')
    @slot('im', asset('assets/img/merca.webp'))
    @slot('titulo','Merca')
    @slot('contenido','Mercadotecnia')
    @endcomponent

    @component('_components.card')
    @slot('im', asset('assets/img/olce.jpg'))
    @slot('titulo','Olce')
    @slot('contenido','sillon')
    @endcomponent

    @component('_components.card')
    @slot('im', asset('assets/img/agro.webp'))
    @slot('titulo','ASP')
    @slot('contenido','arquitectura')
    @endcomponent

  </div>
</div>

</body>
</html>