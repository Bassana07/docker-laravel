<?php

use App\Http\Controllers\ActualiteController;
use App\Http\Controllers\AssociationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentaireController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnfantController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ParrainageController;
use App\Http\Controllers\ParrainController;
use App\Http\Middleware\LogVisitor;
use Illuminate\Support\Facades\Route;

Route::middleware([LogVisitor::class])->group(function () {
    Route::get('/', [IndexController::class, 'accueil'])->name('accueil');
});
Route::get('/contact', [IndexController::class, 'contact'])->name('contact');
Route::get('/about', [IndexController::class, 'about'])->name('about');
Route::get('/actualite', [IndexController::class, 'actualite'])->name('actualite');
Route::get('/blog/{id}', [IndexController::class, 'blogDetail'])->name('blogdetail');

// Afficher le formulaire de connexion
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'handle'])->name('login.handle');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route vers Tableau de bord
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Lister tous les contacts (pour l'administration)
Route::get('/portal/contacts', [ContactController::class, 'index'])->name('portal.contacts.index');
// Route::get('/portal/contacts/{id}', [ContactController::class, 'show'])->name('portal.contact.show');
Route::get('/contact/{id}', [ContactController::class, 'show'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::delete('/portal/contacts/{contact}', [ContactController::class, 'destroy'])->name('contact.destroy');

// Lister tous les abonnés à la newsletter (pour l'administration)
Route::get('/portal/newsletters', [NewsletterController::class, 'index'])->name('portal.newsletters.index');
Route::post('/newsletter', [NewsletterController::class, 'store'])->name('newsletter.store');

// Lister tous les commentaires (pour l'administration)
Route::get('/portal/commentaires', [CommentaireController::class, 'index'])->name('commentaires.index');
Route::post('/commentaires', [CommentaireController::class, 'store'])->name('commentaires.store');
Route::delete('/portal/commentaires/{commentaire}', [CommentaireController::class, 'destroy'])->name('commentaires.destroy');


// Lister toutes les actualités (pour l'administration)
Route::get('/portal/actualites', [ActualiteController::class, 'index'])->name('actualite.index');
Route::get('/portal/actualites/create', [ActualiteController::class, 'create'])->name('actualite.create');
Route::post('/portal/actualites', [ActualiteController::class, 'store'])->name('actualite.store');
Route::get('/portal/actualites/{id}', [ActualiteController::class, 'show'])->name('actualite.show');
Route::get('/portal/actualites/{id}/edit', [ActualiteController::class, 'edit'])->name('actualite.edit');
Route::put('/portal/actualites/{id}', [ActualiteController::class, 'update'])->name('actualite.update');
Route::delete('/portal/actualites/{id}', [ActualiteController::class, 'destroy'])->name('actualite.destroy');
Route::get('/portal/actualites/{id}/modal', [ActualiteController::class, 'showModal'])->name('actualite.showModal');


// Lister tous les enfants (pour l'administration)
Route::get('/portal/enfants', [EnfantController::class, 'index'])->name('enfants.index');
Route::get('/portal/enfants/create', [EnfantController::class, 'create'])->name('enfants.create');
Route::post('/portal/enfants', [EnfantController::class, 'store'])->name('enfants.store');
Route::get('/portal/enfants/{enfant}', [EnfantController::class, 'show'])->name('enfants.show');
Route::get('/portal/enfants/{enfant}/edit', [EnfantController::class, 'edit'])->name('enfants.edit');
Route::put('/portal/enfants/{enfant}', [EnfantController::class, 'update'])->name('enfants.update');
Route::delete('/portal/enfants/{enfant}', [EnfantController::class, 'destroy'])->name('enfants.destroy');
Route::get('/portal/enfants/{enfant}/modal', [EnfantController::class, 'showModal'])->name('enfants.showModal');

// Routes pour la gestion des associations (administration)
Route::get('/portal/associations', [AssociationController::class, 'index'])->name('associations.index');
Route::get('/portal/associations/create', [AssociationController::class, 'create'])->name('associations.create');
Route::post('/portal/associations', [AssociationController::class, 'store'])->name('associations.store');
Route::get('/portal/associations/{id}', [AssociationController::class, 'show'])->name('associations.show');
Route::get('/portal/associations/{id}/edit', [AssociationController::class, 'edit'])->name('associations.edit');
Route::put('/portal/associations/{id}', [AssociationController::class, 'update'])->name('associations.update');
Route::delete('/portal/associations/{id}', [AssociationController::class, 'destroy'])->name('associations.destroy');
Route::get('/portal/associations/{id}/modal', [AssociationController::class, 'showModal'])->name('associations.showModal');

// Routes pour la gestion des parrainages
Route::get('/parrainages', [ParrainageController::class, 'index'])->name('parrainages.index');
Route::get('/parrainages/create', [ParrainageController::class, 'create'])->name('parrainages.create');
Route::post('/parrainages', [ParrainageController::class, 'store'])->name('parrainages.store');
Route::get('/parrainages/{parrainage}', [ParrainageController::class, 'show'])->name('parrainages.show');
Route::get('/parrainages/{parrainage}/edit', [ParrainageController::class, 'edit'])->name('parrainages.edit');
Route::put('/parrainages/{parrainage}', [ParrainageController::class, 'update'])->name('parrainages.update');
Route::delete('/parrainages/{parrainage}', [ParrainageController::class, 'destroy'])->name('parrainages.destroy');

// Routes pour la gestion des parrains
Route::get('/portal/parrains', [ParrainController::class, 'index'])->name('parrains.index');
Route::get('/portal/parrains/create', [ParrainController::class, 'create'])->name('parrains.create');
Route::post('/portal/parrains', [ParrainController::class, 'store'])->name('parrains.store');
Route::get('/portal/parrains/{parrain}', [ParrainController::class, 'show'])->name('parrains.show');
Route::get('/portal/parrains/{parrain}/edit', [ParrainController::class, 'edit'])->name('parrains.edit');
Route::put('/portal/parrains/{parrain}', [ParrainController::class, 'update'])->name('parrains.update');
Route::delete('/portal/parrains/{parrain}', [ParrainController::class, 'destroy'])->name('parrains.destroy');
