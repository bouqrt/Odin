@extends('layouts.app')
@section('title','Bibliothèque personnelle')
@section('content')
<div class="hero">
<small>Votre bibliothèque personnelle</small>
<h1>Gardez vos liens.<br><em>Retrouvez vos idées.</em></h1>
<p>Regroupez vos ressources par projet, ajoutez des étiquettes et retrouvez un article à partir de quelques mots.</p>
@auth
<a class="button" href="/dashboard">Ouvrir ma bibliothèque</a>
@else
@if(config('odin.demo'))
<form action="/demo" method="post">@csrf<button>Découvrir la démo</button></form>
@else
<a class="button" href="/register">Créer ma bibliothèque</a>
@endif
@endauth
</div>
@endsection
