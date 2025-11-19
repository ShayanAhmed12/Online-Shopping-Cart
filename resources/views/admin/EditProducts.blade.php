@extends('layouts.adminheader')

@section('content')
<h1>Edit Product page</h1>




<div class="container">
<Br>
<div class="card">



    @if(session('msg'))

    <div class="alert alert-dismissable alert-success">
            <strong>{{session('msg')}}</strong>
    </div>
    


    @endif

    <div class="card-header">
        Edit Product
    </div>
    <div class="card-body">
    <form action="{{route('UpdateProducts',$data->id)}}" method="POST" enctype="multipart/form-data" >

    @csrf

    <div class="row">
        <div class="col-md-12">
         <div class="form-group">
            <label class="text-secondary">Product Name</label>
            <input type="text" name="p_name" maxlength="255" class="form-control" id="exampleFormControlInput1" placeholder="Product Name" value="{{ $data->p_name }}">
         </div>
     </div>
    </div>
    <div class="row">
        <div class="col-md-12">
         <div class="form-group">
            <label class="text-secondary">Product Stock</label>
            <input type="text" name="stock" class="form-control" id="exampleFormControlInput1" placeholder="Product Stock" value="{{$data->stock}}">
         </div>
     </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
            <label class="text-secondary">Product Short Description</label>
          <input type="text" name="p_desc_short" maxlength="255" class="form-control"  id="exampleFormControlInput1" placeholder="Product Short Description" value="{{ $data->p_desc_short }}">
            </div>
        </div>
    </div>
        <div class="row">
        <div class="col-md-12">
            <div class="form-group">
            <label class="text-secondary">Product Long Description</label>
          <textarea name="p_desc_long" class="form-control" maxlength="2000"  id="exampleFormControlInput1" placeholder="Product Long Description" value="">{{ $data->p_desc_long }}</textarea>
            </div>
        </div>
    </div>
        <div class="row">
        <div class="col-md-12">
            <div class="form-group">
            <label class="text-secondary">Product Regular Price</label>
          <input type="text" name="p_price_regular" class="form-control"  id="exampleFormControlInput1" placeholder="Product Price Regular" value="{{ $data->p_price_regular }}">
            </div>
        </div>
    </div>
        <div class="row">
        <div class="col-md-12">
            <div class="form-group">
            <label class="text-secondary">Product Sale Price</label>
          <input type="text" name="p_price_sale" class="form-control"  id="exampleFormControlInput1" placeholder="Product Price Sale" value="{{ $data->p_price_sale }}">
            </div>
        </div>
    </div>

    <label class="text-secondary">Category</label>
    <select class="form-control" name="cat_id">
        <option disabled>Select Product Category</option>

            @foreach($categories as $cat)
            <option value="{{ $cat->id}}">{{$cat->category_name}}</option>
            @endforeach

    </select>
<br>

    <label class="text-secondary">Product Image</label>
    <br>
    @if($data->image)
        <img src="{{asset('assets/uploads/products/'.$data->image)}}" style="width:250px; height:250px;" alt="Image">
    @endif
    <br>
    <input type="file" name="image" class="form-control mt-2" accept="image/x-png,image/gif,image/jpeg,image/png,image/jpg" >

    <br>

    <button type="submit" name="btnsubmit" class="btn btn-primary">Edit Product</button>
    </div>
     
      </form>

</div>







@endsection