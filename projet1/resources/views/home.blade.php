@extends('clients.layout')
@section('content')
<div class="row mt-5">
  <div class="col-md-6">
    <a href="{{ route('clients.index') }}" class="btn btn-primary btn-block p-5">
      <h3>Clients</h3>
      <p>Voir la liste des clients</p>
    </a>
  </div>
  <div class="col-md-6">
    <a href="{{ route('fournisseurs.index') }}" class="btn btn-success btn-block p-5">
      <h3>Fournisseurs</h3>
      <p>Voir la liste des fournisseurs</p>
    </a>
  </div>
</div>

@endsection
