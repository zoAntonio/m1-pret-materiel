<?php
use App\Controllers\AccueilController;
use App\Controllers\ApiController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;

Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /equipements', [EquipementController::class, 'liste']);
Flight::route('GET /equipements/@id:[0-9]+', [EquipementController::class, 'detail']);
Flight::route('GET /prets/nouveau', [PretController::class, 'formulaire']);
Flight::route('POST /prets/nouveau', [PretController::class, 'enregistrer']);
Flight::route('POST /prets/@id:[0-9]+/retour', [PretController::class, 'retour']);

// API JSON (défi A)
Flight::route('GET /api/equipements', [ApiController::class, 'liste']);
Flight::route('GET /api/equipements/@id:[0-9]+', [ApiController::class, 'detail']);

// Page introuvable : réponse en JSON pour l'API, en HTML pour le reste
Flight::map('notFound', function (): void {
    if (str_starts_with(Flight::request()->url, '/api/')) {
        Flight::json(['erreur' => 'Ressource introuvable.'], 404);
        return;
    }

    erreur(404, 'Page introuvable.');
});
