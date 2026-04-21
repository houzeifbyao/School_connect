@extends('admin.dashboardAdmin')
@section('content')


<div class="section-block mb-5"></div>
<div class="dashboard-heading mb-5">
    <h3 class="fs-22 font-weight-semi-bold">Liste des évènements</h3>
    <a type="button" style="margin-left: 80% ; margin-bottom:10%" class="mb-2 btn btn-success" href="{{Route('ajoutEvenementAd')}}" >Ajout d'évènement</a>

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
                    <th scope="col">Image</th>
                    <th scope="col">titre</th>
                    <th scope="col">Date</th>
                    <th scope="col">description</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                <tbody>
                    @foreach ($evenement as $evenement)
                    <tr>
                        <td class="table-plus">
                            <img src="{{ asset('/articlesImages/' . $evenement->image) }}" class="rounded-circle img-rounded" width="40" height="40" alt="">
                        </td>
                        <td>{{$evenement->titre}}</td>
                        <td>{{$evenement->date}}</td>
                        <td>{{$evenement->description}}</td>
                        <td>
                             <a href="{{ Route('editEvenement',[$evenement->id]) }}" class="btn btn-warning">Modifier</a>
                             <a href="{{ Route('supprimerEvenement', [$evenement->id]) }}" class="btn btn-danger">Supprimer</a>

                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </tbody>

        </table>
    </div>
</div>
@endsection
