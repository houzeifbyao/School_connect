@extends('admin.dashboardAdmin')
@section('content')


<div class="section-block mb-5"></div>
<div class="dashboard-heading mb-5">
    <h3 class="fs-22 font-weight-semi-bold">Réception des messages</h3>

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
                    {{--  <th scope="col">Profil</th>  --}}
                    <th scope="col">Nom et prénom</th>
                    <th scope="col">Message</th>
                    <th scope="col">Date</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                <tbody>
                    @forelse($messages as $message)
                    <tr>
                        <td>{{ $message->sender->nom}}</td>
                        <td>{{ $message->message }}</td>
                        <td>{{ $message->created_at->format('d-m-Y H:i') }}</td>
                        {{--  <td>
                            <ul class="list-inline hstack gap-2 mb-0">
                                <li class="list-inline-item">
                                    <button type="button" class="btn view-message-btn">
                                        <i class="ri-eye-fill text-primary fs-18"></i>
                                    </button>
                                </li>
                                <li class="list-inline-item">
                                    <form action="{{ route('deleteMessage', $message->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce message ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn remove-item-btn"><i class="ri-delete-bin-5-fill text-danger fs-18"></i></button>
                                    </form>
                                </li>
                            </ul>
                        </td>  --}}
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">Aucun message trouvé.</td>
                    </tr>

                    @endforelse
                </tbody>
            </tbody>

        </table>
    </div>
</div>
@endsection
