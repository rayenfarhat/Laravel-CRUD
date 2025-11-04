@extends('fournisseurs.layout')
<div class="row"> 
<div class="col-lg-12 margin-tb"> 
<div class="float-start"> 
<h2> Détails fournisseur</h2> 
</div> 
<div class="float-end"> 
<a class="btn btn-outline-primary" href="{{ 
route('fournisseurs.index') }}"> Retour</a> 
</div> 
</div> 
</div> 
<div class="row"> 
<div class="col-xs-12 col-sm-12 col-md-12"> 
<div class="form-group"> 
<strong>ID</strong> 
{{ $fournisseur->id }} 
</div> 
</div> 
<div class="col-xs-12 col-sm-12 col-md-12"> 
<div class="form-group"> 
<strong>Nom et prénom</strong> 
{{ $fournisseur->npr }} 
</div> 
</div> 
<div class="col-xs-12 col-sm-12 col-md-12"> 
<div class="form-group"> 
<strong>Adresse</strong> 
{{ $fournisseur->adresse }} 
</div> 
</div> 
<div class="col-xs-12 col-sm-12 col-md-12"> 
    <div class="form-group"> 
<strong>Email</strong> 
{{ $fournisseur->email }} 
</div> 
</div> 
<div class="col-xs-12 col-sm-12 col-md-12"> 
<div class="form-group"> 
<strong>Créé le</strong> 
{{ $fournisseur->created_at }} 
</div> 
</div> 
<div class="col-xs-12 col-sm-12 col-md-12"> 
<div class="form-group"> 
<strong>Modifié le</strong> 
{{ $fournisseur->updated_at }} 
</div> 
</div> 
</div> 
