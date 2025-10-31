<?php

use App\Http\Controllers\DocumentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::group(['namespace' => 'App\Http\Controllers'], function()
{
    Route::get('/', function () {
        $document = new DocumentController();
        return view('index', ['documents' => $document->getAllRandomDocument(true, null), 'types_documents' => $document->getTypeDocuments(), 'type' => 'Todos Documentos']);
    })->name('home');

    Route::get('/perdido', function () {
        $document = new DocumentController();
        return view('index', ['documents' => $document->getAllRandomDocument(false, '0'), 'types_documents' => $document->getTypeDocuments(), 'type' => 'Documentos Perdidos']);
    })->name('perdido');

    Route::get('/achado', function () {
        $document = new DocumentController();
        return view('index', ['documents' => $document->getAllRandomDocument(false, '1'), 'types_documents' => $document->getTypeDocuments(), 'type' => 'Documentos Achados']);
    })->name('achado');

    Route::get('/registerperdido', [DocumentController::class, 'registerPerdido'])->name('register.perdido');    
    Route::get('/registerachado', [DocumentController::class, 'registerAchado'])->name('register.achado');

    Route::post('/registerperdidoachado/store/{estado}', [DocumentController::class, 'storePerdidoAchado'])->name('store.perdido.achado');
    
    
    Route::get('/notificacaoachei', [DocumentController::class, 'enviarNotificacao'])->name('notification.achei');
    Route::get('/notificacaopertence', [DocumentController::class, 'enviarNotificacao'])->name('notification.pertence');
    
    Route::get('/user', [UserController::class, 'profile'])->name('show.user');
    Route::post('/user1', [UserController::class, 'alterUser1'])->name('alter1.user');
    Route::post('/user2', [UserController::class, 'alterUser2'])->name('alter2.user');
    Route::post('/user3', [UserController::class, 'alterUser3'])->name('alter3.user');

    Route::group(['middleware' => ['guest']], function()
    {
        /**
         * Register Routes
         */
        Route::get('/register', [UserController::class, 'show'])->name('register.show');    
        Route::post('/register', [UserController::class, 'store'])->name('register.perform');
        /**
         * Login Routes
         */
        Route::get('/login', [LoginController::class, 'show'])->name('login.show');    
        Route::post('/login', [LoginController::class, 'login'])->name('login.perform');
    });
    
    Route::group(['middleware' => ['auth']], function()
    {
        /**
         * Logout Routes
         */
        Route::get('/logout', [LogoutController::class, 'logout'])->name('logout.perform');

        // Route::post('/registerperdido', [DocumentController::class, 'storePerdido'])->name('register.perdido.perform');
        // Route::post('/registerachado', [DocumentController::class, 'storeAchado'])->name('register.achado.perform');
    });
});
