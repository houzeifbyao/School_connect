@extends('parents.dashboardParent')
@section('content')


<div class="section-block mb-5"></div>
<div class="dashboard-heading mb-5">
    <h3 class="fs-22 font-weight-semi-bold">Liste des Elèves</h3>
    <a type="button" style="margin-left: 80% ; margin-bottom:10%" class="mb-2 btn btn-success" href="{{Route('ajoutEleveAd')}}" >Ajout d'élève</a>

    <form method="post" class="form-inline float-end mb-3">
        <div class="input-group">
            <input class="form-control form--control form--control-gray ps-3" type="text" name="search"
                placeholder="Search for anything" />
            <span class="la la-search search-icon input-group-text"></span>
        </div>
    </form>

    <div class="table-responsive mb-5" style="margin-top:08%">
        <table class="table generic-table">
            <thead>
                <tr>
                    <th scope="col">nom</th>
                    <th scope="col">prenom</th>
                    <th scope="col">sexe</th>
                    <th scope="col">lieu de naissance</th>
                    <th scope="col">date de naissance</th>
                    <th scope="col">classe</th>
                    <th scope="col">numéro du parents</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($eleve as $eleves)
                <tr>
                    <td>{{$eleves->nom}}</td>
                    <td>{{$eleves->prenom}}</td>
                    <td>{{$eleves->sexe}}</td>
                    <td>{{$eleves->lieuNais}}</td>
                    <td>{{$eleves->dateNais}}</td>
                    <td>{{$eleves->classe}}</td>
                    <td>{{$eleves->numParent}}</td>
                    <td>
                         <a href="{{ Route('editEleve',[$eleves->id]) }}" class="btn btn-warning">Modifier</a>
                         <a href="{{ Route('supprimerEleve', [$eleves->id]) }}" class="btn btn-danger">Supprimer</a>

                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>

@endsection
