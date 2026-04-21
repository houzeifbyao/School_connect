@extends('parents.dashboardParent')
@section('content')


<div class="section-block mb-5"></div>
<div class="dashboard-heading mb-5">
    <h3 class="fs-22 font-weight-semi-bold">Affichage des notes</h3>

    <div class="row" style="margin-top:06%">
        <div class="col-md-4 d-flex grid-margin stretch-card">
          <div class="card" style="border-radius: 25px">
            <div class="card-body" style="background-color: #0bb703; border-radius: 25px">
              <div class="d-flex flex-wrap justify-content-between">
                <h4 class="card-title mb-3 text-white"  >Classe de CP1</h4>
              </div>
              <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="{{Route('listeCP1')}}">Afficher la classe</a>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-4 d-flex grid-margin stretch-card">
          <div class="card" style="border-radius: 25px">
            <div class="card-body" style="background-color:#ff8800; border-radius: 25px">
              <div class="d-flex flex-wrap justify-content-between">
                <h4 class="card-title mb-3  text-white">Classe de CP2</h4>
              </div>
              <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="{{Route('listeCP2')}}">Afficher la classe</a>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-4 d-flex grid-margin stretch-card">
          <div class="card" style="border-radius: 25px">
            <div class="card-body" style="background-color:#f50057; border-radius: 25px">
              <div class="d-flex flex-wrap justify-content-between">
                <h4 class="card-title mb-3  text-white ">Classe de CE1</h4>
              </div>
              <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="{{Route('listeCE1')}}">Afficher la classe</a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row" style="margin-top:03%">
        <div class="col-md-4 d-flex grid-margin stretch-card">
          <div class="card" style="border-radius: 25px">
            <div class="card-body" style="background-color: blue; border-radius: 25px">
              <div class="d-flex flex-wrap justify-content-between">
                <h4 class="card-title mb-3 text-white " >Classe de CE2</h4>
              </div>
              <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="{{Route('listeCE2')}}">Afficher la classe</a>
              </div>
            </div>
          </div>
        </div>
      <div class="col-md-4 d-flex grid-margin stretch-card">
          <div class="card" style="border-radius: 25px">
            <div class="card-body" style="background-color:#f31807; border-radius: 25px">
              <div class="d-flex flex-wrap justify-content-between">
                <h4 class="card-title mb-3 text-white"  >Classe de CM1</h4>
              </div>
              <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="{{Route('listeCM1')}}">Afficher la classe</a>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-4 d-flex grid-margin stretch-card">
          <div class="card" style="border-radius: 25px">
            <div class="card-body" style="background-color:#009688; border-radius: 25px">
              <div class="d-flex flex-wrap justify-content-between">
                <h4 class="card-title mb-3 text-white"  >Classe de CM2</h4>
              </div>
              <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="{{Route('listeCM2')}}">Afficher la classe</a>
              </div>
            </div>
          </div>
        </div>
      </div>

</div>
@endsection
