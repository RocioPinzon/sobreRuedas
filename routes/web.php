<?php

use App\Http\Controllers\ContactaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\GalleryController;
use App\Mail\ContactaMail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\SliderController;
use Laravel\Socialite\Facades\Socialite;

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

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();


Route::get('perfil/@'.'{name}', [\App\Http\Controllers\HomeController::class, 'index'])->name('perfil.index');
Route::middleware('auth')->get('/perfil/@{name}', [App\Http\Controllers\UserController::class, 'showProfile']);

Route::resource("projects", ProjectController::class);
Route::resource("gallery", GalleryController::class);

Route::get('contacta',[ContactaController::class,'index'])->name('contacta.index');
Route::post('contacta',[ContactaController::class,'store'])->name('contacta.store');
 
//Route::get('slider', [SliderController::class, 'index']);

Route::get('/auth/google', function (){
    return Socialite::driver('google')-> redirect();
})->name('google.login');

Route::get('/auth/google/callback', function (){
    try{
        $googleUser = Socialite::driver('google')-> user();
        $user = User::where('email', $googleUser->getEmail())->first();

        if(!$user){
            $user = User::create([
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'password'=> bcrypt(uniqid()),
            ]);
        }

        Auth::login($user);
        return redirect('/perfil');
    }catch(Exception $e){
        return redirect('/login');
    }
});


?>


