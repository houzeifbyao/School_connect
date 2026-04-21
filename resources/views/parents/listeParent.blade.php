@extends('parents.dashboardParent')
@section('content')


<div class="section-block mb-5"></div>
<div class="dashboard-heading mb-5">
    <h3 class="fs-22 font-weight-semi-bold">Liste des parents</h3>
    <a type="button" style="margin-left: 80% ; margin-bottom:10%" class="mb-2 btn btn-success" href="{{Route('ajoutParentAd')}}" >Ajout de parents</a>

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
                    <th scope="col">email</th>
                    <th scope="col">téléphone</th>
                    <th scope="col">nombre enfants</th>
                    <th scope="col">nom d'école</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($parents as $parents)
                <tr>
                    <td>{{$parents->nom}}</td>
                    <td>{{$parents->prenom}}</td>
                    <td>{{$parents->email}}</td>
                    <td>{{$parents->tel}}</td>
                    <td>{{$parents->nbEnfants}}</td>
                    <td>{{$parents->nomEcole}}</td>
                    <td>
                         <a href="{{ Route('editParent',[$parents->id]) }}" class="btn btn-warning">Modifier</a>
                         <a href="{{ Route('supprimerParent', [$parents->id]) }}" class="btn btn-danger">Supprimer</a>

                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>
@endsection
