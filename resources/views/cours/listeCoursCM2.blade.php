@extends('admin.dashboardAdmin')
@section('content')

<div class="section-block mb-5"></div>
<div class="dashboard-heading mb-5">
    <h3 class="fs-22 font-weight-semi-bold">Classe de CP1 : Liste des cours</h3>
    <a type="button" style="margin-left: 80% ; margin-bottom:10%" class="mb-2 btn btn-success" href="{{Route('listeCoursAd')}}" >Liste des classes</a>


    <div class="table-responsive mb-5" style="margin-top:08%">
        <table class="table generic-table">
            <thead>
                <tr>
                    <th scope="col">id</th>
                    <th scope="col">Libellé du cours</th>
                    <th scope="col">Nom de l'enseignant</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($cours as $cours)
                <tr>
                    <td>{{$cours->id}}</td>
                    <td>{{$cours->libelle}}</td>
                    <td>{{$cours->nomEnseignant}}</td>
                    <td>
                         <a href="{{ Route('editCP1',[$cours->id]) }}" class="btn btn-warning">Modifier</a>
                         <a href="{{ Route('supprimerCP1', [$cours->id]) }}" class="btn btn-danger">Supprimer</a>

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>


@endsection
