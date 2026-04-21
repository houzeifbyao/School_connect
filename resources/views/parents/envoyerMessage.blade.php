@extends('parents.dashboardParent')
@section('content')


<div class="section-block mb-5"></div>
<div class="dashboard-heading mb-5">
    <h3 class="fs-22 font-weight-semi-bold">Envoyer un Message</h3>
    {{--  <a type="button" style="margin-left: 80% ; margin-bottom:10%" class="mb-2 btn btn-success" href="{{Route('accueilMessage')}}" >Acceuil message</a>  --}}


    <form method="POST" action="{{Route('envoieMessageParent')}}"  style="margin-top:08%" >
        {{csrf_field()}}
        <div class="form-group">
            <label for="receiver_id">Sélectionner un administrateur :</label>
            <select name="receiver_id" id="receiver_id" class="form-control">
                @foreach($responsable as $responsable)
                <option value="{{ $responsable->id }}">{{ $responsable->poste }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label class="label-text">Message: </label>
            <textarea class="form-control form--control user-text-editor ps-3" name="message">
            </textarea>
        </div>

        <div class="course-submit-btn-box pb-4">
            <button class="btn theme-btn" type="submit">Envoyer</button>
        </div>
    </form>


</div>
@endsection
