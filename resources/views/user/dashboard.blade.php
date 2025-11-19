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

<div class="breadcrumb-area">
            <div class="container">
                    <div class="breadcrumb-content">
                        <ul>
                            <li><a href="{{route('index')}}">Home</a></li>
                            <li class="active">Profile</li>
                        </ul>
                    </div>
            </div>
</div>

<div class="container">
    <Br>
    <h2>User Profile</h2>
    <Br>
    <div>

    <div class="table-content table-responsive row">
    <div class="col-4">
    <table class="table">
                                        <thead>
                                            <tr>
                                                <th class="li-product-remove"><a href="{{route('userdashboard')}}">Profile</a></th>
                                                <th class="li-product-thumbnail"><a href="{{route('userorders')}}">Orders</a></th>
                                            </tr>
                                        </thead>
                                    </table>
</div>
</div>

    <div class="border">
        <br>
        <h4 class="ml-4">Welcome, {{ Auth::user()->name }}!</h4>




        <div class="nav-link">
                                    <a  href="{{ route('logout') }}" class="btn btn-danger" onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
        </div>











    <br>
    </div>
    </div>

</div>






@endsection
