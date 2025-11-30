@extends('layouts.user')
@section('home')   


<div class="discount-box w-75 d-flex flex-row align-items-center justify-content-center">
<div class="discount w-50 bg-info">
<h1>{{$homepagesetting->discount_percent ?? 'No discount available'}}</h1>
</div>


<div class="second w-25 bg-success">
<div class="part-one">
    <h1>{{$homepagesetting->featuredProduct1->product_name}}</h1>
    <p>{{$homepagesetting->featuredProduct1->regular_price}}</p>
<h2>Sofa</h2>
</div>

<div class="part-two">
    <h1>{{$homepagesetting->featuredProduct2->product_name}}</h1>
    <p>{{$homepagesetting->featuredProduct2->regular_price}}</p>
<h2>Home decor</h2>
</div>
</div>

</div>

@livewire('HomeProductFilterComponent')
@endsection




