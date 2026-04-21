@extends('admin.dashboardAdmin')
@section('content')


<div class="section-block mb-5"></div>
<div class="dashboard-heading mb-5">
    <h3 class="fs-22 font-weight-semi-bold">Ajout de responsable</h3>
    <a type="button" style="margin-left: 80% ; margin-bottom:10%" class="mb-2 btn btn-success" href="{{Route('listeResponsableAd')}}" >Liste des responsables</a>

    <form method="post" class="form-inline float-end mb-3">
        <div class="input-group">
            <input class="form-control form--control form--control-gray ps-3" type="text" name="search"
                placeholder="Search for anything" />
            <span class="la la-search search-icon input-group-text"></span>
        </div>
    </form>

    <form method="POST" action="{{Route('enregistrerResponsable')}}"  style="margin-top:08%" >
        {{csrf_field()}}
        <div class="card card-item">
            <div class="card-body">
                <div class="divider"><span></span></div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Nom du responsable</label>
                            <input class="form-control form--control ps-3" type="text" name="nom"
                                placeholder="entrez le nom du responsable" />
                        </div>
                    </div>
                    <!-- end col-lg-12 -->
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Prénom du responsable</label>
                            <input class="form-control form--control ps-3" type="text" name="prenom"
                                placeholder="Entrez le prenom du responsable" />
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Sexe</label>
                            <input class="form-control form--control ps-3" type="text" name="sexe"
                                placeholder="Entrez le sexe " />
                        </div>
                    </div>
                    <!-- end col-lg-12 -->
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Email</label>
                            <input class="form-control form--control tags-input" type="email" name="email"
                                placeholder="Entrez l'email" />
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Téléphone</label>
                            <input class="form-control form--control tags-input" type="text" name="telephone"
                                placeholder="Entrez le téléphone" />
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Poste</label>
                            <input class="form-control form--control tags-input" type="text" name="poste"
                                placeholder="Entrez le poste" />
                        </div>
                    </div>


                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Nom d'école</label>
                            <input class="form-control form--control ps-3" type="text" name="nomEcole"
                                placeholder="Entrez le nom de l'école" />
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
