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
        All Users
    </div>
    <div class="card-body">
  <div class="table-responsive">
    <table class="table align-items-center mb-0">
      <thead>
        <tr>
          <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">ID</th>
          <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">User Name</th>
          <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">User Email</th>
          <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">User Created At</th>
          <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">User Updated At</th>
          <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">User Role</th>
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
            <p class="text-xs text-secondary mb-0">{{$d->name}}</p>
          </td>
          <td>
            <p class="text-xs text-center text-secondary mb-0">{{$d->email}}</p>
          </td>
          <td>
            <p class="text-xs text-center text-secondary mb-0">{{$d->created_at}}</p>
          </td>
          <td>
            <p class="text-xs text-center text-secondary mb-0">{{$d->updated_at}}</p>
          </td>
          <td class="align-middle text-center text-sm">
            @if($d->role=='2')
            <span class="text-danger">Admin</span>
            @elseif($d->role=='1')
            <span class="text-warning">Employee</span>
            @elseif($d->role=='0')
            <span class="text-success">Customer</span>
            @else
            <span class="text-dark">{{$d->Role}}</span>
            @endif
          </td>
          <td class="align-middle text-center">
            <a href="{{route('EditUsers',$d->id)}}" class="text-secondary font-weight-bold text-xs" data-toggle="tooltip" data-original-title="Edit User">
              Update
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