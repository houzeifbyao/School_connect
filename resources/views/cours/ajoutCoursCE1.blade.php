@extends('admin.dashboardAdmin')
@section('content')


<div class="section-block mb-5"></div>
<div class="dashboard-heading mb-5">
    <h3 class="fs-22 font-weight-semi-bold">Classe de CE1 : Ajout des cours</h3>
    <a type="button" style="margin-left: 80% ; margin-bottom:10%" class="mb-2 btn btn-success" href="{{Route('ajoutCoursAd')}}" >Liste des cours</a>

    <form method="POST" action="enregistrerCoursCE1"  style="margin-top:08%" >
        {{csrf_field()}}
        <div class="card card-item">
            <div class="card-body">
                <div class="divider"><span></span></div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Libellé du cours</label>
                            <input class="form-control form--control ps-3" type="text" name="libelle"
                                placeholder="entrez le libellé du cours " />
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Nom de l'enseignant</label>
                            <input class="form-control form--control ps-3" type="text" name="nomEnseignant"
                                placeholder="Entrez le nom de l'enseignant" />
                        </div>
                    </div>
                    
                </div>
            </div>
            <!-- end card-body -->
        </div>
        <div class="course-submit-btn-box pb-4">
            <button class="btn btn-primary" type="submit">Enregistrer</button>
        </div>
    </form>

</div>





@endsection
