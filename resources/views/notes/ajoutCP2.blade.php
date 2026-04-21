@extends('admin.dashboardAdmin')
@section('content')


<div class="section-block mb-5"></div>
<div class="dashboard-heading mb-5">
    <h3 class="fs-22 font-weight-semi-bold">Classe de CP2 : Ajout des notes</h3>
    <a type="button" style="margin-left: 80% ; margin-bottom:10%" class="mb-2 btn btn-success" href="{{Route('ajoutNoteAd')}}" >Liste des classes</a>

    <form method="POST" action="enregistrerCP2"  style="margin-top:08%" >
        {{csrf_field()}}
        <div class="card card-item">
            <div class="card-body">
                <div class="divider"><span></span></div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Nom et prénom</label>
                            <input class="form-control form--control ps-3" type="text" name="nomPrenom"
                                placeholder="entrez le nom et prenom de l'elève " />
                        </div>
                    </div>
                    <!-- end col-lg-12 -->

                    <!-- end col-lg-12 -->
                    <div class="col-lg-6">
                        <label class="label-text">Evaluation</label>
                        <select class="form-select mb-3" name="evaluation"  aria-label="Default select example">
                            <option value="Entrez le sexe">Entrez le type d'évaluation</option>
                            <option value="1er timestre">1er timestre</option>
                            <option value="2e trimestre">2e trimestre</option>
                            <option value="3e trimestre">3e trimestre</option>
                        </select>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">dictee</label>
                            <input class="form-control form--control ps-3" type="text" name="dictee"
                                placeholder="Entrez la note" />
                        </div>
                    </div>
                    <!-- end col-lg-12 -->
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Rédaction</label>
                            <input class="form-control form--control tags-input" type="text" name="redaction"
                                placeholder="Entrez la note" />
                        </div>
                    </div>
                    <!-- end col-lg-12 -->
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Calcul mental</label>
                            <input class="form-control form--control ps-3" type="text" name="calculMental"
                                placeholder="Entrez la note" />
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Problème</label>
                            <input class="form-control form--control ps-3" type="text" name="probleme"
                                placeholder="Entrez la note" />
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Edusivip</label>
                            <input class="form-control form--control ps-3" type="text" name="edusivip"
                                placeholder="Entrez la note" />
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Histo-Géo</label>
                            <input class="form-control form--control ps-3" type="text" name="histogeo"
                                placeholder="Entrez la note" />
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">ECM</label>
                            <input class="form-control form--control ps-3" type="text" name="ecm"
                                placeholder="Entrez la note" />
                        </div>
                    </div>



                </div>
            </div>
            <!-- end card-body -->
        </div>
        <div class="course-submit-btn-box pb-4">
            <button class="btn btn-primary" type="submit">Enregistrer</button>
        </div>
    </form>


</div>





@endsection
