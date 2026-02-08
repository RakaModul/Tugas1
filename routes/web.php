use App\Http\Controllers\PMBController;
use App\Http\Controllers\LKMController;
use App\Http\Controllers\KaprodiController;

Route::get('/', fn() => view('auth.login'));

Route::middleware('auth')->group(function () {
    Route::get('/pmb', [PMBController::class,'index']);
    Route::get('/lkm', [LKMController::class,'index']);
    Route::get('/kaprodi', [KaprodiController::class,'index']);
});
