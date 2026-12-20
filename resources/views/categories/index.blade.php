@extends('layouts.app')
@section('title','Organisation')
@section('content')
<h1>Organisation</h1>
<div class="split">
<section><h2>Dossiers</h2>
@forelse($categories as $item)
<div class="line tools"><a href="{{ route('dashboard',['category'=>$item->id]) }}">{{ $item->name }} · {{ $item->links_count }}</a>
@if(!config('odin.demo'))<a href="{{ route('categories.edit',$item) }}">Modifier</a>@endif</div>
@empty<p>Aucun dossier.</p>@endforelse
@if(!config('odin.demo'))<a class="button" href="{{ route('categories.create') }}">Nouveau dossier</a>@endif
</section>
<section><h2>Étiquettes</h2>
@forelse($tags as $item)
<div class="line tools"><a href="{{ route('dashboard',['tag'=>$item->id]) }}">#{{ $item->name }}</a>
@if(!config('odin.demo'))
<form method="post" action="{{ route('tags.destroy',$item) }}" onsubmit="return confirm('Retirer cette étiquette de tous vos liens ?')">@csrf @method('DELETE')<button class="plain">Supprimer</button></form>
@endif
</div>
@empty<p>Aucune étiquette.</p>@endforelse
@if(!config('odin.demo'))
<form method="post" action="{{ route('tags.store') }}" class="grid">@csrf<label>Nouvelle étiquette<input name="name" required maxlength="80"></label><button>Ajouter</button></form>
@endif
</section></div>
<section><h2>Transfert de bibliothèque</h2>
<a href="{{ route('links.export') }}">Télécharger le fichier JSON</a>
@if(!config('odin.demo'))
<form method="post" action="{{ route('links.import') }}" enctype="multipart/form-data" class="grid">@csrf
<label>Fichier Odin · 500 liens et 2 Mo maximum<input required type="file" name="file" accept=".json"></label><button>Importer sans remplacer les liens existants</button></form>
@endif</section>
@endsection
