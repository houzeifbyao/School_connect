<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\layoutController;
use App\Http\Controllers\eleveController;
use App\Http\Controllers\enseignantController;
use App\Http\Controllers\noteController;
use App\Http\Controllers\parentController;
use App\Http\Controllers\responsableController;
use App\Http\Controllers\coursController;
use App\Http\Controllers\bulletinController;
use App\Http\Controllers\evenementController;
use App\Http\Controllers\reunionController;
use App\Http\Controllers\ecoleController;
use App\Http\Controllers\messageController;
use App\Http\Controllers\anneeController;
use App\Http\Controllers\evaluationController;
use App\Http\Controllers\CP1Controller;
use App\Http\Controllers\CP2Controller;
use App\Http\Controllers\CE1Controller;
use App\Http\Controllers\CE2Controller;
use App\Http\Controllers\CM1Controller;
use App\Http\Controllers\CM2Controller;
use App\Http\Controllers\Mail;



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
    return view('home');
});
Route::get('/home', [layoutController::class, 'pageacceuil'])->name('home');



// Route::post('/testmail', function () {
//     Mail::raw('Test mail', function ($message) {
//         $message->to('houzeifbyao@gmail.com')->subject('Test mail');
//     });
// });


/*-------------------------------------ADMIN---------------------------------------*/
Route::get('/dashboardAdmin', [layoutController::class, 'tableaubordAdmin'])->name('dashboardAdmin');
Route::get('/tableauAdmin', [layoutController::class, 'tableauAdmin'])->name('tableauAdmin');
Route::get('/profilAd', [layoutController::class, 'profilAdmin'])->name('profilAd');
Route::get('/profil', [AuthController::class, 'show'])->name('profil');
Route::get('/connecter', [AuthController::class, 'connecter'])->name('connecter');
Route::get('/inscrire', [AuthController::class, 'inscrire'])->name('inscrire');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/register', [AuthController::class, 'register'])->name('register');


/*-------------------------------------ELEVES---------------------------------------*/
/*Route::get('/ajoutEleveAd', [eleveController::class, 'AjoutEleveAdmin'])->name('ajoutEleveAd');
Route::get('/listeEleveAd', [eleveController::class, 'ListeEleveAdmin'])->name('listeEleveAd');
Route::post('/enregistrerEleve', [eleveController::class, 'store'])->name('enregistrerEleve');
Route::get('/supprimerEleve\{id}', [eleveController::class, 'supprimer'])->name('supprimerEleve');
Route::get('/editEleve\{id}', [eleveController::class, 'edit'])->name('editEleve');
Route::get('/updateEleve\{id}', [eleveController::class, 'update'])->name('updateEleve');
*/
/*-------------------------------------COURS---------------------------------------*/
Route::get('/ajoutCoursAd', [coursController::class, 'AjoutCoursAdmin'])->name('ajoutCoursAd');
Route::get('/listeCoursAd', [coursController::class, 'ListeCoursAdmin'])->name('listeCoursAd');
Route::get('/listeCoursPa', [coursController::class, 'ListeCoursParent'])->name('listeCoursPa');
Route::get('/ajoutCoursCP1', [CP1Controller::class, 'AjoutCoursCP1'])->name('ajoutCoursCP1');
Route::get('/ajoutCoursCP2', [CP2Controller::class, 'AjoutCoursCP2'])->name('ajoutCoursCP2');
Route::get('/ajoutCoursCE1', [CE1Controller::class, 'AjoutCoursCE1'])->name('ajoutCoursCE1');
Route::get('/ajoutCoursCE2', [CE2Controller::class, 'AjoutCoursCE2'])->name('ajoutCoursCE2');
Route::get('/ajoutCoursCM1', [CM1Controller::class, 'AjoutCoursCM1'])->name('ajoutCoursCM1');
Route::get('/ajoutCoursCM2', [CM2Controller::class, 'AjoutCoursCM2'])->name('ajoutCoursCM2');
Route::get('/listeCoursCP1', [CP1Controller::class, 'ListeCoursCP1'])->name('listeCoursCP1');
Route::get('/listeCoursCP2', [CP2Controller::class, 'ListeCoursCP2'])->name('listeCoursCP2');
Route::get('/listeCoursCE1', [CE1Controller::class, 'ListeCoursCE1'])->name('listeCoursCE1');
Route::get('/listeCoursCE2', [CE2Controller::class, 'ListeCoursCE2'])->name('listeCoursCE2');
Route::get('/listeCoursCM1', [CM1Controller::class, 'ListeCoursCM1'])->name('listeCoursCM1');
Route::get('/listeCoursCM2', [CM2Controller::class, 'ListeCoursCM2'])->name('listeCoursCM2');


/*-------------------------------------NOTES---------------------------------------*/
Route::get('/ajoutNoteAd', [noteController::class, 'AjoutNoteAdmin'])->name('ajoutNoteAd');
Route::get('/listeNoteAd', [noteController::class, 'ListeNoteAdmin'])->name('listeNoteAd');
Route::get('/listeNotePa', [noteController::class, 'ListeNoteParent'])->name('listeNotePa');
/*-------------------------------------BULLETINS---------------------------------------*/
Route::get('/ajoutBulletinAd', [bulletinController::class, 'AjoutBulletinAdmin'])->name('ajoutBulletinAd');
Route::get('/listeBulletinAd', [bulletinController::class, 'ListeBulletinAdmin'])->name('listeBulletinAd');

/*-------------------------------------EVENEMENTS---------------------------------------*/
Route::get('/ajoutEvenementAd', [evenementController::class, 'AjoutEvenementAdmin'])->name('ajoutEvenementAd');
Route::post('/enregistrerEvenement', [evenementController::class, 'store'])->name('enregistrerEvenement');
Route::get('/listeEvenement', [evenementController::class, 'ListeEvenement'])->name('listeEvenement');
Route::get('/supprimerEvenement\{id}', [evenementController::class, 'supprimer'])->name('supprimerEvenement');
Route::get('/editEvenement\{id}', [evenementController::class, 'edit'])->name('editEvenement');
Route::get('/updateEvenement\{id}', [evenementController::class, 'update'])->name('updateEvenement');

/*-------------------------------------EVALUATIONS---------------------------------------*/
Route::get('/ajoutEvaluationAd', [evaluationController::class, 'AjoutEvaluationAdmin'])->name('ajoutEvaluationAd');
Route::get('/listeEvaluationAd', [evaluationController::class, 'ListeEvaluationAdmin'])->name('listeEvaluationAd');

/*-------------------------------------MESSAGES---------------------------------------*/
Route::get('/accueilMessage', [messageController::class, 'AccueilMessage'])->name('accueilMessage');
Route::get('/ajoutMessageAd', [messageController::class, 'AjoutMessageAdmin'])->name('ajoutMessageAd');
Route::get('/listeMessageAd', [messageController::class, 'index'])->name('listeMessageAd');
Route::get('/ajoutEvenementPub', [messageController::class, 'PublierEvenement'])->name('ajoutEvenementPub');
Route::get('/evenementAfficher', [messageController::class, 'index'])->name('evenementAfficher');
Route::post('/sendMessageEvenement', [messageController::class, 'sendMessages'])->name('sendMessageEvenement');
Route::post('/envoieMessageParent', [messageController::class, 'store'])->name('envoieMessageParent');
Route::get('/pageMessageParent', [messageController::class, 'EnvoyerMessage'])->name('pageMessageParent');

/*-------------------------------------REUNION---------------------------------------*/
Route::get('/ajoutReunionAd', [reunionController::class, 'AjoutReunionAdmin'])->name('ajoutReunionAd');
Route::get('/listeReunionAd', [reunionController::class, 'ListeReunionAdmin'])->name('listeReunionAd');

/*-------------------------------------ENSEIGNANTS---------------------------------------*/
Route::get('/ajoutEnseignantAd', [enseignantController::class, 'AjoutEnseignantAdmin'])->name('ajoutEnseignantAd');
Route::post('/enregistrerEnseignant', [enseignantController::class, 'store'])->name('enregistrerEnseignant');
Route::get('/listeEnseignantAd', [enseignantController::class, 'ListeEnseignantAdmin'])->name('listeEnseignantAd');
Route::get('/supprimerEnseignant\{id}', [enseignantController::class, 'supprimer'])->name('supprimerEnseignant');
Route::get('/editEnseignant\{id}', [enseignantController::class, 'edit'])->name('editEnseignant');
Route::get('/updateEnseignant\{id}', [enseignantController::class, 'update'])->name('updateEnseignant');

/*-------------------------------------RESPONSABLES---------------------------------------*/
Route::get('/ajoutResponsableAd', [responsableController::class, 'AjoutResponsableAdmin'])->name('ajoutResponsableAd');
Route::get('/listeResponsableAd', [responsableController::class, 'ListeResponsableAdmin'])->name('listeResponsableAd');
Route::post('/enregistrerResponsable', [responsableController::class, 'store'])->name('enregistrerResponsable');
Route::get('/listeResponsableAd', [responsableController::class, 'ListeResponsableAdmin'])->name('listeResponsableAd');
Route::get('/supprimerResponsable\{id}', [responsableController::class, 'supprimer'])->name('supprimerResponsable');
Route::get('/editResponsable\{id}', [responsableController::class, 'edit'])->name('editResponsable');


/*-------------------------------------PARENTS---------------------------------------*/
Route::get('/ajoutParentAd', [parentController::class, 'AjoutParentAdmin'])->name('ajoutParentAd');
Route::get('/listeParentAd', [parentController::class, 'ListeParentAdmin'])->name('listeParentAd');
Route::post('/enregistrerParent', [parentController::class, 'store'])->name('enregistrerParent');
Route::get('/supprimerParent\{id}', [parentController::class, 'supprimer'])->name('supprimerParent');
Route::get('/editParent\{id}', [parentController::class, 'edit'])->name('editParent');
Route::get('/updateParent\{id}', [parentController::class, 'update'])->name('updateParent');
Route::get('/inscriptionParent', [parentController::class, 'InscriptionParent'])->name('inscriptionParent');
Route::get('/connexionParent', [parentController::class, 'ConnexionParent'])->name('connexionParent');
Route::post('/registerParent', [AuthController::class, 'registerParent'])->name('registerParent');
Route::post('/loginParent', [AuthController::class, 'loginParent'])->name('loginParent');
Route::get('/dashboardParent', [parentController::class, 'tableaubordParent'])->name('dashboardParent');
Route::get('/tableauParent', [parentController::class, 'tableauParent'])->name('tableauParent');

/*-------------------------------------ECOLE---------------------------------------*/
Route::get('/ajoutEcoleAd', [ecoleController::class, 'AjoutEcoleAdmin'])->name('ajoutEcoleAd');
Route::get('/listeEcoleAd', [ecoleController::class, 'ListeEcoleAdmin'])->name('listeEcoleAd');

/*-------------------------------------ANNEESCOLAIRE---------------------------------------*/
Route::get('/ajoutAnneeScolaireAd', [anneeController::class, 'AjoutAnneeScolaireAdmin'])->name('ajoutAnneeScolaireAd');
Route::get('/listeAnneeScolaireAd', [anneeController::class, 'ListeAnneeScolaireAdmin'])->name('listeAnneeScolaireAd');

/*-------------------------------------ClasseCP1---------------------------------------*/
Route::get('/ajoutCP1', [CP1Controller::class, 'classeCP1ajout'])->name('ajoutCP1');
Route::get('/listeCP1', [CP1Controller::class, 'classeCP1liste'])->name('listeCP1');
Route::post('/enregistrerCP1', [CP1Controller::class, 'store'])->name('enregistrerCP1');
Route::post('/enregistrerCoursCP1', [CP1Controller::class, 'storeCoursCP1'])->name('enregistrerCoursCP1');
Route::get('/supprimerCP1\{id}', [CP1Controller::class, 'supprimer'])->name('supprimerCP1');
Route::get('/editCP1\{id}', [CP1Controller::class, 'edit'])->name('editCP1');

/*-------------------------------------ClasseCP2---------------------------------------*/
Route::get('/ajoutCP2', [CP2Controller::class, 'classeCP2ajout'])->name('ajoutCP2');
Route::get('/listeCP2', [CP2Controller::class, 'classeCP2liste'])->name('listeCP2');
Route::post('/enregistrerCP2', [CP2Controller::class, 'store'])->name('enregistrerCP2');
Route::post('/enregistrerCoursCP2', [CP2Controller::class, 'storeCoursCP2'])->name('enregistrerCoursCP2');
Route::get('/supprimerCP2\{id}', [CP2Controller::class, 'supprimer'])->name('supprimerCP2');
Route::get('/editCP2\{id}', [CP2Controller::class, 'edit'])->name('editCP2');

/*-------------------------------------ClasseCE1---------------------------------------*/
Route::get('/ajoutCE1', [CE1Controller::class, 'classeCE1ajout'])->name('ajoutCE1');
Route::get('/listeCE1', [CE1Controller::class, 'classeCE1liste'])->name('listeCE1');
Route::post('/enregistrerCE1', [CE1Controller::class, 'store'])->name('enregistrerCE1');
Route::post('/enregistrerCoursCE1', [CE1Controller::class, 'storeCoursCE1'])->name('enregistrerCoursCE1');
Route::get('/supprimerCE1\{id}', [CE1Controller::class, 'supprimer'])->name('supprimerCE1');
Route::get('/editCE1\{id}', [CE1Controller::class, 'edit'])->name('editCE1');

/*-------------------------------------ClasseCE2---------------------------------------*/
Route::get('/ajoutCE2', [CE2Controller::class, 'classeCE2ajout'])->name('ajoutCE2');
Route::get('/listeCE2', [CE2Controller::class, 'classeCE2liste'])->name('listeCE2');
Route::post('/enregistrerCE2', [CE2Controller::class, 'store'])->name('enregistrerCE2');
Route::post('/enregistrerCoursCE2', [CE2Controller::class, 'storeCoursCE2'])->name('enregistrerCoursCE2');
Route::get('/supprimerCE2\{id}', [CE2Controller::class, 'supprimer'])->name('supprimerCE2');
Route::get('/editCE2\{id}', [CE2Controller::class, 'edit'])->name('editCE2');

/*-------------------------------------ClasseCM1---------------------------------------*/
Route::get('/ajoutCM1', [CM1Controller::class, 'classeCM1ajout'])->name('ajoutCM1');
Route::get('/listeCM1', [CM1Controller::class, 'classeCM1liste'])->name('listeCM1');
Route::post('/enregistrerCM1', [CM1Controller::class, 'store'])->name('enregistrerCM1');
Route::post('/enregistrerCoursCM1', [CM1Controller::class, 'storeCoursCM1'])->name('enregistrerCoursCM1');
Route::get('/supprimerCM1\{id}', [CM1Controller::class, 'supprimer'])->name('supprimerCM1');
Route::get('/editCM1\{id}', [CM1Controller::class, 'edit'])->name('editCM1');

/*-------------------------------------ClasseCM2---------------------------------------*/
Route::get('/ajoutCM2', [CM2Controller::class, 'classeCM2ajout'])->name('ajoutCM2');
Route::get('/listeCM2', [CM2Controller::class, 'classeCM2liste'])->name('listeCM2');
Route::post('/enregistrerCM2', [CM2Controller::class, 'store'])->name('enregistrerCM2');
Route::post('/enregistrerCoursCM2', [CM2Controller::class, 'storeCoursCM2'])->name('enregistrerCoursCM2');
Route::get('/supprimerCM2\{id}', [CM2Controller::class, 'supprimer'])->name('supprimerCM2');
Route::get('/editCM2\{id}', [CM2Controller::class, 'edit'])->name('editCM2');

