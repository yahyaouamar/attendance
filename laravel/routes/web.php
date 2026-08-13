<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;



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

Route::get('/', function () {
    return view('students/accueil');
});

Route::get('/create', [StudentController::class, 'createForm']);
Route::post('/addStudent', [StudentController::class, 'addStudent']);

Route::get('/find/{id}', [StudentController::class, 'findStudent']);

Route::get('/update/{id}/{last_name}', [StudentController::class, 'updateStudentLastName']);

Route::get('/present/{id}', [StudentController::class, 'makePresent']);

Route::get('/notPresent/{id}', [StudentController::class, 'notPresentAny']);

Route::get('/students', [StudentController::class, 'listStudents'])->name('students');

Route::get('/present', [StudentController::class, 'getAllPresentStudents'])->name('present');// amène vers la page pour prendre les présences

Route::get('/sceancePresent/{sceance}', [StudentController::class, 'getPresentStudents'])->name('presents');//Permet d'avoir tout les élèves d'une scéance

Route::get('/run-migration', function () {
    Artisan::call('optimize:clear');
    Artisan::call('migrate:refresh --seed');
    return 'Migrations executed successfully.';
});


Route::post('/precense', [StudentController::class, 'prendrePrecense'])->name('presences');//permet de envoyer la requete de présent

Route::post('/createStudent', [StudentController::class, 'createStudentPOST'])->name('addStudent');

Route::post('/deleteStudent', [StudentController::class, 'deleteStudentPOST'])->name('deleteStudent');

Route::get('/presence', [StudentController::class, 'getPresence']);