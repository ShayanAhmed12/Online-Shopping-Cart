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

<div class="container">
<div class="row">
<div class="col-lg-6 col-12">
<div class="payment-method">
                                        <div id="accordion">
                                          <div class="card">
                                            <div class="card-header" id="#payment-1">
                                              <h5 class="panel-title">
                                                <a class="nav-link" href="#collapseOne" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                                  Credit/Debit Card
                                                </a>
                                              </h5>
                                            </div>
                                            <div id="collapseOne" class="collapse show" data-parent="#accordion">
                                              <div class="card-body">
                                              <form action="{{route('Savepayment')}}" method="POST" >
                        @csrf
                                <div class="checkbox-form">
                                    <h3>Payment Details</h3>
                                    <div class="row">
                                        <input type="hidden" name="payment_type" value="CC">
                                        <div class="col-md-12">
                                            <div class="checkout-form-list">
                                                <label>Card Number <span class="required">*</span></label>
                                                <input name="payment_cc_num" required placeholder="Card Number" type="text">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="checkout-form-list">
                                                <label>Name on Card <span class="required">*</span></label>
                                                <input name="payment_cc_name" required placeholder="Name on Card" type="text">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="checkout-form-list">
                                                <label>Expiration Date <span class="required">*</span></label>
                                                <input name="payment_cc_expdate" placeholder="MM/YY" required type="text">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="checkout-form-list">
                                                <label>CVV  <span class="required">*</span></label>
                                                <input name="payment_cc_cvv" placeholder="CVV" required type="text">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="order-button-payment">
                                            <input value="Complete Payment" name="btnsubmit" type="submit">
                                    </div>
                                    
                                </div>
                            </form>
                                              </div>
                                            </div>
                                          </div>
                                          <div class="card">
                                            <div class="card-header" id="#payment-2">
                                              <h5 class="panel-title">
                                                <a class="nav-link collapsed" href="#collapseOne" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                                  Cash On Delivery
                                                </a>
                                              </h5>
                                            </div>
                                            <div id="collapseTwo" class="collapse" data-parent="#accordion">
                                              <div class="card-body">
                                                <p>Please use your Order ID as the payment reference. Payment will be collected at the time of Delivery of the order.</p>
                                                <div class="order-button-payment">
                                                <form action="{{route('Savepayment')}}" method="POST" >
                                                    @csrf
                                                    <input type="hidden" name="payment_type" value="COD">
                                                    <input value="Confirm Cash On Delivery" name="btnsubmit" type="submit">
                                                </form>
                                                </div>
                                              </div>
                                            </div>
                                            
                                          </div>
                                        </div>
                                    </div>

                        
                        </div>

</div>
</div>
<BR>

@endsection

