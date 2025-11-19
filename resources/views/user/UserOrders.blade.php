@extends('layouts.frontheader')

@section('content')

@if(session('alert_success'))

<div class="alert alert-dismissable alert-success">
        <strong>{{session('alert_success')}}</strong>
</div>

@endif

@if(session('alert_danger'))

<div class="alert alert-dismissable alert-danger">
        <strong>{{session('alert_danger')}}</strong>
</div>


@endif

<div class="breadcrumb-area">
            <div class="container">
                    <div class="breadcrumb-content">
                        <ul>
                            <li><a href="{{route('index')}}">Home</a></li>
                            <li class="active">Profile</li>
                        </ul>
                    </div>
            </div>
</div>

<div class="container">
    <Br>
    <h2>All Orders</h2>
    <Br>
    <div>

    <div class="table-content table-responsive row">
    <div class="col-4">
    <table class="table">
                                        <thead>
                                            <tr>
                                                <th class="li-product-remove"><a href="{{route('userdashboard')}}">Profile</a></th>
                                                <th class="li-product-thumbnail"><a href="{{route('userorders')}}">Orders</a></th>
                                            </tr>
                                        </thead>
                                    </table>
</div>
</div>

    <div class="border">
        <br>
        <h4 class="ml-4">Welcome, {{ Auth::user()->name }}!</h4>


        
        @foreach($orders as $d)
        
        <div class="table-responsive">
    <table class="table align-items-center mb-0">
      <thead>
        <tr>
          <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Order #<a href="{{route('userorderdetails',$d->id)}}">{{$d->id}}</a><br> Placed on {{$d->created_at}} </th>
          <th class="text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 ps-2"> </th>
          <th class="text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 ps-2"> </th>
          <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7"> </th>
          @if($d->order_status=='1')
          <form action="{{route('userorders_payment')}}" method="POST" >
                        @csrf
          <th class="text-center text-uppercase text-primary text-xxs font-weight-bolder opacity-7 align-middle"><button class="btn btn-warning" name="order_id" value="{{$d->id}}" type="submit">Pay Now</button></th>
</form>
          @else
          <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 align-middle"><a class="btn btn-secondary" href="{{route('userorderdetails',$d->id)}}">Manage</a></th>
          @endif
        </tr>
      </thead>
      <tbody>
      @foreach($items as $i)
      @if($i->orderid==$d->id)
            <tr>
            <td class="li-product-thumbnail d-flex justify-content-center "><a href="{{route('userorderdetails',$d->id)}}"><img src="{{asset('assets/uploads/products/'.$i->image)}}" style="width:100px; height:100px;" alt="Li's Product Image"></a></td>
            <td class="li-product-name align-middle"><a href="{{route('userorderdetails',$d->id)}}">{{$i->p_name}}</a></td>
            <td class="li-product-price align-middle"><span class="amount"><span class="text-muted">Qty:</span> {{$i->product_qty}}</span></td>
            <td class="align-middle">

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
            <td class="li-product-price align-middle"><span class="amount"><span class="text-muted">Last Updated At: </span>{{$d->updated_at}}</span></td>
             </tr>
    @endif
    @endforeach
       

        </tbody>
    </table>
    </div>
    @endforeach











    <br>
    </div>
    </div>

</div>






@endsection
