@extends('layouts.app')
@section('title',isset($category)?'Modifier le dossier':'Nouveau dossier')
@section('content')
<div class="narrow"><h1>@yield('title')</h1>
<section><form method="post" class="grid" action="{{ isset($category)?route('categories.update',$category):route('categories.store') }}">@csrf
@isset($category) @method('PUT') @endisset
<label>Nom<input required name="name" maxlength="255" value="{{ old('name',$category->name??'') }}"></label>
<button>Enregistrer</button></form></section>
@isset($category)
<form method="post" action="{{ route('categories.destroy',$category) }}" onsubmit="return confirm('Supprimer ce dossier vide ?')">@csrf @method('DELETE')<button class="plain">Supprimer le dossier</button></form>
@endisset</div>
@endsection
