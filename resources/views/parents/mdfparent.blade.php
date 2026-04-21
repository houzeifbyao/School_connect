@extends('parents.dashboardParent')
@section('content')


<div class="section-block mb-5"></div>
<div class="dashboard-heading mb-5">
    <h3 class="fs-22 font-weight-semi-bold">Ajout de parents</h3>
    <a type="button" style="margin-left: 80% ; margin-bottom:10%" class="mb-2 btn btn-success" href="{{Route('listeParentAd')}}" >Liste des parents</a>

    <form method="post" class="form-inline float-end mb-3" >
        <div class="input-group">
            <input class="form-control form--control form--control-gray ps-3" type="text" name="search"
                placeholder="Search for anything" />
            <span class="la la-search search-icon input-group-text"></span>
        </div>
    </form>

    <form method="PUT" action="{{Route('updateParent',[$Parents->id])}}"  style="margin-top:08%" >
        {{csrf_field()}}
        <div class="card card-item">
            <div class="card-body">
                <div class="divider"><span></span></div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Nom du parent</label>
                            <input class="form-control form--control ps-3" type="text" name="nom"
                                placeholder="entrez le nom du parent " value="{{$Parents->nom}}" />
                        </div>
                    </div>
                    <!-- end col-lg-12 -->
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Prénom du parent</label>
                            <input class="form-control form--control ps-3" type="text" name="prenom"
                                placeholder="Entrez le prenom du parent" value="{{$Parents->prenom}}" />
                        </div>
                    </div>
                    <!-- end col-lg-12 -->
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Email du parent</label>
                            <input class="form-control form--control ps-3" type="email" name="email"
                                placeholder="Entrez l'email du parent" value="{{$Parents->email}}" />
                        </div>
                    </div>
                    <!-- end col-lg-12 -->
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Numéro de téléphone du parent</label>
                            <input class="form-control form--control tags-input" type="text" name="tel"
                                placeholder="Entrez le numéro de téléphone" value="{{$Parents->tel}}" />
                        </div>
                    </div>
                    <!-- end col-lg-12 -->
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Nombre d'enfants</label>
                            <input class="form-control form--control ps-3" type="number" name="nbEnfants"
                                placeholder="Entrez le nombre d'enfant" value="{{$Parents->nbEnfants}}" />
                        </div>
                    </div>
                    <!-- end col-lg-12 -->
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Nom d'école</label>
                            <input class="form-control form--control ps-3" type="text" name="nomEcole"
                                placeholder="Entrez le nom d'école" value="{{$Parents->nomEcole}}" />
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
