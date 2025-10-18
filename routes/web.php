<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EnvironmentalReportController;


Route::get('/', function () {
    return redirect('/denuncia');
});


Route::get('/denuncia', [EnvironmentalReportController::class, 'create'])->name('reports.create');
Route::post('/denuncia', [EnvironmentalReportController::class, 'store'])->name('reports.store');
Route::get('/denuncias', [EnvironmentalReportController::class, 'index'])->name('reports.index');
Route::get('/denuncia/{id}', [EnvironmentalReportController::class, 'show'])->name('reports.show');


Route::get('/test', function(){
    return "Olá mundo";
});
?>
