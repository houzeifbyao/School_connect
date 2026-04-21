<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Parents;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;


class AuthController extends Controller
{


    public function connecter()
    {
        return view('admin.connexion');
    }

    public function inscrire()
    {
        return view('admin.inscription');
    }

    public function show(){
        // $user  = user::all();
        $user = Auth::user();
        return view('admin.profil', ['singleUser'=> $user]);
    }



    public function registerParent(Request $request)
    {
        // Validation des données du formulaire
        $request->validate([
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'nbenfants' => 'required|integer',
        'nomEcole' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:parents',
        'tel' => 'required|string|max:255',
        ]);

         // Création d'un nouveau parent
          $parent = new Parents();
          $parent->nom = $request->nom;
          $parent->prenom = $request->prenom;
          $parent->nbenfants = $request->nbenfants;
          $parent->nomEcole = $request->nomEcole;
          $parent->email = $request->email;
          $parent->tel = $request->tel;
          $parent->save();
            // 'password' => Hash::make($request->password),


        return redirect()->route('connexionParent')->with('success', 'Votre compte a été créé avec succès. Connectez-vous maintenant.');
    }

    public function loginParent(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required',
            'prenom' => 'required',
            'tel' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->route('connexionParent')
                ->withErrors($validator)
                ->withInput();
        }

        // Récupérez l'utilisateur en fonction des champs de connexion autres que le mot de passe
        $user = Parents::where('nom', $request->nom)
                       ->where('prenom', $request->prenom)
                       ->where('tel', $request->tel)
                       ->first();

        if ($user) {
            Auth::login($user); // Authentifiez l'utilisateur manuellement

            // Redirigez l'utilisateur vers la page d'accueil ou une autre page
            return redirect()->intended('/tableauParent');
        } else {
            // En cas d'échec de connexion, redirigez l'utilisateur vers la page de connexion avec un message d'erreur
            return redirect()->route('connexionParent')->with('error', 'Informations de connexion incorrectes.');
        }
    }

    public function showw(){
        // $user  = user::all();
        $user = Auth::user();
        return view('profil', ['singleUser'=> $user]);
    }

    public function register(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users|max:255',
            'password' => 'required|string|min:8|max:255',
        ]);

        User::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('connecter')->with('success', 'Votre compte a été créé avec succès. Connectez-vous maintenant.');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            // L'utilisateur est connecté
            return redirect()->intended('/tableauAdmin'); // Rediriger vers la page de tableau de bord
        }

        // L'authentification a échoué, rediriger avec un message d'erreur
        return redirect()->route('connecter')->with('error', 'Adresse email ou mot de passe incorrect.');
    }


}
