<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title') · Odin</title>
<script>try{document.documentElement.dataset.theme=localStorage.odinTheme||'dark'}catch{}</script>
<link rel="stylesheet" href="/odin.css">
</head>
<body>
<header><nav>
<a class="brand" href="/"><svg viewBox="0 0 28 32" aria-hidden="true"><path fill="currentColor" d="M2 6Q2 2 6 2H23Q26 2 26 6V30L14 22 2 30ZM8 9V12H20V9Z" fill-rule="evenodd"/></svg> Odin</a>
@auth
<a href="{{ route('dashboard') }}">Bibliothèque</a>
<a href="{{ route('categories.index') }}">Organisation</a>
<a href="{{ route('profile.edit') }}">Profil</a>
<form method="post" action="{{ route('logout') }}">@csrf<button class="plain">Quitter</button></form>
@else
@if(!config('odin.demo'))<a href="/login">Connexion</a><a href="/register">Inscription</a>@endif
@endauth
<button class="plain" id="theme">Thème</button>
</nav></header>
<main>
@if(config('odin.demo') && auth()->check())<small>Bibliothèque fictive · Lecture seule</small>@endif
@if(session('success')||session('status'))<p role="status">{{ session('success')??'Demande enregistrée.' }}</p>@endif
@if(session('error') || $errors->any() || $errors->updatePassword->any() || $errors->userDeletion->any())
<p role="alert">{{ session('error') ?? ($errors->first() ?: 'Vérifiez votre mot de passe.') }}</p>
@endif
@yield('content')
</main>
<script>
const t=document.querySelector('#theme'),html=document.documentElement
function display(){t.textContent=html.dataset.theme==='light'?'Mode sombre':'Mode clair'}
t.onclick=()=>{html.dataset.theme=html.dataset.theme==='light'?'dark':'light';display();try{localStorage.odinTheme=html.dataset.theme}catch{}}
display()
</script></body></html>
