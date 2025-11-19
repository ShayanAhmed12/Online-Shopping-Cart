@extends('layouts.frontheader')

@section('content')



<div class="breadcrumb-area">
                <div class="container">
                    <div class="breadcrumb-content">
                        <ul>
                            <li><a href="{{route('index')}}">Home</a></li>
                            <li class="active">{{$category->category_name}}</li>
                            <li class="active">{{$products->p_name}}</li>
                        </ul>
                    </div>
                </div>
            </div>
@if(session('msg'))

<div class="alert alert-dismissable alert-success">
        <strong>{{session('msg')}}</strong>
</div>
@endif
            <!-- Li's Breadcrumb Area End Here -->
            <!-- content-wraper start -->
            <div class="content-wraper">
                <div class="container">
                    <div class="row single-product-area">
                        <div class="col-lg-5 col-md-6">
                           <!-- Product Details Left -->
                            <div class="product-details-left">
                                <div class="product-details-images slider-navigation-1">
                                    <div class="lg-image">
                                        <a class="popup-img venobox vbox-item" href="{{asset('../../assets/uploads/products/'.$products->image)}}" data-gall="myGallery">
                                            <img src="{{asset('../../assets/uploads/products/'.$products->image)}}" alt="product image">
                                        </a>
                                    </div>
                                    <div class="lg-image">
                                        <a class="popup-img venobox vbox-item" href="{{asset('../../assets/uploads/products/'.$products->image)}}" data-gall="myGallery">
                                            <img src="{{asset('../../assets/uploads/products/'.$products->image)}}" alt="product image">
                                        </a>
                                    </div>
                                    <div class="lg-image">
                                        <a class="popup-img venobox vbox-item" href="{{asset('../../assets/uploads/products/'.$products->image)}}" data-gall="myGallery">
                                            <img src="{{asset('../../assets/uploads/products/'.$products->image)}}" alt="product image">
                                        </a>
                                    </div>
                                    <div class="lg-image">
                                        <a class="popup-img venobox vbox-item" href="{{asset('../../assets/uploads/products/'.$products->image)}}" data-gall="myGallery">
                                            <img src="{{asset('../../assets/uploads/products/'.$products->image)}}" alt="product image">
                                        </a>
                                    </div>
                                    <div class="lg-image">
                                        <a class="popup-img venobox vbox-item" href="{{asset('../../assets/uploads/products/'.$products->image)}}" data-gall="myGallery">
                                            <img src="{{asset('../../assets/uploads/products/'.$products->image)}}" alt="product image">
                                        </a>
                                    </div>
                                    <div class="lg-image">
                                        <a class="popup-img venobox vbox-item" href="{{asset('../../assets/uploads/products/'.$products->image)}}" data-gall="myGallery">
                                            <img src="{{asset('../../assets/uploads/products/'.$products->image)}}" alt="product image">
                                        </a>
                                    </div>
                                </div>
                                <div class="product-details-thumbs slider-thumbs-1">                                        
                                    <div class="sm-image"><img src="{{asset('../../assets/uploads/products/'.$products->image)}}" alt="product image thumb"></div>
                                    <div class="sm-image"><img src="{{asset('../../assets/uploads/products/'.$products->image)}}" alt="product image thumb"></div>
                                    <div class="sm-image"><img src="{{asset('../../assets/uploads/products/'.$products->image)}}" alt="product image thumb"></div>
                                    <div class="sm-image"><img src="{{asset('../../assets/uploads/products/'.$products->image)}}" alt="product image thumb"></div>
                                    <div class="sm-image"><img src="{{asset('../../assets/uploads/products/'.$products->image)}}" alt="product image thumb"></div>
                                    <div class="sm-image"><img src="{{asset('../../assets/uploads/products/'.$products->image)}}" alt="product image thumb"></div>
                                </div>
                            </div>
                            <!--// Product Details Left -->
                        </div>

                        <div class="col-lg-7 col-md-6">
                            <div class="product-details-view-content pt-60">
                                <div class="product-info">
                                    <h2>{{$products->p_name}}</h2>
                                    <a href="{{url('view-category/'.$products->cat_id)}}" class="product-details-ref">{{$category->category_name}}</a>
                                    <div class="rating-box pt-20">
                                        <ul class="rating rating-with-review-item">
                                            <li><i class="fa fa-star-o"></i></li>
                                            <li><i class="fa fa-star-o"></i></li>
                                            <li><i class="fa fa-star-o"></i></li>
                                            <li class="no-star"><i class="fa fa-star-o"></i></li>
                                            <li class="no-star"><i class="fa fa-star-o"></i></li>

                                        </ul>
                                    </div>
                                    <div class="price-box pt-20">
                                    @if($products->p_price_sale)

                                    <span class="new-price text-secondary" style="text-decoration: line-through; font-size: 1.2em">{{$products->p_price_regular}}</span> <br>
                                    <span class="new-price new-price-2">{{$products->p_price_sale}}</span>

                                    @else
                                    <span class="new-price new-price-2">{{$products->p_price_regular}}</span>
                                    
                                    @endif

                                        
                                    </div>
                                    <div class="product-desc">
                                        <p>
                                            <span>{{$products->p_desc_short}}
                                            </span>
                                        </p>
                                    </div>
                                    <div class="single-add-to-cart">

                                        <form action="{{route('addtocart',$products->id)}}" method="POST" class="cart-quantity">
                                            @csrf
                                            <span class="text-danger">{{$products->stock}} Currently in stock
                                            </span>
                                            <br>
                                            <div class="quantity">
                                                <label>Quantity</label> 
                                                <div class="cart-plus-minus">
                                                    @if($products->stock=='0')
                                                    <input class="form-control" disabled name="prod_qty" value="0" min="0" max="{{$products->stock}}" type="number">
                                                    @else
                                                    <input class="cart-plus-minus-box" name="prod_qty" value="1" min="1" max="{{$products->stock}}" type="number">
                                                    <div class="dec qtybutton"><i class="fa fa-angle-down"></i></div>
                                                    <div class="inc qtybutton"><i class="fa fa-angle-up"></i></div>
                                                    @endif
                                                </div>
                                            </div>
                                            @if($products->stock=='0')
                                            <button class="add-to-cart" disabled type="button">Out of Stock</button>
                                            @else
                                            <button class="add-to-cart" type="submit">Add to cart</button>
                                            @endif
                                        </form>

                                    </div>
                                    <div class="product-additional-info pt-25">
                                    
                                        <div class="product-social-sharing pt-25">
                                            <ul>
                                                <li class="facebook"><a href="#"><i class="fa fa-facebook"></i>Facebook</a></li>
                                                <li class="twitter"><a href="#"><i class="fa fa-twitter"></i>Twitter</a></li>
                                                <li class="google-plus"><a href="#"><i class="fa fa-google-plus"></i>Google +</a></li>
                                                <li class="instagram"><a href="#"><i class="fa fa-instagram"></i>Instagram</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="block-reassurance">
                                        <ul>
                                            <li>
                                                <div class="reassurance-item">
                                                    <div class="reassurance-icon">
                                                        <i class="fa fa-check-square-o"></i>
                                                    </div>
                                                    <p>Security policy (edit with Customer reassurance module)</p>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="reassurance-item">
                                                    <div class="reassurance-icon">
                                                        <i class="fa fa-truck"></i>
                                                    </div>
                                                    <p>Delivery policy (edit with Customer reassurance module)</p>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="reassurance-item">
                                                    <div class="reassurance-icon">
                                                        <i class="fa fa-exchange"></i>
                                                    </div>
                                                    <p> Return policy (edit with Customer reassurance module)</p>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
            <!-- content-wraper end -->
            <!-- Begin Product Area -->
            <div class="product-area pt-35">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="li-product-tab">
                                <ul class="nav li-product-menu">
                                   <li><a class="active" data-toggle="tab" href="#description"><span>Description</span></a></li>
                                </ul>               
                            </div>
                            <!-- Begin Li's Tab Menu Content Area -->
                        </div>
                    </div>
                    <div class="tab-content">
                        <div id="description" class="tab-pane active show" role="tabpanel">
                            <div class="product-description">
                                <span>{{$products->p_desc_long}}</span>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
            <!-- Product Area End Here -->
            <!-- Begin Li's Laptop Product Area -->
            <section class="product-area li-laptop-product pt-30 pb-50">
                <div class="container">
                    <div class="row">
                        <!-- Begin Li's Section Area -->
                        <div class="col-lg-12">
                            <div class="li-section-title">
                                <h2>
                                    <span>Other products in the same category:</span>
                                </h2>
                            </div>
                            <div class="row">
                                        <div class="product-active owl-carousel">
                                        @foreach($data as $d)
                                            <div class="col-lg-12">
                                                <!-- single-product-wrap start -->
                                                <div class="single-product-wrap">
                                                    <div class="product-image">
                                                        <a href="{{url('view-product/'.$products->cat_id.'/'.$d->id)}}">
                                                            <img src="{{asset('assets/uploads/products/'.$d->image)}}" alt="Li's Product Image">
                                                        </a>
                                                        <span class="sticker">Hot</span>
                                                    </div>
                                                    <div class="product_desc">
                                                        <div class="product_desc_info">
                                                            <div class="product-review">
                                                                <h5 class="manufacturer">
                                                                    <a href="{{url('view-category/'.$products->cat_id)}}">{{$d->category_name}}</a>
                                                                </h5>
                                                                <div class="rating-box">
                                                                    <ul class="rating">
                                                                        <li><i class="fa fa-star-o"></i></li>
                                                                        <li><i class="fa fa-star-o"></i></li>
                                                                        <li><i class="fa fa-star-o"></i></li>
                                                                        <li class="no-star"><i class="fa fa-star-o"></i></li>
                                                                        <li class="no-star"><i class="fa fa-star-o"></i></li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                            <h4><a class="product_name" href="{{url('view-product/'.$d->cat_id.'/'.$d->id)}}">{{$d->p_name}}</a></h4>
                                                            <div class="price-box">
                                                                    @if($d->p_price_sale)

                                                                    <span class="new-price text-secondary" style="text-decoration: line-through; font-size: 0.9em">{{$d->p_price_regular}}</span> <br>
                                                                    <span class="new-price" style="font-size: 1.3em">{{$d->p_price_sale}}</span>
                                                            
                                                                    @else
                                                                    <span class="new-price">{{$d->p_price_regular}}</span>
                                                                    @endif
                                                            </div>
                                                        </div>
                                                        <div class="add-actions">
                                                            <ul class="add-actions-link">
                                                                <li class="add-cart active"><a href="{{url('view-product/'.$products->cat_id.'/'.$d->id)}}">View Product</a></li>
                                                                <li><a href="{{url('view-product/'.$products->cat_id.'/'.$d->id)}}" title="quick view" class="quick-view-btn" data-target="#exampleModalCenter"><i class="fa fa-eye"></i></a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- single-product-wrap end -->
                                            </div>
                                        @endforeach
                                        </div>
                                   
                            </div>
                        </div>
                        <!-- Li's Section Area End Here -->
                    </div>
                </div>
            </section>



@endsection
