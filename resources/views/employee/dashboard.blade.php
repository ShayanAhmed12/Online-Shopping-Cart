@extends('layouts.employeeheader')

@section('content')



<div class="container">

<div class="row mt-4">
        <div class="col-lg-12 mb-lg-0 mb-4">
          <div class="card">
            <div class="card-body p-3 bg-gradient-primary border-radius-lg h-100">
              <div class="row">
                <div class="col-lg-6">
                  <div class="d-flex flex-column ">
                    <p class="m-auto mt-4 text-light font-weight-bolder display-5">Employee Dashboard</p>
                    <p class="m-auto text-light display-6">Welcome, {{ Auth::user()->name }}</p>
                  </div>
                </div>
                <div class="col-lg-5 ms-auto text-center mt-5 mt-lg-0">
        
                    <div class="position-relative d-flex align-items-center justify-content-center h-100">
                      <img class="w-25 mb-2 mt-2 position-relative z-index-2" src="{{asset('assets_backend/img/logo-hd.png')}}" alt="logo">
                    </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

<div class="row  mt-4">
    <div class="col-xl-3 col-sm-6">
          <div class="card">
            <div class="card-body p-3">
              <div class="row">
                <div class="col-8">
                  <div class="numbers">
                  <h5 class="font-weight-bolder mb-0">
                  Orders:
                    </h5>
                    <p class="text-sm mb-0 text-capitalize font-weight-bold"> <b class="display-6">{{$orderscount}}</b></p>

                    <span class="text-warning text-sm font-weight-bolder">{{$ordersdata}} Pending</span>
                  </div>
                </div>
                <div class="col-4 text-end">
                  <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                    <i class="ni ni-cart text-lg opacity-10" aria-hidden="true"></i>
                  </div>
                </div>
              </div>
              <br>
                <h5>
                    <a class="btn btn-primary m-auto" href="{{route('EmployeeAllOrders')}}">All Orders</a>
                </h5>
            </div>
          </div>
        </div>
        
      </div>

</div>



@endsection
