@extends('layouts.adminheader')

@section('content')
<h1>Edit Category page</h1>




<div class="container">
<Br>
<div class="card">



    @if(session('msg'))

    <div class="alert alert-dismissable alert-success">
            <strong>{{session('msg')}}</strong>
    </div>
    


    @endif

    <div class="card-header">
        Edit Category
    </div>
    <div class="card-body">
    <form action="{{route('UpdateCategory',$data->id)}}" method="POST">

    @csrf

    <div class="row">
        <div class="col-md-12">
         <div class="form-group">
            <label class="text-secondary">Category Name</label>
            <input type="text" name="category_name" class="form-control" id="exampleFormControlInput1" placeholder="Product Name" value="{{ $data->category_name}}">
         </div>
     </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="form-group"> 
            <label class="text-secondary">Category Status</label>
            <br>
            <label class="text-dark">Current Status</label>
            @if($data->category_status=='Active')
            <span class="text-success">{{$data->category_status}}</span>
            @elseif($data->category_status=='Inactive')
            <span class="text-danger">{{$data->category_status}}</span>
            @else
            <span class="text-secondary">{{$data->category_status}}</span>
            @endif
            <select class="form-control" name="category_status" value="category_status">

                <option>Active</option>

                <option>Inactive</option>

            </select>
            </div>
        </div>
    </div>




    <br>

    <button type="submit" name="btnsubmit" class="btn btn-primary">Edit Category</button>
    </div>
     
      </form>

</div>







@endsection