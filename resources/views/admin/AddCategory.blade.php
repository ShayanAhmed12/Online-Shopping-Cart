@extends('layouts.adminheader')

@section('content')
<h1>Add Category page</h1>




<div class="container">
<Br>
<div class="card">



    @if(session('msg'))

    <div class="alert alert-dismissable alert-success">
            <strong>{{session('msg')}}</strong>
    </div>
    


    @endif

    <div class="card-header">
        Add Category
    </div>
    <div class="card-body">
    @if(count($errors) > 0)
                            @foreach($errors->all() as $error)
                                <div class="alert alert-danger">{{ $error }}</div>
                            @endforeach
                        @endif
    <form action="{{route('SaveCategory')}}" method="POST">

    @csrf

    <div class="row">
        <div class="col-md-12">
         <div class="form-group">
         <label class="text-secondary">Category Name</label>
            <input type="text" name="category_name" class="form-control" id="exampleFormControlInput1" placeholder="Category Name">
         </div>
     </div>
    </div>
    <div class="row">
        <div class="col-md-12">
        <label class="text-secondary">Category Status</label>
        <select class="form-control" name="category_status">

            <option>Active</option>

            <option>Inactive</option>

        </select>
        </div>
    </div>



    <br>

    <button type="submit" name="btnsubmit" class="btn btn-primary">Add Category</button>
    </div>
     
      </form>

</div>







@endsection