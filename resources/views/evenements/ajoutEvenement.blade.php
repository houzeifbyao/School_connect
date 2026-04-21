@extends('admin.dashboardAdmin')
@section('content')


<div class="section-block mb-5"></div>
<div class="dashboard-heading mb-5">
    <h3 class="fs-22 font-weight-semi-bold">Ajout d'évènement</h3>
    <a type="button" style="margin-left: 80% ; margin-bottom:10%" class="mb-2 btn btn-success" href="{{Route('listeEvenement')}}" >Liste des évènements</a>


    <form method="POST" action="{{Route('enregistrerEvenement')}}"  style="margin-top:08%" >
        {{csrf_field()}}
        <div class="card card-item">
            <div class="card-body">
                <div class="divider"><span></span></div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Choisir une affiche d'évènement</label>
                            <input class="form-control form--control tags-input" type="file" name="image"
                                placeholder="Choisissez l'image" />
                        </div>
                    </div>
                    <!-- end col-lg-12 -->
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Titre de l'évènement</label>
                            <input class="form-control form--control tags-input" type="text" name="titre"
                                placeholder="Entrez le titre de l'évènement" />
                        </div>
                    </div>
                    <!-- end col-lg-12 -->
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Date de l'évènement</label>
                            <input class="form-control form--control ps-3" type="date" name="date"
                                placeholder="Entrez la date" />
                        </div>
                    </div>
                    <!-- end col-lg-12 -->
                    <div class="col-lg-12">
                        <div class="form-group">
                            <label class="label-text">Description</label>
                            <textarea class="form-control form--control user-text-editor ps-3" name="description">
                                 
                            </textarea>
                        </div>
                    </div>

                </div>
            </div>
            <!-- end card-body -->
        </div>
        <div class="course-submit-btn-box pb-4">
            <button class="btn theme-btn" type="submit">Envoyer</button>
        </div>
    </form>


</div>
@endsection
