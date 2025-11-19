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
        <div class="card " style="overflow-y: scroll;height: 600px;">
        <div class="card-header m-auto">
        All Products
    </div>
    <div class="card-body">
 
    <table class="table align-items-center mb-0">
      <thead>
        <tr>
          <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">ID</th>
          <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Product Image</th>
          <th class="text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Name</th>
          <th class="text-uppercase text-center text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Stock</th>
          <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Regular Price</th>
          <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Sale Price</th>
          <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Category Name</th>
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
          <td class="align-middle text-center text-sm">
                <img src="{{asset('assets/uploads/products/'.$d->image)}}" style="width:100px; height:100px;" alt ="Image">
            </td>
            <td>
            <p class="text-xs text-center text-secondary mb-0">{{$d->p_name}}</p>
          </td>
          <td class="align-middle text-sm">
          @if($d->stock>='10')
            <span class="text-success">{{$d->stock}}</span>
            @elseif($d->stock>'0' and $d->stock<'10')
            <span class="text-warning">{{$d->stock}}</span>
            @elseif($d->stock=='0')
            <span class="text-danger">{{$d->stock}}</span>
            @else
            <span class="text-secondary">{{$d->stock}}</span>
            @endif
          </td>
          <td class="align-middle text-center text-sm">
            <span class="text-secondary">{{$d->p_price_regular}} </span>
          </td>
          <td class="align-middle text-center text-sm">
            <span class="text-secondary">{{$d->p_price_sale}}</span>
          </td>
            <td class="align-middle text-center text-sm">
            <span class="text-secondary">{{$d->category_name}}</span>
            </td>
 
          <td class="align-middle text-center">
            <a href="{{route('EditProducts',$d->id)}}" class="text-secondary font-weight-bold text-xs" data-toggle="tooltip" data-original-title="Edit Product">
              Edit
            </a> | 
            <a href="{{route('DeleteProducts',$d->id)}}" class="text-secondary font-weight-bold text-xs" data-toggle="tooltip" data-original-title="Edit Product">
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