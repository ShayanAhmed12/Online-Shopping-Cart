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


    <div class="table-responsive">
  <table class="table">
                                        <thead>
                                            <tr>
                                                <th class="li-product-thumbnail text-center">Images</th>
                                                <th class="cart-product-name">Product</th>
                                                <th class="li-product-price">Unit Price</th>
                                                <th class="li-product-quantity">Quantity</th>
                                                <th class="li-product-subtotal">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($items as $d)
                                            <tr>
                                                <td class="li-product-thumbnail d-flex justify-content-center "><a href="#"><img src="{{asset('assets/uploads/products/'.$d->image)}}" style="width:100px; height:100px;" alt="Li's Product Image"></a></td>
                                                <td class="li-product-name align-middle"><a href="">{{$d->p_name}}</a></td>
                                                <td class="li-product-price align-middle"><span class="amount">{{$d->p_price_sale}}</span></td>
                                                <td class="li-product-price align-middle"><span class="amount">x{{$d->product_qty}}</span></td>
                                                <td class="product-subtotal align-middle"><span class="amount">{{$d->p_price_sale*$d->product_qty}}</span></td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                    </table>
                    <Br><Br>
</div>

<div class="d-flex justify-content-center">
    <form action="{{route('saveuserorderdetails',$orders->id)}}" method="POST">

    @csrf

   @if($orders->order_status=='1')
    <button class="btn btn-danger mr-40" name="order_status" type="submit" value="0">Cancel Order</button>
   @endif
   @if($orders->order_status=='2')
    <button class="btn btn-danger mr-40" name="order_status" type="submit" value="0">Cancel Order</button>

    @endif
</form>
@if($orders->order_status=='1')
          <form action="{{route('userorders_payment')}}" method="POST" >
                        @csrf
          <button class="btn btn-warning  ml-40" name="order_id" value="{{$orders->id}}" type="submit">Pay Now</button>
</form>
@endif
</div>

</div>
    <Br>
    <div class="row d-flex justify-content-evenly">
      <div class="col-md-12 text-center"><h4 class="text-secondary">Order Details</h4></div>
        <div class="col-md-3">
         <div class="form-group">
            <label class="text-secondary">Order ID</label>
            <span class="form-control"  >{{ $orders->id}}</span>
         </div>
     </div>
        <div class="col-md-3">
         <div class="form-group">
            <label class="text-secondary">Order Placed At</label>
            <span class="form-control"  >{{ $orders->created_at}}</span>
         </div>
     </div>
        <div class="col-md-3">
         <div class="form-group">
            <label class="text-secondary">Order Updated At</label>
            <span class="form-control"  >{{ $orders->updated_at}}</span>
         </div>
     </div>
    </div>

    <div class="row d-flex justify-content-evenly">
    <div class="col-md-3">
         <div class="form-group">
            <label class="text-secondary">Order Status</label>
            @if($orders->order_status=='0')
            <span class="text-danger form-control">Cancelled</span>
            @elseif($orders->order_status=='1')
            <span class="text-warning form-control">Payment Pending</span>
            @elseif($orders->order_status=='2')
            <span class="text-warning form-control">Processing</span>
            @elseif($orders->order_status=='3')
            <span class="text-warning form-control">Shipped</span>
            @elseif($orders->order_status=='4')
            <span class="text-success form-control">Delivered</span>
            @else
            <span class="text-secondary form-control">{{$orders->order_payment}}</span>
            @endif
         </div>
     </div>
        <div class="col-md-3">
         <div class="form-group">
            <label class="text-secondary">Order Payment</label>
            @if($orders->order_payment=='CC')
            <span class="form-control text-success">Paid - {{ $orders->order_payment}}</span>
            @elseif($orders->order_payment=='COD')
            <span class="form-control text-warning">{{ $orders->order_payment}}</span>
            @elseif($orders->order_payment==null)
            <span class="form-control text-danger">Unpaid  {{ $orders->order_payment}}</span>
            @else
            <span class="form-control">{{ $orders->order_payment}}</span>
            @endif
         </div>
     </div>
      
        <div class="col-md-3">
         <div class="form-group">
            <label class="text-secondary">Order Price</label>
            <span class="form-control"  >{{ $orders->order_price}}</span>
         </div>
     </div>
    </div>

    <div class="row d-flex justify-content-evenly">
    <div class="col-md-12 text-center"><h4 class="text-secondary">Billing Details</h4></div>
    <div class="col-md-3">
         <div class="form-group">
            <label class="text-secondary"> First Name</label>
            <span class="form-control"  >{{ $orders->order_first_name}}</span>
         </div>
     </div>
        <div class="col-md-3">
         <div class="form-group">
            <label class="text-secondary"> Last Name</label>
            <span class="form-control"  >{{ $orders->order_last_name}}</span>
         </div>
     </div>
        <div class="col-md-3">
         <div class="form-group">
            <label class="text-secondary"> Address 1</label>
            <span class="form-control"  >{{ $orders->order_address_1}}</span>
         </div>
     </div>
    </div>

    <div class="row d-flex justify-content-evenly">
        <div class="col-md-3">
         <div class="form-group">
            <label class="text-secondary"> Address 2</label>
            <span class="form-control"  >{{ $orders->order_address_2}}</span>
         </div>
     </div>
        <div class="col-md-3">
         <div class="form-group">
            <label class="text-secondary"> City</label>
            <span class="form-control"  >{{ $orders->order_city}}</span>
         </div>
     </div>
        <div class="col-md-3">
         <div class="form-group">
            <label class="text-secondary"> State</label>
            <span class="form-control"  >{{ $orders->order_state}}</span>
         </div>
     </div>
    </div>

    <div class="row d-flex justify-content-evenly">
        <div class="col-md-3">
         <div class="form-group">
            <label class="text-secondary"> Zipcode</label>
            <span class="form-control"  >{{ $orders->order_zipcode}}</span>
         </div>
     </div>
        <div class="col-md-3">
         <div class="form-group">
            <label class="text-secondary"> Email</label>
            <span class="form-control"  >{{ $orders->order_email}}</span>
         </div>
     </div>
        <div class="col-md-3">
         <div class="form-group">
            <label class="text-secondary"> Phone</label>
            <span class="form-control"  >{{ $orders->order_phone}}</span>
         </div>
     </div>
    </div>

    <div class="row d-flex justify-content-evenly">
    <div class="col-md-12 text-center"><h4 class="text-secondary">Payment Details</h4></div>

    <div class="col-md-3">
         <div class="form-group">
            <label class="text-secondary">Payment Type</label>
            @if($orders->order_payment==null)
            <span class="form-control text-danger">Unpaid</span>
            @else
            <span class="form-control"  >{{ $payments->payment_type}}</span>
            @endif
         </div>
     </div>
     @if($orders->order_payment=='CC')
        <div class="col-md-3">
         <div class="form-group">
            <label class="text-secondary">Payment CC Number</label>
            <span class="form-control"  >{{ $payments->payment_cc_num}}</span>
         </div>
     </div>
        <div class="col-md-3">
         <div class="form-group">
            <label class="text-secondary">Payment CC Person Name</label>
            <span class="form-control"  >{{ $payments->payment_cc_name}}</span>
         </div>
     </div>
    </div>

    <div class="row d-flex justify-content-evenly">
        <div class="col-md-3">
         <div class="form-group">
            <label class="text-secondary">Payment CC Expire date</label>
            <span class="form-control"  >{{ $payments->payment_cc_expdate}}</span>
         </div>
     </div>
        <div class="col-md-3">
         <div class="form-group">
            <label class="text-secondary">Payment CC CCV</label>
            <span class="form-control"  >{{$payments->payment_cc_cvv}}</span>
         </div>
     </div>
        <div class="col-md-3">
         <div class="form-group">
            <label class="text-secondary">Payment completed at</label>
            <span class="form-control"  >{{ $payments->created_at}}</span>
         </div>
     </div>
    </div>
  @endif
</div>
  </div>
</div>

    </div>











    <br>
    </div>
    </div>

</div>






@endsection
