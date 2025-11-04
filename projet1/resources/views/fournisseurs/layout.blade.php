<!-- layout.blade.php --> 
<!DOCTYPE html> 
<html lang="en"> 
<head> 
<meta charset="UTF-8"> 
<meta name="viewport" content="width=device-width, initial-scale=1.0"> 
<meta http-equiv="X-UA-Compatible" content="ie=edge"> 
<title>Projet1 Laravel 12 CRUD</title> 
<link href="{{ asset('css/app.css') }}" rel="stylesheet" type="text/css" /> 
<link rel="stylesheet" 
href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" 
integrity="sha384
Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" 
crossorigin="anonymous"> 
</head> 
<body> 
<li class="nav-item">
  <a class="nav-link" href="{{ url('/') }}">Accueil</a>
</li>

<nav class="navbar navbar-expand-sm bg-dark navbar-dark"> 
<div class="container-fluid"> 
<ul class="navbar-nav ml-auto"> 
@guest 
<li class="nav-item"> 
<a class="nav-link" href="{{ route('login') }}">Connexion</a> 
</li> 
<li class="nav-item"> 
<a class="nav-link" href="{{ route('register') }}">Inscription</a> 
</li> 
@else 
<li class="nav-item"> 
<span class="nav-link">Bonjour, {{ Auth::user()->name }}</span> 
</li> 
<li class="nav-item"> 
<form method="POST" action="{{ route('logout') }}"> 
@csrf 
<button type="submit" class="btn btn-link nav
link">Déconnexion</button> 
</form> 
</li> 
@endguest 
</ul> 
</div> 
</nav> 
<div class="container"> 
@yield('content') 
</div> 
<script src="{{ asset('js/app.js') }}" type="text/js"></script> 
</body>
</html> 