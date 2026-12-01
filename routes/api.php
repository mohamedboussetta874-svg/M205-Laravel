<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

$etudiants = [
    1 => ['id' => 1, 'nom' => 'Alaoui', 'prenom' => 'Sara',
          'filiere' => 'DD', 'moyenne' => 15.5],
    2 => ['id' => 2, 'nom' => 'Bennani', 'prenom' => 'Youssef',
          'filiere' => 'ID', 'moyenne' => 12.75],
    3 => ['id' => 3, 'nom' => 'El Idrissi', 'prenom' => 'Imane',
          'filiere' => 'DD', 'moyenne' => 17],
    4 => ['id' => 4, 'nom' => 'Tazi', 'prenom' => 'Omar',
          'filiere' => 'DD', 'moyenne' => 11.25],
    5 => ['id' => 5, 'nom' => 'Chraibi', 'prenom' => 'Salma',
          'filiere' => 'ID', 'moyenne' => 14],
];

// ---------- POST, PUT, DELETE (test simple) ----------

Route::post('/message', function (Request $request) {
    $nom = $request->input('nom');
    return response()->json([
        'message' => "Bonjour $nom, vos données ont bien été reçues.",
        'donnees' => $request->all(),
    ], 201);
});

Route::put('/message/{id}', function (Request $request, int $id) {
    return response()->json([
        'message' => "L'élément $id a été modifié.",
        'nouvelles_donnees' => $request->all(),
    ]);
});

Route::delete('/message/{id}', function (int $id) {
    return response()->json([
        'message' => "L'élément $id a été supprimé.",
    ]);
});

// ---------- API étudiants ----------

Route::get('/etudiants', function () use ($etudiants) {
    return response()->json([
        'total' => count($etudiants),
        'etudiants' => array_values($etudiants),
    ]);
});

Route::get('/etudiants/recherche', function (Request $request) use ($etudiants) {
    $mot = $request->query('nom', '');
    $filiere = $request->query('filiere', '');

    $resultats = array_filter($etudiants, function ($e) use ($mot, $filiere) {
        $okNom = stripos($e['nom'] . ' ' . $e['prenom'], $mot) !== false;
        $okFiliere = $filiere == '' || $e['filiere'] == $filiere;
        return $okNom && $okFiliere;
    });

    if (empty($resultats)) {
        return response()->json(['message' => "Aucun étudiant pour « $mot »"], 404);
    }

    return response()->json([
        'total' => count($resultats),
        'resultats' => array_values($resultats),
    ]);
});

Route::get('/etudiants/filiere/{code}', function (string $code) use ($etudiants) {
    $resultats = array_filter($etudiants, function ($e) use ($code) {
        return $e['filiere'] == $code;
    });

    return response()->json([
        'total' => count($resultats),
        'etudiants' => array_values($resultats),
    ]);
});

Route::get('/etudiants/admis', function () use ($etudiants) {
    $admis = array_filter($etudiants, function ($e) {
        return $e['moyenne'] >= 12;
    });

    return response()->json([
        'total' => count($admis),
        'admis' => array_values($admis),
    ]);
});

Route::get('/etudiants/{id}', function (int $id) use ($etudiants) {
    if (!isset($etudiants[$id])) {
        return response()->json(['message' => "Étudiant $id introuvable"], 404);
    }
    return response()->json($etudiants[$id]);
})->whereNumber('id');

Route::get('/statistiques', function () use ($etudiants) {
    $moyennes = array_column($etudiants, 'moyenne');

    return response()->json([
        'nombre' => count($etudiants),
        'moyenne_generale' => round(array_sum($moyennes) / count($moyennes), 2),
        'meilleure' => max($moyennes),
        'plus_faible' => min($moyennes),
    ]);
});

Route::post('/etudiants', function (Request $request) use ($etudiants) {
    $request->validate([
        'nom' => 'required',
        'prenom' => 'required',
        'filiere' => 'required',
        'moyenne' => 'required|numeric|between:0,20',
    ]);

    foreach ($etudiants as $e) {
        if (strcasecmp($e['nom'], $request->input('nom')) == 0) {
            return response()->json(['message' => 'Ce nom existe déjà'], 409);
        }
    }

    $id = max(array_keys($etudiants)) + 1;
    $nouveau = ['id' => $id] + $request->only(['nom', 'prenom', 'filiere', 'moyenne']);
    $etudiants[$id] = $nouveau;

    return response()->json([
        'message' => 'Étudiant ajouté avec succès',
        'etudiant' => $nouveau,
        'total' => count($etudiants),
    ], 201);
});

Route::put('/etudiants/{id}', function (Request $request, int $id) use ($etudiants) {
    if (!isset($etudiants[$id])) {
        return response()->json(['message' => "Étudiant $id introuvable"], 404);
    }

    $modifs = $request->only(['nom', 'prenom', 'filiere', 'moyenne']);
    $etudiants[$id] = array_merge($etudiants[$id], $modifs);

    return response()->json([
        'message' => "Étudiant $id modifié avec succès",
        'etudiant' => $etudiants[$id],
    ]);
})->whereNumber('id');

Route::delete('/etudiants/{id}', function (int $id) use ($etudiants) {
    if (!isset($etudiants[$id])) {
        return response()->json(['message' => "Étudiant $id introuvable"], 404);
    }

    $supprime = $etudiants[$id];
    unset($etudiants[$id]);

    return response()->json([
        'message' => "Étudiant {$supprime['prenom']} {$supprime['nom']} supprimé",
        'restants' => array_values($etudiants),
    ]);
})->whereNumber('id');
