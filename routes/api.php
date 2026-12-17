<?php

use App\Http\Controllers\PipelineController;
use Illuminate\Support\Facades\Route;

Route::apiResource('pipelines', PipelineController::class);
