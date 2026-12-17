
<?php

use App\Modules\Pipeline\Models\Pipeline;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/pipelines');
});

Route::get('/pipelines', function () {
    $pipelines = Pipeline::latest()->paginate(10);

    $activeCount = Pipeline::where('status', 'active')->count();

    return view('pipelines.index', compact(
        'pipelines',
        'activeCount'
    ));
});
