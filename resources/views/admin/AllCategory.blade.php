@extends('layouts.adminheader')

@section('content')





<div class="container">

@if(session('msg_update'))

<div class="alert alert-dismissable alert-success">
        <strong>{{session('msg_update')}}</strong>
</div>


@endif

@if(session('msg_delete'))

<div class="alert alert-dismissable alert-danger">
        <strong>{{session('msg_delete')}}</strong>
</div>


@endif

        <Br>
        <div class="card">
        <div class="card-header">
        All Category
    </div>
    <div class="card-body">
  <div class="table-responsive">
    <table class="table align-items-center mb-0">
      <thead>
        <tr>
          <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">ID</th>
          <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Category Name</th>
          <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Category Status</th>
          <th class="text-secondary opacity-7 text-center">Action</th>
        </tr>
      </thead>
      <tbody>

        @foreach($data as $d)
        <tr>
          <td>
            <div class="d-flex px-2 py-1">
              <div class="d-flex flex-column justify-content-center">
                <h6 class="mb-0 text-xs">{{$d->id}}</h6>
              </div>
            </div>
          </td>
          <td>
            <p class="text-xs text-secondary mb-0">{{$d->category_name}}</p>
          </td>
          <td class="align-middle text-center text-sm">
            @if($d->category_status=='Active')
            <span class="text-success">{{$d->category_status}}</span>
            @elseif($d->category_status=='Inactive')
            <span class="text-danger">{{$d->category_status}}</span>
            @else
            <span class="text-secondary">{{$d->category_status}}</span>
            @endif
          </td>
          <td class="align-middle text-center">
            <a href="{{route('EditCategory',$d->id)}}" class="text-secondary font-weight-bold text-xs" data-toggle="tooltip" data-original-title="Edit Category">
              Edit
            </a> | 
            <a href="{{route('DeleteCategory',$d->id)}}" class="text-secondary font-weight-bold text-xs" data-toggle="tooltip" data-original-title="Edit Category">
              Delete
            </a> 

          </td>
        </tr>
        @endforeach

            

      </tbody>
    </table>
  </div>
</div>
    </div>
    </div>





@endsection