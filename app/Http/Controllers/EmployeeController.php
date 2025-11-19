<?php

namespace App\Http\Controllers;

use App\Models\Orders;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use App\Models\Products;
use App\Models\Categories;

class EmployeeController extends Controller
{
    public function dashboard()
    {

        $orderscount = Orders::count();
        $ordersdata = Orders::where('order_status','<',4)->where('order_status','>',0)->count();



        return view('employee.dashboard',compact('orderscount','ordersdata'));
    }  


    public function EmployeeAllOrders()
    {

        $data = \DB::table('users')
    ->select('*')
    ->join('orders', 'users.id', '=', 'orders.order_user')
    ->whereColumn('orders.order_user','=','users.id')
    ->orderBy('orders.created_at', 'desc')
    ->get();


        return view('employee.EmployeeAllOrders',compact('data'));

    }
    public function EmployeePendingOrders()
    {

        $data = \DB::table('users')
    ->select('*')
    ->join('orders', 'users.id', '=', 'orders.order_user')
    ->whereColumn('orders.order_user','=','users.id')
    ->where('orders.order_status','<',4)
    ->where('orders.order_status','>',0)
    ->orderBy('orders.created_at', 'desc')
    ->get();


        return view('employee.EmployeePendingOrders',compact('data'));

    }

    public function EmployeeCompleteOrders()
    {

        $data = \DB::table('users')
    ->select('*')
    ->join('orders', 'users.id', '=', 'orders.order_user')
    ->whereColumn('orders.order_user','=','users.id')
    ->where('orders.order_status','=',4)
    ->orderBy('orders.created_at', 'desc')
    ->get();


        return view('employee.EmployeeCompletedOrders',compact('data'));

    }
    public function EmployeeDetailOrders($id)
    {

        $orders = Orders::find($id);

        $items = \DB::table('order_items')
        ->select('*')
        ->join('products', 'order_items.product_id', '=', 'products.id')
        ->join('orders', 'order_items.orderid', '=', 'orders.id')
        ->where('order_items.orderid','=',$id)
        ->get();


        return view('employee.EmployeeDetailOrders',compact('orders','items'));
    }
    public function EmployeeUpdateOrders($id)
    {

        $orders = Orders::find($id);

        $items = \DB::table('order_items')
        ->select('*')
        ->join('products', 'order_items.product_id', '=', 'products.id')
        ->join('orders', 'order_items.orderid', '=', 'orders.id')
        ->where('order_items.orderid','=',$id)
        ->get();


        return view('employee.EmployeeUpdateOrders',compact('orders','items'));
    }

    public function EmployeeSaveUpdatedOrders(Request $request, $id)
    {

        $obj = Orders::find($id);
        
        $obj->order_status = $request->order_status;

        $obj->save();

        return redirect(route('EmployeeAllOrders'))->with('msg_update','Order Updated Successfully!');

    }
}
