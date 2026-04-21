@extends('admin.dashboardAdmin')
@section('content')


<div class="section-block mb-5"></div>
<div class="dashboard-heading mb-5">
    <h3 class="fs-22 font-weight-semi-bold">Liste des responsables</h3>
    <a type="button" style="margin-left: 80% ; margin-bottom:10%" class="mb-2 btn btn-success" href="{{Route('ajoutResponsableAd')}}" >Ajout de responsable</a>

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
                    <th scope="col">email</th>
                    <th scope="col">Téléphone</th>
                    <th scope="col">Poste</th>
                    <th scope="col">nom d'école</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($responsable as $responsable)
                <tr>
                    <td>{{$responsable->nom}}</td>
                    <td>{{$responsable->prenom}}</td>
                    <td>{{$responsable->sexe}}</td>
                    <td>{{$responsable->email}}</td>
                    <td>{{$responsable->telephone}}</td>
                    <td>{{$responsable->poste}}</td>
                    <td>{{$responsable->nomEcole}}</td>
                    <td>
                         <a href="{{ Route('editResponsable',[$responsable->id]) }}" class="btn btn-warning">Modifier</a>
                         <a href="{{ Route('supprimerResponsable', [$responsable->id]) }}" class="btn btn-danger">Supprimer</a>

                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>


@endsection
