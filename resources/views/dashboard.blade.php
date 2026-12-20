@extends('layouts.app')
@section('title','Bibliothèque')
@section('content')
<div class="line">
<div><h1>Bibliothèque</h1><p>{{ $total }} liens · {{ $favorites }} favoris · {{ $categories->count() }} dossiers</p></div>
@if(!config('odin.demo'))<a class="button" href="{{ route('links.create') }}">+ Ajouter un lien</a>@endif
</div>
<form class="filters">
<label>Recherche<input name="search" type="search" maxlength="150" placeholder="Titre, site, note…" value="{{ request('search') }}"></label>
<label>Dossier<select name="category"><option value="">Tous</option>
@foreach($categories as $item)<option value="{{ $item->id }}" @selected(request('category')==$item->id)>{{ $item->name }}</option>@endforeach
</select></label>
<label>Étiquette<select name="tag"><option value="">Toutes</option>
@foreach($tags as $item)<option value="{{ $item->id }}" @selected(request('tag')==$item->id)>{{ $item->name }}</option>@endforeach
</select></label>
<label>Trier par<select name="sort"><option value="recent">Ajout récent</option><option value="title" @selected(request('sort')==='title')>Titre</option></select></label>
<label class="check"><input type="checkbox" name="favorite" value="1" @checked(request()->boolean('favorite'))> Favoris</label>
<input type="hidden" name="view" value="{{ request('view','grid') }}">
<button>Filtrer</button>
</form>
<div class="line tools"><a href="{{ route('dashboard') }}">Réinitialiser</a>
<div class="actions">
@foreach(['grid'=>'Grille','list'=>'Liste'] as $mode=>$name)
<a href="{{ request()->fullUrlWithQuery(['view'=>$mode]) }}" @if(request('view','grid')===$mode) aria-current="page" @endif>{{ $name }}</a>
@endforeach
</div>
</div>
<div class="{{ request('view')==='list'?'rows':'cards' }}">
@forelse($links as $link)
<article>
<div class="line"><small>{{ $link->category->name }}</small>
@if(!config('odin.demo'))
<form method="post" action="{{ route('links.favorite',$link) }}">@csrf<button class="star" aria-label="{{ $link->favorite?'Retirer des favoris':'Ajouter aux favoris' }}" aria-pressed="{{ $link->favorite?'true':'false' }}">{{ $link->favorite?'★':'☆' }}</button></form>
@elseif($link->favorite)<span aria-label="Favori">★</span>@endif
</div>
<div><h2>
@if(preg_match('~^https?://~i',$link->url))
<a href="{{ $link->url }}" target="_blank" rel="noreferrer noopener">{{ $link->title }} ↗</a>
@else
{{ $link->title }}
@endif
</h2>
<p>{{ parse_url($link->url,PHP_URL_HOST) }}</p>
@if($link->description)<p>{{ $link->description }}</p>@endif
</div>
<div class="actions">
@foreach($link->tags as $tag)<a class="chip" href="{{ route('dashboard',['tag'=>$tag->id]) }}">#{{ $tag->name }}</a>@endforeach
@if(!config('odin.demo'))<a href="{{ route('links.edit',$link) }}">Modifier</a>@endif
</div>
</article>
@empty
<section>Aucun lien trouvé. <a href="/dashboard">Afficher toute la bibliothèque</a></section>
@endforelse
</div>
<div class="line tools">
@if($links->previousPageUrl())<a href="{{ $links->previousPageUrl() }}">Précédente</a>@endif
Page {{ $links->currentPage() }} sur {{ $links->lastPage() }}
@if($links->nextPageUrl())<a href="{{ $links->nextPageUrl() }}">Suivante</a>@endif
</div>
@endsection
