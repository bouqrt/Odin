@extends('layouts.app')
@section('title',$link->exists?'Modifier un lien':'Ajouter un lien')
@section('content')
<div class="narrow"><h1>@yield('title')</h1>
@if($categories->isEmpty())
<p>Créez un dossier pour ranger vos liens.</p><a href="{{ route('categories.create') }}">Créer mon premier dossier</a>
@else
<section><form method="post" class="grid" action="{{ $link->exists?route('links.update',$link):route('links.store') }}">@csrf
@if($link->exists) @method('PUT') @endif
<label>Titre<input required name="title" maxlength="255" value="{{ old('title',$link->title) }}"></label>
<label>Adresse web<input type="url" required name="url" maxlength="255" value="{{ old('url',$link->url) }}"></label>
<label>Note<textarea name="description" maxlength="1500">{{ old('description',$link->description) }}</textarea></label>
<label>Dossier<select name="category_id">@foreach($categories as $item)<option value="{{ $item->id }}" @selected(old('category_id',$link->category_id)==$item->id)>{{ $item->name }}</option>@endforeach</select></label>
<fieldset><legend>Étiquettes</legend>
@forelse($tags as $tag)
<label class="check"><input type="checkbox" value="{{ $tag->id }}" name="tags[]" @checked(in_array($tag->id,(array)old('tags',$link->tags->modelKeys())))>{{ $tag->name }}</label>
@empty<a href="{{ route('categories.index') }}">Créer une étiquette</a>@endforelse
</fieldset>
<label class="check"><input type="checkbox" name="favorite" value="1" @checked(old('favorite',$link->favorite))> Favori</label>
<button>Enregistrer</button>
</form></section>
@if($link->exists)
<form method="post" action="{{ route('links.destroy',$link) }}" onsubmit="return confirm('Supprimer ce lien ?')">@csrf @method('DELETE')<button class="plain">Supprimer ce lien</button></form>
@endif
@endif</div>
@endsection
