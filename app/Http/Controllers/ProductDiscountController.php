<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductDiscountController extends Controller
{
    public function index(){
  return view('admin.discount.create');
    }
    public function manage(){
return view('admin.discount.manage');
    }
}
