@extends('layouts.frontheader')

@section('content')


<div class="breadcrumb-area">
            <div class="container">
                    <div class="breadcrumb-content">
                        <ul>
                            <li><a href="{{route('index')}}">Home</a></li>
                            <li class="active">Cart</li>
                        </ul>
                    </div>
            </div>
</div>

@if(session('msg'))

<div class="alert alert-dismissable alert-success">
        <strong>{{session('msg')}}</strong>
</div>


@endif

@if(session('msg_delete'))

<div class="alert alert-dismissable alert-danger">
        <strong>{{session('msg_delete')}}</strong>
</div>


@endif

<div class="Shopping-cart-area pt-60 pb-60">
                <div class="container">
                    <div class="row">
                        <div class="col-12">

                            <form>

                                <div class="table-content table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th class="li-product-remove">remove</th>
                                                <th class="li-product-thumbnail">images</th>
                                                <th class="cart-product-name">Product</th>
                                                <th class="li-product-price">Unit Price</th>
                                                <th class="li-product-quantity">Quantity</th>
                                                <th class="li-product-subtotal">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        @php ($pricetotal = 0)
                                            @foreach($carts as $d)
                                            <tr>
                                                <td class="li-product-remove"><a href="{{route('deletecart',$d->id)}}"><i class="fa fa-times"></i></a></td>
                                                <td class="li-product-thumbnail"><a href="#"><img src="{{asset('assets/uploads/products/'.$d->image)}}" style="width:160px; height:160px;" alt="Li's Product Image"></a></td>
                                                <td class="li-product-name"><a href="#">{{$d->p_name}}</a></td>
                                                @if($d->p_price_sale==null)
                                                <td class="li-product-price"><span class="amount">{{$d->p_price_regular}}</span></td>
                                                @endif
                                                @if($d->p_price_sale!=null)
                                                <td class="li-product-price"><span class="amount">{{$d->p_price_sale}}</span></td>
                                                @endif
                                                <td class="quantity">
                                                    <label>Quantity</label>
                                                    <div class="cart-plus-minus">
                                                        <input class="cart-plus-minus-box" name="prod_qty" value="{{$d->prod_qty}}" min="1" max="{{$d->stock}}" type="number">
                                                        <div class="dec qtybutton"><i class="fa fa-angle-down"></i></div>
                                                        <div class="inc qtybutton"><i class="fa fa-angle-up"></i></div>
                                                    <div class="dec qtybutton"><i class="fa fa-angle-down"></i></div><div class="inc qtybutton"><i class="fa fa-angle-up"></i></div></div>
                                                </td>
                                                @if($d->p_price_sale==null)
                                                <td class="product-subtotal"><span class="amount">{{$pricetemp = $d->p_price_regular*$d->prod_qty}}</span></td>
                                                @endif
                                                @if($d->p_price_sale!=null)
                                                <td class="product-subtotal"><span class="amount">{{$pricetemp = $d->p_price_sale*$d->prod_qty}}</span></td>
                                                @endif
                                                @php ($pricetotal = $pricetotal + $pricetemp)
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="coupon-all">
                                            <div class="coupon2">
                                                <input hidden class="button" name="update_cart" value="Update cart" type="submit">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-5 m-auto">
                                        <div class="cart-page-total">
                                            <h2>Cart totals</h2>
                                            <ul>
                                                <li>Total <span>{{$pricetotal}}</span></li>
                                            </ul>
                                            <a href="{{route('checkout')}}">Proceed to checkout</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

@endsection