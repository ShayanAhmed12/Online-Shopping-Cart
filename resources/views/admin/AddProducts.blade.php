@extends('layouts.adminheader')

@section('content')
<h1>Add Product page</h1>




<div class="container">
<Br>
<div class="card">



    @if(session('msg'))

    <div class="alert alert-dismissable alert-success">
            <strong>{{session('msg')}}</strong>
    </div>
    


    @endif

    <div class="card-header">
        Add Product
    </div>
    <div class="card-body">
    <form action="{{route('SaveProducts')}}" method="POST" enctype="multipart/form-data">

    @csrf

    <div class="row">
        <div class="col-md-12">
         <div class="form-group">
            <label class="text-secondary">Product Name</label>
            <input type="text" name="p_name" maxlength="255" class="form-control" id="exampleFormControlInput1" placeholder="Product Name">
         </div>
     </div>
    </div>
    <div class="row">
        <div class="col-md-12">
         <div class="form-group">
            <label class="text-secondary">Product Stock</label>
            <input type="number" name="stock" class="form-control" id="exampleFormControlInput1" placeholder="Product Stock">
         </div>
     </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
            <label class="text-secondary">Product Short Description</label>
          <input type="text" name="p_desc_short" class="form-control" maxlength="255"  id="exampleFormControlInput1" placeholder="Product Short Description">
            </div>
        </div>
    </div>
        <div class="row">
        <div class="col-md-12">
            <div class="form-group">
            <label class="text-secondary">Product Long Description</label>
          <textarea name="p_desc_long" class="form-control" maxlength="2000" id="exampleFormControlInput1" placeholder="Product Long Description"></textarea>
            </div>
        </div>
    </div>
        <div class="row">
        <div class="col-md-12">
            <div class="form-group">
            <label class="text-secondary">Product Regular Price</label>
          <input type="text" name="p_price_regular" class="form-control"  id="exampleFormControlInput1" placeholder="Product Regular Price">
            </div>
        </div>
    </div>
        <div class="row">
        <div class="col-md-12">
            <div class="form-group">
            <label class="text-secondary">Product Sale Price</label>
          <input type="text" name="p_price_sale" class="form-control"  id="exampleFormControlInput1" placeholder="Product Sale Price">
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
    <input type="file" required name="image" class="form-control" accept="image/x-png,image/gif,image/jpeg,image/png,image/jpg" >



    <br>

    <button type="submit" name="btnsubmit" class="btn btn-primary">Add Product</button>
    </div>
     
      </form>

</div>







@endsection