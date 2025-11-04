@extends('fournisseurs.layout')
<style> 
  .uper { 
    margin-top: 40px; 
  } 
</style> 
 
<div class="uper">
    @if(session()->get('success')) 
<div class="alert alert-success"> 
{{ session()->get('success') }}   
</div><br /> 
@endif 
<h1>Liste des fournisseurs <a href="{{ route('fournisseurs.create')}}" class="btn btn
success">Ajouter</a> </h1> 
<table class="table table-striped"> 
<thead> 
<tr> 
<td>ID</td> 
<td>Nom Prénom</td> 
<td>Adresse</td> 
<td>Email</td> 
<td>créé le</td> 
<td>Mis à jour le</td> 
<td colspan="3">Action</td> 
</tr> 
</thead> 
<tbody> 
@foreach($fournisseurs as $fournisseur) 
<tr> 
<td>{{$fournisseur->id}}</td> 
<td>{{$fournisseur->npr}}</td> 
<td>{{$fournisseur->adresse}}</td> 
<td>{{$fournisseur->email}}</td> 
<td>{{$fournisseur->created_at}}</td> 
<td>{{$fournisseur->updated_at}}</td> 
<td><a href="{{ route('fournisseurs.show', $fournisseur->id)}}" class="btn 
btn-success">Détails</a></td> 
<td><a href="{{ route('fournisseurs.edit', $fournisseur->id)}}" class="btn 
btn-primary">Modifier</a></td> 
<td> 
<form action="{{ route('fournisseurs.destroy', $fournisseur->id)}}" 
method="post"> 
@csrf 
@method('DELETE') 
<button class="btn btn-danger" 
type="submit">Supprimer</button> 
</form> 
</td> 
</tr> 
@endforeach 
</tbody> 
</table> 
<div> 
