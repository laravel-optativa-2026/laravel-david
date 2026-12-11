<?php

use App\Models\Note;
use App\Models\Employee;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', [UserController::class, 'index'])->name('user.index');

Route::get('/create', [UserController::class, 'create'])->name('user.create');

Route::view('/about', 'landing.about')->name('about');
Route::view('/services', 'landing.services')->name('services');
Route::view('/contact', 'landing.contact')->name('contact');

Route::get('/crear-nota', function () {
    $note = new Note();

    $note->title = 'Mi primera nota';
    $note->description = 'Descripción de la nota';
    $note->done = false;

    $note->save();

    return 'Nota creada';
});

Route::get('/eliminar-nota', function () {
    $note = Note::first();

    if ($note) {
        $note->delete();
        return 'Nota eliminada con éxito';
    }

    return 'No hay notas para eliminar';
});

Route::get('/crear-empleado', function () {
    $employee = new Employee();

    $employee->emp_id = 1;
    $employee->emp_firstname = 'David';
    $employee->emp_lastname = 'Pascual';
    $employee->emp_birth_date = '2006-05-15';
    $employee->emp_hire_date = '2026-12-11';
    $employee->salary = 1800.50;

    $employee->save();

    return 'Empleado creado correctamente';
});