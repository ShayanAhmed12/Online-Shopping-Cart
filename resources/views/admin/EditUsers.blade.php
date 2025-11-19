@extends('layouts.adminheader')

@section('content')
<h1>Edit Users page</h1>




<div class="container">
<Br>
<div class="card">



    @if(session('msg'))

    <div class="alert alert-dismissable alert-success">
            <strong>{{session('msg')}}</strong>
    </div>
    


    @endif

    <div class="card-header">
        Edit Users
    </div>
    <div class="card-body">
    <form action="{{route('UpdateUsers',$data->id)}}" method="POST">

    @csrf

    <div class="row">
        <div class="col-md-12">
         <div class="form-group">
            <label class="text-secondary">User Name</label>
            <span class="form-control"  >{{ $data->name}}</span>
         </div>
     </div>
    </div>
    <div class="row">
        <div class="col-md-12">
         <div class="form-group">
            <label class="text-secondary">User Email</label>
            <span class="form-control"  >{{ $data->email}}</span>
         </div>
     </div>
    </div>
    <div class="row">
        <div class="col-md-12">
         <div class="form-group">
            <label class="text-secondary">User Created At</label>
            <span class="form-control"  >{{ $data->created_at}}</span>
         </div>
     </div>
    </div>
    <div class="row">
        <div class="col-md-12">
         <div class="form-group">
            <label class="text-secondary">User Updated At</label>
            <span class="form-control"  >{{ $data->updated_at}}</span>
         </div>
     </div>
    </div>
    <div class="row">
        <div class="col-md-12">
         <div class="form-group">
            <label class="text-secondary">User Role</label>
            <br>
            <td class="align-middle text-center text-sm">
            @if($data->role=='2')
            <span  class="text-danger form-control">Admin</span>
            @elseif($data->role=='1')
            <span class="text-warning form-control">Employee</span>
            @elseif($data->role=='0')
            <span class="text-success form-control">Customer</span>
            @else
            <span class="text-dark">{{$data->Role}}</span>
            @endif
          </td>
         </div>
     </div>
    </div>
    <br>
    <div class="d-flex justify-content-evenly">
    <button class="btn btn-success" name="role" type="submit" value="0">Assign as Customer</button>
    <button class="btn btn-warning" name="role" type="submit" value="1">Assign as Employee</button>
    <button class="btn btn-danger" name="role" type="submit" value="2">Assign as Admin</button>
    </div>
    </div>




    <br>


    </div>
     
      </form>

</div>







@endsection