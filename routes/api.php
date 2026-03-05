<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\TaskController;


Route::prefix('v1')->group(function () {
      //TODO: tasks
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::middleware('auth.jwt')->post('logout', [AuthController::class, 'logout']);
    });
                                     //#end users
       //TODO: tasks
    Route::middleware('auth.jwt')->group(function () {
        //TODO: tasks statuses
        Route::get('tasks/statuses', [TaskController::class, 'statuses']);
        //TODO: tasks  crud
        Route::apiResource('tasks', TaskController::class);
    });
                                        //#end tasks

});
