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




<div class="slider-with-banner">
                <div class="container">
                    <div class="row">
                        <!-- Begin Category Menu Area -->
                        <div class="col-lg-3">
                            <!--Category Menu Start-->
                            <div class="category-menu">
                                <div class="category-heading">
                                    <h2 class="categories-toggle"><span>categories</span></h2>
                                </div>
                                <div id="cate-toggle" class="category-menu-list">
                                    <ul>
                                @foreach($categories as $d)
                                            <li><a href="{{url('view-category/'.$d->id)}}">{{$d->category_name}}</a></li>
                                @endforeach
                                    </ul>
                                </div>
                            </div>
                            <!--Category Menu End-->
                        </div>
                        <!-- Category Menu Area End Here -->
                        <!-- Begin Slider Area -->
                        <div class="col-lg-9">
                            <div class="slider-area pt-sm-30 pt-xs-30">
                                <div class="slider-active owl-carousel">
                                    <!-- Begin Single Slide Area -->
                                    <div class="single-slide align-center-left animation-style-02 bg-4">
                                        <div class="slider-progress"></div>
                                        <div class="slider-content">
                                            <h2 class="bg-light">One shop for all your stationary needs</h2>
                                            <h5 class="bg-light">Have Items delievered
                                                <br> to your <span>Doorsteps</span></h5> <br>
                                            <div class="default-btn slide-btn">
                                                <a class="links" href="{{route('shop')}}">Shop Now</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Single Slide Area End Here -->
                                    <!-- Begin Single Slide Area -->
                                    <div class="single-slide align-center-left animation-style-01 bg-5">
                                        <div class="slider-progress"></div>
                                        <div class="slider-content">
                                            <h2 class="bg-light">Browse our various catalogs of items</h2>
                                            <h5 class="bg-light">Only the <span>Best Quality</span><br> items for you</h5><br>
                                            <div class="default-btn slide-btn">
                                                <a class="links" href="{{route('shop')}}">Browse</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Slider Area End Here -->
                    </div>
                </div>
            </div>
            <!-- Slider With Category Menu Area End Here -->
            <Br><Br>
            <!-- Begin Li's Laptops Product | Home V2 Area -->
            @foreach($categories as $c)
            <br><br>
            <section class="product-area li-laptop-product li-laptop-product-2 pb-45">
                <div class="container">
                    <div class="row">
                        <!-- Begin Li's Section Area -->
                        <div class="col-lg-12">
                            <div class="li-section-title">
                                <h2>
                                    <span><a href="{{url('view-category/'.$c->id)}}">{{$c->category_name}}</a></span>
                                </h2>
                            </div>
                            <div class="row">
                                <div class="product-active owl-carousel">
                                @foreach($data as $d)
                                @if($d->cat_id==$c->id)
                                    <div class="col-lg-12">
                                        <!-- single-product-wrap start -->
                                        <div class="single-product-wrap">
                                            <div class="product-image">
                                                <a href="{{url('view-product/'.$d->cat_id.'/'.$d->id)}}">
                                                    <img src="{{asset('assets/uploads/products/'.$d->image)}}" alt="Li's Product Image">
                                                </a>
                                                <span class="sticker">New</span>
                                            </div>
                                            <div class="product_desc">
                                                <div class="product_desc_info">
                                                    <div class="product-review">
                                                        <h5 class="manufacturer">
                                                            <a href="{{url('view-category/'.$d->cat_id)}}">{{$c->category_name}}</a>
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
                                                        <li class="add-cart active"><a href="{{url('view-product/'.$d->cat_id.'/'.$d->id)}}">View Product</a></li>
                                                        <li><a href="{{url('view-product/'.$d->cat_id.'/'.$d->id)}}" title="quick view" class="quick-view-btn"  data-target="#exampleModalCenter"><i class="fa fa-eye"></i></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- single-product-wrap end -->
                                    </div>
                                    @endif
                                @endforeach
                                </div>
                            </div>
                        </div>
                        <!-- Li's Section Area End Here -->
                    </div>
                </div>
            </section>
            @endforeach
            <!-- Li's Laptops Product | Home V2 Area End Here -->
            <!-- Begin Li's TV & Audio Product Area -->
        
            <!-- Li's Smart Phone Product Area End Here -->
            <!-- Begin Li's Static Home Area -->
            <div class="li-static-home">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <!-- Begin Li's Static Home Image Area -->
                            <a href="{{route('shop')}}"><div class="li-static-home-image"></div></a>
                            <!-- Li's Static Home Image Area End Here -->
                            <!-- Begin Li's Static Home Content Area -->
                            </div>
                            <!-- Li's Static Home Content Area End Here -->
                        </div>
                    </div>
                </div>
            </div>
            <!-- Li's Static Home Area End Here -->
            <!-- Begin Li's Trending Product | Home V2 Area -->
            <section class="product-area li-trending-product li-trending-product-2 pt-60 pb-45">
                <div class="container">
                    <div class="row">
                        <!-- Begin Li's Tab Menu Area -->
                        <div class="col-lg-12">
                            <div class="li-product-tab li-trending-product-tab">
                                <h2>
                                    <span><a href="{{route('shop')}}">All Products</a></span>
                                </h2>            
                            </div>
                            <!-- Begin Li's Tab Menu Content Area -->
                            <div class="tab-content li-tab-content li-trending-product-content">
                                <div id="home1" class="tab-pane show fade in active">
                                    <div class="row">
                                        <div class="product-active owl-carousel">
                                        @foreach($data as $d)
                                            <div class="col-lg-12">
                                                <!-- single-product-wrap start -->
                                                <div class="single-product-wrap">
                                                    <div class="product-image">
                                                        <a href="{{url('view-product/'.$d->cat_id.'/'.$d->id)}}">
                                                            <img src="{{asset('assets/uploads/products/'.$d->image)}}" alt="Li's Product Image">
                                                        </a>
                                                        <span class="sticker">Hot</span>
                                                    </div>
                                                    <div class="product_desc">
                                                        <div class="product_desc_info">
                                                            <div class="product-review">
                                                                <h5 class="manufacturer">
                                                                    <a href="{{url('view-category/'.$d->cat_id)}}">{{$d->category_name}}</a>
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
                                                                <li class="add-cart active"><a href="{{url('view-product/'.$d->cat_id.'/'.$d->id)}}">View Product</a></li>
                                                                <li><a href="{{url('view-product/'.$d->cat_id.'/'.$d->id)}}" title="quick view" class="quick-view-btn" data-target="#exampleModalCenter"><i class="fa fa-eye"></i></a></li>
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
                            </div>
                            <!-- Tab Menu Content Area End Here -->
                        </div>
                        <!-- Tab Menu Area End Here -->
                    </div>
                </div>
            </section>




















@endsection

