@extends('admin.dashboardAdmin')
@section('content')


<div class="section-block mb-5"></div>
<div class="dashboard-heading mb-5">
    <h3 class="fs-22 font-weight-semi-bold">Publier un évènement</h3>
    <a type="button" style="margin-left: 80% ; margin-bottom:10%" class="mb-2 btn btn-success" href="{{Route('accueilMessage')}}" >Acceuil message</a>


    <form method="POST" action="{{Route('sendMessageEvenement')}}"  style="margin-top:08%" >
        {{csrf_field()}}
        <div class="form-group">
            <label for="evenement_id">Sélectionnez un événement :</label>
            <select name="evenement_id" id="evenement_id" class="form-control">
                @foreach($evenement as $evenement)
                    <option value="{{ $evenement->id }}">{{ $evenement->titre }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="parent_id">Sélectionnez les parents :</label>
            <select name="parents_id[]" id="parents_id" class="form-control" multiple>
                @foreach($parents as $parents)
                    <option value="{{ $parents->id }}">{{ $parents->nom }}</option>
                @endforeach
            </select>
        </div>

        <div class="course-submit-btn-box pb-4">
            <button class="btn theme-btn" type="submit">Envoyer</button>
        </div>
    </form>


</div>
@endsection
