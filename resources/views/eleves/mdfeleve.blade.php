@extends('admin.dashboardAdmin')
@section('content')


<div class="section-block mb-5"></div>
<div class="dashboard-heading mb-5">
    <h3 class="fs-22 font-weight-semi-bold">Ajout d'élève</h3>
    <a type="button" style="margin-left: 80% ; margin-bottom:10%" class="mb-2 btn btn-success" href="{{Route('listeEleveAd')}}" >Liste des élèves</a>

    <form method="post" class="form-inline float-end mb-3">
        <div class="input-group">
            <input class="form-control form--control form--control-gray ps-3" type="text" name="search"
                placeholder="Search for anything" />
            <span class="la la-search search-icon input-group-text"></span>
        </div>
    </form>

    <form method="PUT" action="{{Route('updateEleve',[$eleve->id])}}"  style="margin-top:08%" >
        {{csrf_field()}}
        <div class="card card-item">
            <div class="card-body">
                <div class="divider"><span></span></div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Nom de l'élève</label>
                            <input class="form-control form--control ps-3" type="text" name="nom"
                                placeholder="entrez le nom de l'elève " value="{{$eleve->nom}}" />
                        </div>
                    </div>
                    <!-- end col-lg-12 -->
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Prénom de l'élève</label>
                            <input class="form-control form--control ps-3" type="text" name="prenom"
                                placeholder="Entrez le prenom de l'élève" value="{{$eleve->prenom}}" />
                        </div>
                    </div>
                    <!-- end col-lg-12 -->
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Sexe</label>
                            <input class="form-control form--control ps-3" type="text" name="sexe"
                                placeholder="Entrez le sexe" value="{{$eleve->sexe}}" />
                        </div>
                    </div>
                    <!-- end col-lg-12 -->
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Lieu de naissance</label>
                            <input class="form-control form--control tags-input" type="text" name="lieuNais"
                                placeholder="Entrez le lieu de naissance" value="{{$eleve->lieuNais}}" />
                        </div>
                    </div>
                    <!-- end col-lg-12 -->
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Date de naissance</label>
                            <input class="form-control form--control ps-3" type="date" name="dateNais"
                                placeholder="Entrez la date de naissance" value="{{$eleve->dateNais}}" />
                        </div>
                    </div>
                    <!-- end col-lg-12 -->
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Classe de l'élève</label>
                            <input class="form-control form--control ps-3" type="text" name="classe"
                                placeholder="Entrez la classe" value="{{$eleve->classe}}" />
                        </div>

                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Numéro du parents</label>
                            <input class="form-control form--control ps-3" type="text" name="numParent"
                                placeholder="Entrez le numéro du parents" value="{{$eleve->numParent}}" />
                        </div>
                    </div>

                </div>
            </div>
            <!-- end card-body -->
        </div>
        <div class="course-submit-btn-box pb-4">
            <button class="btn theme-btn" type="submit">Submit Course</button>
        </div>
    </form>


</div>
@endsection
