@extends('layouts.app')

@section('content')
<h3>Configuración Webhook</h3>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<form method="POST">
@csrf

<input class="form-control mb-3"
       name="webhook_url"
       value="{{ $url }}">

<button class="btn btn-primary">Guardar</button>
</form>
@endsection
