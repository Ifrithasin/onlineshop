@extends('admin.layouts.layout')
@section('admin_page_title')
Manage subcategory
@endsection
@section('admin_layout')

@if(session('message'))
<div class="alert alert-success">
{{session('message')}}
</div>
@endif
<div class="row">
@if($errors->any())
    <div class="alert alert-warning">
<ul>
@foreach($errors->all() as $error)
<li>{{$error}}</li>
@endforeach
@endif
</div>
</ul>

    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>All categories</h5>
</div>
<div class="card-body">
  


<div class="table-responsive">
    <table class="table">
<thead>
<tr>
<th>ID</th>
<th>SubCategory</th>
<th>Category</th>
<th>Action</th>
</tr>
</thead>


<tbody>
    @foreach($subcategories as $subcat)
  
<tr>
<td>{{$subcat->id}}</td>
<td>{{$subcat->subcategory_name}}</td>
<td>{{$subcat->category->category_name}}</td>
<td><a href="{{route('show.subcat',$subcat->id)}}" class="btn btn-info">Edit</a>             

<form action="{{route('delete.subcat',$subcat->id)}}" method="POST">
    @csrf
    @method('DELETE')
    <input type="submit" value="Delete" class="btn btn-danger">

</form>
</td>
</tr>
@endforeach
</tbody>
</table>

</div>

</div>
</div>
@endsection