@extends('clients.layout')

@section('content') 
<div class="container mt-5"> 
<h2>Connexion</h2> 
<form method="POST" action="{{ route('login') }}"> 
@csrf 
<div class="form-group"> 

      <label>Email :</label> 
            <input type="email" name="email" class="form-control" required> 
        </div> 
        <div class="form-group"> 
            <label>Mot de passe :</label> 
            <input type="password" name="password" class="form-control" 
required> 
        </div> 
        <button class="btn btn-primary">Se connecter</button> 
    </form> 
</div> 
@endsection
