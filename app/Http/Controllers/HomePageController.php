<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HomePagesetting;

class HomePageController extends Controller
{

public function index(){
    $homepagesetting=HomePagesetting::with([
'discountedProduct.images',
'featuredProduct1.images',
'featuredProduct2.images'
    ])->first();
    return view('home.index',compact('homepagesetting'));
}

}