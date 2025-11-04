@extends('clients.layout')
<div class="container mt-5"> 
    <h2>Inscription</h2> 
    <form method="POST" action="{{ route('register') }}"> 
        @csrf 
        <div class="form-group"> 
            <label>Nom :</label> 
            <input type="text" name="name" class="form-control" required> 
        </div> 
        <div class="form-group"> 
            <label>Email :</label> 
            <input type="email" name="email" class="form-control" required> 
        </div> 
        <div class="form-group"> 
            <label>Mot de passe :</label> 
            <input type="password" name="password" class="form-control" 
required> 
        </div> 
        <div class="form-group"> 
            <label>Confirmer le mot de passe :</label> 
            <input type="password" name="password_confirmation" class="form
control" required> 
        </div> 
        <button class="btn btn-success">S’inscrire</button> 
    </form> 
</div> 
