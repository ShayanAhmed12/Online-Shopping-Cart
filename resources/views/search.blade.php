@extends('layouts.frontheader')

@section('content')



<div class="breadcrumb-area">
                <div class="container">
                    <div class="breadcrumb-content">
                        <ul>
                            <li><a href="{{route('index')}}">Home</a></li>
                            <li class="active">Shop Search</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- Li's Breadcrumb Area End Here -->
            <!-- Begin Li's Content Wraper Area -->
            <div class="content-wraper pt-60 pb-60">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-9 order-1 order-lg-2">
                            <!-- Begin Li's Banner Area -->
                            <div class="single-banner shop-page-banner">
                                <a href="{{route('shop')}}">
                                    <img src="{{asset('assets/images/bg-banner/2.jpg')}}" alt="Li's Static Banner">
                                </a>
                            </div>
                            <!-- Li's Banner Area End Here -->
                            <!-- shop-top-bar start -->
                            <div class="shop-top-bar mt-30">
                                <div class="shop-bar-inner">
                                    <div class="product-view-mode">
                                        <!-- shop-item-filter-list start -->
                                        <ul class="nav shop-item-filter-list" role="tablist">
                                            <li role="presentation"><a data-toggle="tab" role="tab" aria-controls="grid-view" href="#grid-view"><i class="fa fa-th"></i></a></li>
                                            <li class="active" role="presentation"><a aria-selected="true" class="active show" data-toggle="tab" role="tab" aria-controls="list-view" href="#list-view"><i class="fa fa-th-list"></i></a></li>
                                        </ul>
                                        <!-- shop-item-filter-list end -->
                                    </div>
                                    <div class="toolbar-amount">
                                        <span>Showing All Item(s) relating to "{{$search}}"</span>
                                    </div>
                                </div>
                                <!-- product-select-box start -->
                                <div class="product-select-box">
                                    <div class="product-short">
                                        <h4 class="mr-4 mt-2">Search Shop</h4>
                                    </div>
                                </div>
                                <!-- product-select-box end -->
                            </div>
                            <!-- shop-top-bar end -->
                            <!-- shop-products-wrapper start -->
                            <div class="shop-products-wrapper">
                                <div class="tab-content">
                                    <div id="grid-view" class="tab-pane fade" role="tabpanel">
                                        <div class="product-area shop-product-area">
                                            <div class="row">
                                            @foreach($data as $d)   
                                                <div class="col-lg-4 col-md-4 col-sm-6 mt-40 mb-40">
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
                                                                    <span class="new-price" style="font-size: 1.3em">{{$d->p_price_regular}}</span>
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
                                    <div id="list-view" class="tab-pane fade product-list-view active show" role="tabpanel">
                                        <div class="row">
                                            <div class="col">
                                            @foreach($data as $d)
                                                <div class="row product-layout-list">
                                                    <div class="col-lg-3 col-md-5 ">
                                                        <div class="product-image">
                                                            <a href="{{url('view-product/'.$d->cat_id.'/'.$d->id)}}">
                                                            <img src="{{asset('assets/uploads/products/'.$d->image)}}" style="width:180px; height:180px;" alt ="Image">
                                                            </a>
                                                            <span class="sticker">New</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-5 col-md-7">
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
                                                                    <br>
                                                                </div>
                                                                <p>{{$d->p_desc_short}}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="shop-add-action mb-xs-30">
                                                            <ul class="add-actions-link">
                                                            <li class="add-cart"><a href="{{url('view-product/'.$d->cat_id.'/'.$d->id)}}">View Product</a></li>
                                            
                                                                <li><a class="quick-view" data-target="#exampleModalCenter" href="{{url('view-product/'.$d->cat_id.'/'.$d->id)}}"><i class="fa fa-eye"></i>Quick view</a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach

                                            </div>
                                        </div>
                                    </div>
                                    <div class="paginatoin-area">
                                        <div class="row">
                                            <div class="col-lg-6 col-md-6">
                                                <p>Showing All Item(s) relating to "{{$search}}"</p>
                                            </div>
                                        
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- shop-products-wrapper end -->
                        </div>
                        <div class="col-lg-3 order-2 order-lg-1">
                            <!--sidebar-categores-box start  -->
                            <div class="sidebar-categores-box mt-sm-30 mt-xs-30">
                                <div class="sidebar-title">
                                    <h2>Categories</h2>
                                </div>
                                <!-- category-sub-menu start -->
                                <div class="category-sub-menu">
                                    <ul>
                                    @foreach($categories as $d)
                                    <li><a href="{{url('view-category/'.$d->id)}} ">{{$d->category_name}}</a></li>
                                    @endforeach

                                    </ul>
                                </div>
                                <!-- category-sub-menu end -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>



@endsection