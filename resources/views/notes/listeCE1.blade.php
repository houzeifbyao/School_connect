@extends('admin.dashboardAdmin')
@section('content')


<div class="section-block mb-5"></div>
<div class="dashboard-heading mb-5">
    <h3 class="fs-22 font-weight-semi-bold">Classe de CE1 : Liste des notes</h3>
    <a type="button" style="margin-left: 80% ; margin-bottom:10%" class="mb-2 btn btn-success" href="{{Route('listeNoteAd')}}" >Liste des classes</a>

    <div class="table-responsive mb-5" style="margin-top:08%">
        <table class="table generic-table">
            <thead>
                <tr>
                    <th scope="col">Nom et prenom</th>
                    <th scope="col">Evaluation</th>
                    <th scope="col">Dictée</th>
                    <th scope="col">Rédaction</th>
                    <th scope="col">Calcul mental</th>
                    <th scope="col">Problème</th>
                    <th scope="col">Edusivip</th>
                    <th scope="col">Histo-géo</th>
                    <th scope="col">ECM</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($note as $note)
                <tr>
                    <td>{{$note->nomPrenom}}</td>
                    <td>{{$note->evaluation}}</td>
                    <td>{{$note->dictee}}</td>
                    <td>{{$note->redaction}}</td>
                    <td>{{$note->calculMental}}</td>
                    <td>{{$note->probleme}}</td>
                    <td>{{$note->edusivip}}</td>
                    <td>{{$note->histogeo}}</td>
                    <td>{{$note->ecm}}</td>
                    <td>
                         <a href="{{ Route('editCE1',[$note->id]) }}" class="btn btn-warning">Modifier</a>
                         <a href="{{ Route('supprimerCE1', [$note->id]) }}" class="btn btn-danger">Supprimer</a>

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>





@endsection
