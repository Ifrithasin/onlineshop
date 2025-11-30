<div>
    
 <button wire:click="filterByCategory(null)" class="btn btn-md btn btn-info" style="margin-left:760px;margin-bottom:50px;">
               All products</button>

    <div class="home-button d-flex justify-content-between align-items-center">

    @foreach ($categories as $category)
   
              <button wire:click="filterByCategory({{$category->id}})" class="btn btn-md btn btn-info {{$selectedCategory=== $category->id ? 'hot':''}}">
                {{$category->category_name}}</button>
@endforeach
     
</div>
<div class="container px-5 my-5">
                <div class="text-center mb-5">
                    <h2 class="fw-bolder">Pay as you grow</h2>
                    <p class="lead mb-0">With our no hassle pricing plans</p>
                </div>
                <div class="row gx-5 justify-content-center">
                    <!-- Pricing card free-->


                    @foreach($products as $product)
                    <div class="col-lg-6 col-xl-4">
                        <div class="card mb-5 mb-xl-0">
                            <div class="card-body p-5">
                                <div class="product-img">
                        <img src="{{asset('storage/'.$product->images->first() ?->img_path ?? 'demoproduct.png')}}" alt="">

</div>
                                <div class="medium text-uppercase fw-bold text-muted">{{$product->product_name}}</div>
                                <div class="mb-3">
                                    <span class="display-8 fw-bold">{{$product->regular_price}}</span>
                                    <span class="text-muted">Taka</span>
                                </div>
                          
                                 <div class="add-cart-wrap" x-data="{quantity:1}">
                                    <input type="number" min="1" max="{{$product->stock_quantity}}" x-model="quantity" value="1">
                                <div class="d-grid"><a class="btn btn-outline-primary" href="#!" 
                                @click="$dispatch('addToCartFromAnywhere',{productId:{{$product->id}},quantity:quantity})">Add to cart</a></div>
                            </div>
                        </div>
                    </div>
                      @endforeach

                    <!-- Pricing card pro-->
                  

                    <!-- Pricing card enterprise-->
                  





</div>
