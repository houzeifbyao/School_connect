@extends('admin.dashboardAdmin')
@section('content')


<div class="section-block mb-5"></div>
<div class="dashboard-heading mb-5">
    <h3 class="fs-22 font-weight-semi-bold">Mon profil</h3>

    <div class="profile-detail mb-5" style="margin-top:06%">
        <ul class="generic-list-item generic-list-item-flash">
            <li>
                <span class="profile-name">Registration Date:</span><span class="profile-desc">Sat 20 Apr
                    2019, 03:50:30 AM</span>
            </li>
            <li>
                <span class="profile-name">First Name:</span><span class="profile-desc">{{ $singleUser->nom }}</span>
            </li>
            <li>
                <span class="profile-name">Last Name:</span><span class="profile-desc">Smith</span>
            </li>
            <li>
                <span class="profile-name">User Name:</span><span class="profile-desc">alex-admin</span>
            </li>
            <li>
                <span class="profile-name">Email:</span><span
                    class="profile-desc">alexsmith@gmail.com</span>
            </li>
            <li>
                <span class="profile-name">Phone Number:</span><span class="profile-desc">(91) 7547
                    622250</span>
            </li>
            <li>
                <span class="profile-name">Bio:</span>
                <span class="profile-desc">Hello! I am a Alex Smith, Washington area graphic designer
                    with over 6 years of graphic design experience. I specialize
                    in designing infographics, icons, brochures, and flyers.</span>
            </li>
        </ul>
    </div>


</div>
@endsection
