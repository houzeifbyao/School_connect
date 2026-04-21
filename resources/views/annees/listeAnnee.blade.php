@extends('admin.dashboardAdmin')
@section('content')


<div class="section-block mb-5"></div>
<div class="dashboard-heading mb-5">
    <h3 class="fs-22 font-weight-semi-bold">Liste des Années Scolaires</h3>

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
                    <th scope="col">Item</th>
                    <th scope="col">Amount</th>
                    <th scope="col">Date</th>
                    <th scope="col">Coupon Code</th>
                    <th scope="col">Quantity</th>
                    <th scope="col">Paid via</th>
                    <th scope="col">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th scope="row">
                        <ul class="generic-list-item">
                            <li>Introduction Web Design with HTML</li>
                        </ul>
                    </th>
                    <td>
                        <ul class="generic-list-item">
                            <li>$79.00</li>
                        </ul>
                    </td>
                    <td>
                        <ul class="generic-list-item">
                            <li>July 12, 2019</li>
                        </ul>
                    </td>
                    <td>
                        <ul class="generic-list-item">
                            <li>SNUGGLE323</li>
                        </ul>
                    </td>
                    <td>
                        <ul class="generic-list-item">
                            <li>1</li>
                        </ul>
                    </td>
                    <td>
                        <ul class="generic-list-item">
                            <li>PayPal</li>
                        </ul>
                    </td>
                    <td>
                        <ul class="generic-list-item">
                            <li>$79.00</li>
                        </ul>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <ul class="generic-list-item">
                            <li>Introduction Web Design with HTML</li>
                        </ul>
                    </th>
                    <td>
                        <ul class="generic-list-item">
                            <li>$79.00</li>
                        </ul>
                    </td>
                    <td>
                        <ul class="generic-list-item">
                            <li>July 12, 2019</li>
                        </ul>
                    </td>
                    <td>
                        <ul class="generic-list-item">
                            <li>SNUGGLE323</li>
                        </ul>
                    </td>
                    <td>
                        <ul class="generic-list-item">
                            <li>1</li>
                        </ul>
                    </td>
                    <td>
                        <ul class="generic-list-item">
                            <li>PayPal</li>
                        </ul>
                    </td>
                    <td>
                        <ul class="generic-list-item">
                            <li>$79.00</li>
                        </ul>
                    </td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>
                        <ul class="generic-list-item">
                            <li class="font-weight-semi-bold text-black fs-18">
                                Total:
                            </li>
                        </ul>
                    </td>
                    <td>
                        <ul class="generic-list-item">
                            <li class="font-weight-semi-bold text-black fs-18">
                                $158
                            </li>
                        </ul>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>
                        <ul class="generic-list-item">
                            <li class="font-weight-semi-bold text-black fs-18">
                                Total Paid:
                            </li>
                        </ul>
                    </td>
                    <td>
                        <ul class="generic-list-item">
                            <li class="font-weight-semi-bold text-black fs-18">
                                $158
                            </li>
                        </ul>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
