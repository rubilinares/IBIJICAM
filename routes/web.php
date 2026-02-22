<?php

use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\FakeController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\VentilacionController;
use App\Http\Controllers\IluminacionController;
use App\Http\Controllers\SistemaRiegoController;
use App\Http\Controllers\InvernaderoController;
use App\Http\Controllers\CultivoController;
use App\Http\Controllers\CamaController;
use App\Http\Controllers\SensorController;
use App\Http\Controllers\EstadoController;
use App\Http\Controllers\TipoCultivoController;
use App\Http\Controllers\TipoSensorController;
use App\Http\Controllers\CultivoCamaController;
use App\Http\Controllers\CamaSensorController;
use App\Http\Controllers\LecturaSensorController;
use App\Http\Controllers\DispIntelController;
use App\Http\Controllers\ExportarController;
use App\Http\Controllers\TipoDispIntelController;
use App\Http\Controllers\HistDispIntelController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PaypalController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\PermisoController;
use App\Http\Controllers\ExtraController;
// use App\Http\Controllers\RolPermisoController;
// use App\Http\Controllers\CategoriaController;
// use App\Http\Controllers\ModuloController;
use App\Models\Categoria;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


/* 
Route::get('/', function () {
    return view('welcome');
});
*/

// -------------------------------------------------------------

// Route::get('/fake', [FakeController::class, 'index']);

// -------------------------------------------------------------

Route::resource('/perfil', PerfilController::class)->middleware('auth');

// -------------------------------------------------------------

Route::get('/ventilacion', [VentilacionController::class, 'index'])->middleware('auth');

// -------------------------------------------------------------

Route::get('/iluminacion', [IluminacionController::class, 'index'])->middleware('auth');

// -------------------------------------------------------------

Route::get('/sistema_riego', [SistemaRiegoController::class, 'index'])->middleware('auth');

// -------------------------------------------------------------

Route::resource('/invernadero', InvernaderoController::class)->middleware('auth');
Route::get('/invernadero-pdf', [InvernaderoController::class, 'pdf'])->middleware('auth');
Route::get('/invernadero-excel', [ExportarController::class, 'excel'])->middleware('auth');

// -------------------------------------------------------------

Route::resource('/cultivo', CultivoController::class)->middleware('auth');

// -------------------------------------------------------------

Route::resource('/cama', CamaController::class)->middleware('auth');

// -------------------------------------------------------------

Route::resource('/sensor', SensorController::class)->middleware('auth');

// -------------------------------------------------------------

Route::resource('/estado', EstadoController::class)->middleware('auth');

// -------------------------------------------------------------

Route::resource('/tipo_cultivo', TipoCultivoController::class)->middleware('auth');

// -------------------------------------------------------------

Route::resource('/tipo_sensor', TipoSensorController::class)->middleware('auth');

// -------------------------------------------------------------

Route::resource('/cultivo_cama', CultivoCamaController::class)->middleware('auth');

// -------------------------------------------------------------

Route::resource('/cama_sensor', CamaSensorController::class)->middleware('auth');

// -------------------------------------------------------------

Route::resource('/lectura_sensor', LecturaSensorController::class)->middleware('auth');

// -------------------------------------------------------------

Route::resource('/disp_intel', DispIntelController::class)->middleware('auth');

// -------------------------------------------------------------

Route::resource('/tipo_disp_intel', TipoDispIntelController::class)->middleware('auth');

// -------------------------------------------------------------

Route::resource('/hist_disp_intel', HistDispIntelController::class)->middleware('auth');

// -------------------------------------------------------------

Route::resource('/usuario', UserController::class)->middleware('auth');

// -------------------------------------------------------------

Route::get('/paypal', [PaypalController::class, 'index'])->middleware('auth');

// -------------------------------------------------------------

Route::resource('/rol', RolController::class)->middleware('auth');

// -------------------------------------------------------------

Route::resource('/permiso', PermisoController::class)->middleware('auth');

// -------------------------------------------------------------

// Route::resource('/rol_permiso', RolPermisoController::class)->middleware('auth');

// -------------------------------------------------------------
/*
Route::resource('/categorias', CategoriaController::class)->middleware('auth');

--- Esto es lo mismo que lo de abajo ---
Route::get('categorias/{id}/modulos', function ($id) {
    return Categoria::find($id)->modulos;
})->middleware('auth');
*/
Route::get('permiso/categorias/{categ}/modulos', function (Categoria $categ) {
    return $categ->modulos;
})->middleware('auth');

Route::get('permiso/{id}/categorias/{categ}/modulos', function ($id, Categoria $categ) {
    return $categ->modulos;
})->middleware('auth');

// -------------------------------------------------------------
/* 
Route::resource('/modulos', ModuloController::class)->middleware('auth');
*/
// -------------------------------------------------------------

Route::resource('/landing', LandingController::class)->middleware('auth');
Route::get('/', [LandingController::class, 'landing']);

// -------------------------------------------------------------

Route::view('/login', "Menu/login")->name('login');
Route::post('/inicia-sesion', [LoginController::class, 'login'])->name('inicia-sesion');

// -------------------------------------------------------------
/*
Route::view('/registro', "Menu/register")->name('registro');
Route::post('/validar-registro', [LoginController::class, 'register'])->name('validar-registro');
*/
// -------------------------------------------------------------

Route::get('/menu', [LoginController::class, 'menu'])->middleware('auth')->name('menu');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

// -------------------------------------------------------------

Route::resource('/extra', ExtraController::class)->middleware('auth');

// -------------------------------------------------------------

Route::post('/elemento-ventilacion', [VentilacionController::class, 'actualizarBD'])->middleware('auth');
Route::post('/elemento-iluminacion', [IluminacionController::class, 'actualizarBD'])->middleware('auth');
Route::post('/elemento-riego', [SistemaRiegoController::class, 'actualizarBD'])->middleware('auth');

// -------------------------------------------------------------


// Para mostrar la última lectura
