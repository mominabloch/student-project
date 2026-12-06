<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
| These routes are loaded by the RouteServiceProvider and all of them
| will be assigned to the "web" middleware group.
|
*/

// Redirect root URL directly to the student list
Route::get('/', function () {
    return redirect()->route('students.index');
});

/**
 * Resource Routes for Student Management:
 * 
 * Verb      | URI                    | Action  | Route Name
 * ----------+------------------------+---------+----------------
 * GET       | /students              | index   | students.index
 * GET       | /students/create       | create  | students.create
 * POST      | /students              | store   | students.store
 * GET       | /students/{student}    | show    | students.show
 * GET       | /students/{student}/edit | edit  | students.edit
 * PUT/PATCH | /students/{student}    | update  | students.update
 * DELETE    | /students/{student}    | destroy | students.destroy
 */
Route::resource('students', StudentController::class);
