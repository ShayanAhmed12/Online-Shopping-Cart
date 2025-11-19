@extends('layouts.frontheader')

@section('content')

<div class="breadcrumb-area">
            <div class="container">
                    <div class="breadcrumb-content">
                        <ul>
                            <li><a href="{{route('index')}}">Home</a></li>
                            <li class="active">Checkout</li>
                        </ul>
                    </div>
            </div>
</div>

<div class="checkout-area pt-60 pb-30">
                <div class="container"> 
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
                                            @foreach($carts as $d)
                                            <tr>
                                                <td class="li-product-thumbnail d-flex justify-content-center "><a href="#"><img src="{{asset('assets/uploads/products/'.$d->image)}}" style="width:160px; height:160px;" alt="Li's Product Image"></a></td>
                                                <td class="li-product-name align-middle"><a href="">{{$d->p_name}}</a></td>
                                                @if($d->p_price_sale==null)
                                                <td class="li-product-price align-middle"><span class="amount">{{$d->p_price_regular}}</span></td>
                                                @endif
                                                @if($d->p_price_sale!=null)
                                                <td class="li-product-price align-middle"><span class="amount">{{$d->p_price_sale}}</span></td>
                                                @endif
                                                <td class="li-product-price align-middle"><span class="amount">x{{$d->prod_qty}}</span></td>
                                                @if($d->p_price_sale==null)
                                                <td class="product-subtotal align-middle"><span class="amount">{{$d->p_price_regular*$d->prod_qty}}</span></td>
                                                @endif
                                                @if($d->p_price_sale!=null)
                                                <td class="product-subtotal align-middle"><span class="amount">{{$d->p_price_sale*$d->prod_qty}}</span></td>
                                                @endif
                                            </tr>
                                            @endforeach
                                        </tbody>
                    </table>
                    <div class="row">
                        <div class="col-lg-6 col-12">
                        <form action="{{route('Savecheckout')}}" method="POST" >
                        @csrf
                                <div class="checkbox-form">
                                    <h3>Billing Details</h3>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="checkout-form-list">
                                                <label>First Name <span class="required">*</span></label>
                                                <input placeholder="First Name" required name="first_name" type="text">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="checkout-form-list">
                                                <label>Last Name <span class="required">*</span></label>
                                                <input placeholder="Last Name" required name="last_name" type="text">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="checkout-form-list">
                                                <label>Address <span class="required">*</span></label>
                                                <input name="address_1" required placeholder="Street address" type="text">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="checkout-form-list">
                                                <input name="address_2" placeholder="Apartment, suite, unit etc. (optional)" type="text">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="checkout-form-list">
                                                <label>Town / City <span class="required">*</span></label>
                                                <input name="city" required type="text">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="checkout-form-list">
                                                <label>State / County <span class="required">*</span></label>
                                                <input name="state" required placeholder="" type="text">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="checkout-form-list">
                                                <label>Postcode / Zip <span class="required">*</span></label>
                                                <input name="zipcode" required placeholder="" type="text">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="checkout-form-list">
                                                <label>Email Address <span class="required">*</span></label>
                                                <input name="email" required placeholder="" type="email">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="checkout-form-list">
                                                <label>Phone  <span class="required">*</span></label>
                                                <input name="phone" required type="text">
                                            </div>
                                        </div>

                                    </div>
                                   
                                    
                                </div>
                            
                        </div>
                        <div class="col-lg-6 col-12">
                            <div class="your-order">
                                <h3>Your order</h3>
                                <div class="your-order-table table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th class="cart-product-name">Product</th>
                                                <th class="cart-product-total">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        @php ($pricetotal = 0)
                                        @foreach($carts as $d)
                                            <tr class="cart_item">
                                              <td class="cart-product-name"> {{$d->p_name}}<strong class="product-quantity"> × {{$d->prod_qty}}</strong></td>  
                                              @if($d->p_price_sale==null)
                                              <td class="cart-product-total"><span class="amount">{{$pricetemp = $d->p_price_regular*$d->prod_qty}}</span></td>
                                                @endif
                                                @if($d->p_price_sale!=null)
                                                <td class="cart-product-total"><span class="amount">{{$pricetemp = $d->p_price_sale*$d->prod_qty}}</span></td>
                                                @endif
                                            </tr>
                                            @php ($pricetotal = $pricetotal + $pricetemp)
                                            
                                        @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr class="order-total">
                                                <th>Order Total</th>
                                                <td><strong><span class="amount">{{$pricetotal}}</span></strong></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                <input name="order_price" type="hidden" value="{{$pricetotal}}">
                                <div class="payment-method">
                                    <div class="payment-accordion">
                                        <div id="accordion">
                                          <div class="card">
                                            <div class="card-header" id="#payment-1">
                                              <h5 class="panel-title">
                                                <a class="" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                                  Credit Card.
                                                </a>
                                              </h5>
                                            </div>
                                            <div id="collapseOne" class="collapse show" data-parent="#accordion">
                                              <div class="card-body">
                                                <p>Make your payment through Credit/Debit Card. Please use your Order ID as the payment reference. Your order won’t be shipped until the funds have cleared in our account.</p>
                                              </div>
                                            </div>
                                          </div>
                                          <div class="card">
                                            <div class="card-header" id="#payment-2">
                                              <h5 class="panel-title">
                                                <a class="collapsed" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                                  Cash On Delivery
                                                </a>
                                              </h5>
                                            </div>
                                            <div id="collapseTwo" class="collapse" data-parent="#accordion">
                                              <div class="card-body">
                                                <p>Please use your Order ID as the payment reference. Payment will be collected at the time of Delivery of the order.</p>
                                              </div>
                                            </div>
                                          </div>
                                        </div>
                                        <div class="order-button-payment">
                                            <input value="Place order" name="btnsubmit" type="submit">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>  
                    </form>
                    </div>
                    
                </div>
            </div>



@endsection