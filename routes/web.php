<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/bonjour', function () {
    return 'Bonjour les stagiaires !';
});

Route::get('/html', function () {
    return '<h1 style="color:#FF2D20">Bienvenue</h1><p>Ma première page.</p>';
});

Route::get('/json', function () {
    return ['formation' => 'Développement Digital', 'annee' => 2026];
});

Route::get('/json2', function () {
    return response()->json(['message' => 'Succès'], 200);
});

Route::get('/accueil', function () {
    return view('accueil', ['nom' => 'Sara']);
});

Route::view('/bienvenue', 'accueil', ['nom' => 'Invité']);

Route::get('/erreur404', function () {
    abort(404);
});

Route::get('/interdit', function () {
    abort(403, 'Accès refusé');
});

Route::get('/erreur-json', function () {
    return response()->json(['erreur' => 'Ressource introuvable'], 404);
});

Route::get('/ancien', function () {
    return redirect('/bonjour');
});

Route::redirect('/home', '/accueil');

Route::get('/texte-brut', function () {
    return response('Texte brut sans HTML', 200)
        ->header('Content-Type', 'text/plain');
});

Route::get('/stagiaire/{nom}', function (string $nom) {
    return "Bonjour $nom";
});

Route::get('/groupe/{nom?}', function (string $nom = 'DEV101') {
    return "Groupe : $nom";
});

Route::get('/somme/{a}/{b}', function (int $a, int $b) {
    return 'Résultat : ' . ($a + $b);
})->whereNumber(['a', 'b']);

Route::get('/recherche', function (Request $request) {
    $mot = $request->query('mot', 'aucun');
    return "Vous avez cherché : $mot";
});
