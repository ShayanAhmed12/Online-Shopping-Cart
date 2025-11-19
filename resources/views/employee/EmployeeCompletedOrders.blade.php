@extends('layouts.employeeheader')

@section('content')





<div class="container">

@if(session('msg_update'))

<div class="alert alert-dismissable alert-success">
        <strong>{{session('msg_update')}}</strong>
</div>


@endif

@if(session('msg_delete'))

<div class="alert alert-dismissable alert-danger">
        <strong>{{session('msg_delete')}}</strong>
</div>


@endif

        <Br>
        <div class="card">
        <div class="card-header">
        Completed Orders
    </div>
    <div class="card-body">
  <div class="table-responsive">
    <table class="table align-items-center mb-0">
      <thead>
        <tr>
          <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">ID</th>
          <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">User Name</th>
          <th class="text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Order Status</th>
          <th class="text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Order Total Price</th>
          <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">User Email</th>
          <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Order Payment</th>
          <th class="text-secondary opacity-7 text-center">Action</th>
        </tr>
      </thead>
      <tbody>

        @foreach($data as $d)
        <tr>
          <td>
            <div class="d-flex px-2 py-1">
              <div class="d-flex flex-column justify-content-center">
                <h6 class="mb-0 text-xs">{{$d->id}}</h6>
              </div>
            </div>
          </td>
          <td class="align-middle text-center text-sm">
            <span class="text-secondary">{{$d->name}}</span>
          </td>
            <td>
            @if($d->order_status=='0')
            <span class="text-danger text-center">Cancelled</span>
            @elseif($d->order_status=='1')
            <span class="text-warning text-center">Payment Pending</span>
            @elseif($d->order_status=='2')
            <span class="text-warning text-center">Processing</span>
            @elseif($d->order_status=='3')
            <span class="text-warning text-center">Shipped</span>
            @elseif($d->order_status=='4')
            <span class="text-success text-center">Delivered</span>
            @else
            <span class="text-secondary text-center">{{$d->order_payment}}</span>
            @endif
          </td>
          <td class="align-middle text-center text-sm">
            <span class="text-secondary">{{$d->order_price}}</span>
          </td>
          <td class="align-middle text-center text-sm">
            <span class="text-secondary">{{$d->order_email}} </span>
          </td>
          <td class="align-middle text-center text-sm">
          @if($d->order_payment=='CC')
            <span class="text-success">Paid - {{ $d->order_payment}}</span>
            @elseif($d->order_payment=='COD')
            <span class="text-warning">{{ $d->order_payment}}</span>
            @elseif($d->order_payment==null)
            <span class="text-danger">Unpaid  {{ $d->order_payment}}</span>
            @else
            <span class="text-secondary">{{ $d->order_payment}}</span>
            @endif
          </td>
 
          <td class="align-middle text-center">
            <a href="{{route('EmployeeDetailOrders',$d->id)}}" class="text-secondary font-weight-bold text-xs" data-toggle="tooltip" data-original-title="Order Details">
              Order Details
            </a> | 
            <a href="{{route('EmployeeUpdateOrders',$d->id)}}" class="text-secondary font-weight-bold text-xs" data-toggle="tooltip" data-original-title="Order Update">
              Order Update
            </a> 

          </td>
        </tr>
        @endforeach

            

      </tbody>
    </table>
  </div>
</div>
    </div>
    </div>





@endsection