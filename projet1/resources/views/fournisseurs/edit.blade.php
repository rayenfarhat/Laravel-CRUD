@extends('fournisseurs.layout')
<style> 
.uper { 
margin-top: 40px; 
} 
</style> 
<div class="card uper"> 
<div class="card-header"> 
Modifier le fournisseur 
</div> 
<div class="card-body"> 
@if ($errors->any()) 
<div class="alert alert-danger"> 
<ul> 
@foreach ($errors->all() as $error) 
<li>{{ $error }}</li> 
  @endforeach 
        </ul> 
      </div><br /> 
    @endif 
 
      <form method="post" action="{{ route('fournisseurs.update', $fournisseur->id ) 
}}"> 
          <div class="form-group"> 
              @csrf 
              @method('PATCH') 
              <label for="npr">Nom et prénom :</label> 
              <input type="text" class="form-control" name="npr" value="{{ 
$fournisseur->npr }}"/> 
          </div> 
 
          <div class="form-group"> 
              <label for="adresse">Adresse :</label> 
              <input type="text" class="form-control" name="adresse" value="{{ 
$fournisseur->adresse }}"/> 
          </div> 
 
          <div class="form-group"> 
              <label for="email">Email :</label> 
              <input type="text" class="form-control" name="email" value="{{ 
$fournisseur->email }}"/> 
          </div> 
          <button type="submit" class="btn btn-primary">Modifier</button> 
      </form> 
  </div> 
</div> 
