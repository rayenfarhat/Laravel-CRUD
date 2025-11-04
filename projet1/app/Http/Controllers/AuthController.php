<?php 
 
namespace App\Http\Controllers; 
 
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Hash; 
use App\Models\User; 
 
class AuthController extends Controller
{ 
// Afficher formulaire login 
public function showLoginForm() 
{ 
return view('auth.login'); 
} 
// Traitement login 
public function login(Request $request) 
{ 
$credentials = $request->validate([ 
'email' => 'required|email', 
'password' => 'required', 
]); 
if (Auth::attempt($credentials)) { 
$request->session()->regenerate(); 
return redirect()->intended('/clients'); 
} 
return back()->withErrors([ 
'email' => 'Identifiants incorrects.', 
]); 
} 
// Afficher formulaire register 
public function showRegisterForm() 
{ 
return view('auth.register'); 
} 
// Traitement register 
public function register(Request $request) 
{ 
$request->validate([ 
'name' => 'required|string|max:100', 
'email' => 'required|email|unique:users', 
'password' => 'required|min:6|confirmed', 
]); 
$user = User::create([ 
'name' => $request->name, 
'email' => $request->email, 
'password' => Hash::make($request->password), 
]); 
Auth::login($user); 
return redirect('/clients'); 
} 
// Déconnexion 
public function logout(Request $request) 
{ 
Auth::logout(); 
$request->session()->invalidate(); 
$request->session()->regenerateToken(); 
return redirect('/login'); 
} 
} 