@extends('backend.layouts.backend-master')
@section('title', 'admin dashboard')
@section('content')
    <section class="section">
        <div class="section-header">
            <h1>Dashboard</h1>
        </div>

        <!-- earning -->
        <div class="row">
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-info">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Today Total Earnings</h4>
                        </div>
                        <div class="card-body">
                            {{ currencyPosition($thisweeksales) }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>This Week Total Earnings</h4>
                        </div>
                        <div class="card-body">
                            {{ currencyPosition($monthsales) }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-success">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>This Year Total Earnings</h4>
                        </div>
                        <div class="card-body">
                            {{ currencyPosition($yearsales) }}
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- earning end -->

        <!-- Today order -->
        <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary">
                        <i class="fas fa-sort-amount-down"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Today Total Orders</h4>
                        </div>
                        <div class="card-body">
                            {{ $todayorders }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-warning">
                        <i class="fas fa-sort-amount-down"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Today Pending Order</h4>
                        </div>
                        <div class="card-body">
                            {{ $todaypendingorder }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-success">
                        <i class="fas fa-sort-amount-down"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Today Complete Order</h4>
                        </div>
                        <div class="card-body">
                            {{ $todaycompleteorder }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-danger">
                        <i class="fas fa-sort-amount-down"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Today Cancel Order</h4>
                        </div>
                        <div class="card-body">
                            {{ $todaycancelorder }}
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- Today order end-->

        <!-- This week order -->
        <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary">
                        <i class="fas fa-sort-amount-down"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Week Total Orders</h4>
                        </div>
                        <div class="card-body">
                            {{ $thisweekorders }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-warning">
                        <i class="fas fa-sort-amount-down"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Week Pending Order</h4>
                        </div>
                        <div class="card-body">
                            {{ $thisweekpendingorder }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-success">
                        <i class="fas fa-sort-amount-down"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Week Complete Order</h4>
                        </div>
                        <div class="card-body">
                            {{ $thisweekcompleteorder }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-danger">
                        <i class="fas fa-sort-amount-down"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Week Cancel Order</h4>
                        </div>
                        <div class="card-body">
                            {{ $thisweekcancelorder }}
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- This week order end -->

        <!-- This month order -->
        <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary">
                        <i class="fas fa-sort-amount-down"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Month Total Orders</h4>
                        </div>
                        <div class="card-body">
                            {{ $monthorders }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-warning">
                        <i class="fas fa-sort-amount-down"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Month Pending Order</h4>
                        </div>
                        <div class="card-body">
                            {{ $monthpendingorder }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-success">
                        <i class="fas fa-sort-amount-down"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Month Complete Order</h4>
                        </div>
                        <div class="card-body">
                            {{ $monthcompleteorder }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-danger">
                        <i class="fas fa-sort-amount-down"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Month Cancel Order</h4>
                        </div>
                        <div class="card-body">
                            {{ $monthcancelorder }}
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- This month order end -->

        <!-- This year order -->
        <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary">
                        <i class="fas fa-sort-amount-down"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>year Total Orders</h4>
                        </div>
                        <div class="card-body">
                            {{ $yearorders }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-warning">
                        <i class="fas fa-sort-amount-down"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>year Pending Order</h4>
                        </div>
                        <div class="card-body">
                            {{ $yearpendingorder }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-success">
                        <i class="fas fa-sort-amount-down"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>year Complete Order</h4>
                        </div>
                        <div class="card-body">
                            {{ $yearcompleteorder }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-danger">
                        <i class="fas fa-sort-amount-down"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>year Cancel Order</h4>
                        </div>
                        <div class="card-body">
                            {{ $yearcancelorder }}
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- This year order end -->

        <div class="row mt-sm-4">
            <div class="col-12 col-md-12 col-lg-12">
                <div class="card  card-danger">
                    <div class="card-header d-flex items-center justify-content-between">
                        <h4 class=" text-capitalize ">list of orders</h4>
                        {{-- <a href="{{ route('admin.order.create') }}" class="btn btn-primary text-capitalize ">
                                <i class="far fa-check-circle"></i> create order</a> --}}
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped w-full" id="table-1" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Customer E-mail</th>
                                        <th>Order No</th>
                                        <th>Quantity</th>
                                        <th>Total Cost</th>
                                        <th>Status</th>
                                        <th>Time</th>
                                        <th style="width: 15%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $key => $item)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $item->user->email }}</td>
                                            <td>{{ $item->order_number }}</td>
                                            <td>
                                                {{ $item->orderdetails->sum('qty') }}
                                            </td>
                                            <td>{{ currencyPosition($item->amount) }}</td>
                                            <td>
                                                @if ($item->status === 'pending')
                                                    <div class="badge badge-warning">pending</div>
                                                @elseif ($item->status === 'progress')
                                                    <div class="badge badge-info">Processing</div>
                                                @elseif ($item->status === 'delivired')
                                                    <div class="badge badge-success">Delivired</div>
                                                @else
                                                    <div class="badge badge-danger">cancel</div>
                                                @endif
                                            </td>

                                            <td>
                                                <span>{{ $item->created_at->format('d M Y') }}</span>
                                                <hr class=" my-0">
                                                <span>{{ $item->created_at->diffForHumans() }}</span>
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.view.order', $item->id) }}"
                                                    class="btn btn-primary"><i class=" fas fa-eye"></i></a>
                                                <a href="" class="btn btn-dark"><i class=" fas fa-print"></i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@push('admin_script')
    <script src="{{ asset('backend/assets/modules/datatables/datatables.min.js') }}"></script>
    <script src="{{ asset('backend/assets/modules/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js') }}">
    </script>
    <script src="{{ asset('backend/assets/modules/datatables/Select-1.2.4/js/dataTables.select.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/page/modules-datatables.js') }}"></script>
@endpush
