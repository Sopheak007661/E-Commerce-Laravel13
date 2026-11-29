<x-app-layout>
    <section class="relative bg-gray-100 overflow-hidden">
        <div class="swiper-container main-slider h-[500px] lg:h-[600px]">
            <div class="swiper-wrapper">
                @foreach ($brands as  $brand)
                    @if($brand->slug =="stabuck" || $brand->slug =="msi")
                    <div class="swiper-slide flex items-center justify-center">
                        <div class="container mx-auto px-4 grid lg:grid-cols-2 gap-8 items-center h-full">
                            <div class="text-center lg:text-left space-y-4 animate-fadeIn">
                                <h2 class="text-4xl lg:text-6xl font-bold text-gray-800 leading-tight">New Brand <br /> Popular in daily</h2>
                                <p class="text-lg text-gray-600">{{$brand->name}}</p>
                                <a href="#" class="inline-block bg-primary text-white px-8 py-3 rounded hover:bg-blue-600 transition shadow-lg mt-4">Purchase Now</a>
                            </div>
                            <div class="hidden lg:block">
                                <img src="{{asset('uploads/brands/thumbnails')}}/{{$brand->image}}" alt="{{$brand->name}}" class="mx-auto" />
                            </div>
                        </div>
                    </div>
                    @endif
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <form id="form-filter" method="GET" action="{{route('shop.index')}}"></form>
        <div class="container mx-auto px-4">
            <h2 class="text-2xl font-bold mb-10 text-center uppercase tracking-widest text-gray-800">Popular Categories</h2>
            <div class="swiper-container category-slider overflow-hidden">
                <div class="swiper-wrapper pb-10">
                    <ul class="space-y-3 hidden">
                        @foreach ($categories as $category )
                            <li class="flex items-center">
                                <label class="flex items-center cursor-pointer hover:text-primary">
                                    <input form="form-filter" type="checkbox"  name="category[]"  value="{{$category->id}}" class="custom-checkbox peer hidden filter-checkbox " {{in_array($category->id,(array) request('category',[])) ? 'checked' : ''}} >
                                    <div class="w-4 h-4 border  border-gray-300 rounded mr-3 flex items-center justify-center bg-white transition peer-checked:bg-primary peer-checked:border-primary text-transparent peer-checked:text-white">
                                        <i class="fa fa-check text-[10px]"></i>
                                    </div>
                                    {{$category->name}} ({{$category->products_count}})
                                </label>
                            </li>
                        @endforeach
                    </ul>
                    @foreach ($categories as $category )
                        <div class="swiper-slide text-center group">
                            <a href="{{route('shop.index', ['category' => [$category->id]])}}"  class="block bg-white rounded-2xl p-6 transition-all duration-300 border border-transparent hover:border-gray-100 hover:shadow-2xl hover:-translate-y-2">
                                <img src="{{asset('uploads/categories/thumbnails')}}/{{$category->image}}"
                                    class="mx-auto w-24 h-24 object-contain opacity-80 group-hover:opacity-100 transition-opacity duration-300"
                                    alt="{{$category->name}}">
                            </a>
                            <h4 class="mt-5 font-semibold text-gray-600 group-hover:text-primary transition-colors uppercase text-xs tracking-widest">
                                {{$category->name}}
                            </h4>
                        </div>
                    @endforeach
                    
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section>

    <section class="py-10 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-6 border rounded-lg hover:shadow-md transition">
                    <img src="assets/images/delivery.jpg" alt="Free Shipping" class="mx-auto mb-4 h-16" />
                    <h3 class="text-xl font-bold mb-2">Free Shipping</h3>
                    <p class="text-sm text-gray-500">Get 10% cash back, free shipping, free returns, and more at 1000+ top retailers!</p>
                </div>
                <div class="text-center p-6 border rounded-lg hover:shadow-md transition">
                    <img src="assets/images/payment.jpg" alt="Safe Payment" class="mx-auto mb-4 h-16" />
                    <h3 class="text-xl font-bold mb-2">Safe Payment</h3>
                    <p class="text-sm text-gray-500">Get 10% cash back, free shipping, free returns, and more at 1000+ top retailers!</p>
                </div>
                <div class="text-center p-6 border rounded-lg hover:shadow-md transition">
                    <img src="assets/images/message.jpg" alt="Online Support" class="mx-auto mb-4 h-16" />
                    <h3 class="text-xl font-bold mb-2">Online Support</h3>
                    <p class="text-sm text-gray-500">Get 10% cash back, free shipping, free returns, and more at 1000+ top retailers!</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-12 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl font-bold text-center text-gray-800 mb-10 uppercase tracking-widest">Our Brands</h2>

            <div class="grid grid-cols-2 md:grid-cols-5 gap-8 items-center">
                 <ul class="space-y-3 hidden">
                        @foreach ($brands as $brand )
                            <li class="flex items-center">
                                <label class="flex items-center cursor-pointer hover:text-primary">
                                    <input form="form-filter" type="checkbox" name="brand[]" value="{{$brand->id}}" class="custom-checkbox peer hidden filter-checkbox " {{in_array($brand->id,(array) request('brand',[])) ? 'checked' : ''}} >
                                    <div class="w-4 h-4 border  border-gray-300 rounded mr-3 flex items-center justify-center bg-white transition peer-checked:bg-primary peer-checked:border-primary text-transparent peer-checked:text-white">
                                        <i class="fa fa-check text-[10px]"></i>
                                    </div>
                                    {{$brand->name}} ({{$brand->products_count}})
                                </label>
                            </li>
                        @endforeach
                </ul>
                @foreach ($brands as $brand )
                    <a href="{{route('shop.index',['brand'=>[$brand->id]])}}" class="flex flex-col items-center group">
                        <div class="w-32 h-32 flex items-center justify-center p-4 rounded-xl grayscale group-hover:grayscale-0 group-hover:shadow-xl group-hover:bg-white transition-all duration-300 border border-transparent group-hover:border-gray-100">
                            <img src="{{asset('uploads/brands/thumbnails')}}/{{$brand->image}}" alt="{{$brand->name}}" class="max-h-full max-w-full object-contain">
                        </div>
                        <p class="mt-4 text-sm font-semibold text-gray-500 group-hover:text-primary transition-colors uppercase tracking-wider text-center">
                            {{$brand->name}}
                        </p>
                    </a>
                @endforeach

            </div>
        </div>
    </section>

    <section class="py-16">
        <h2 class="text-3xl font-bold text-center mb-10">New Products</h2>
        <div class="container px-4 mx-auto grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-20 ">
            @foreach($products as $product)
                
                    <div class="flex flex-col">
                        <div class="relative overflow-hidden bg-gray-100 rounded-lg">
                            <a href="{{route('shop.product.details',$product->slug)}}">
                                <img src="{{asset('uploads/products/thumbnails')}}/{{$product->image}}" alt="{{$product->name}}" class="w-full h-[300px] object-cover transition duration-500 group-hover:scale-105" />
                            </a>
                            <div class="absolute top-4 right-4 flex flex-col space-y-2 opacity-0 group-hover:opacity-100 transition duration-300 transform translate-x-4 group-hover:translate-x-0">
                                <button class="w-10 h-10 bg-white rounded-full shadow hover:bg-primary hover:text-white flex items-center justify-center transition"><i class="fas fa-search"></i></button>
                                <button class="w-10 h-10 bg-white rounded-full shadow hover:bg-primary hover:text-white flex items-center justify-center transition"><i class="fas fa-shopping-bag"></i></button>
                                <button class="w-10 h-10 bg-white rounded-full shadow hover:bg-primary hover:text-white flex items-center justify-center transition"><i class="fas fa-heart"></i></button>
                            </div>
                        </div>
                        <div class="mt-4 text-center">
                            <h4 class="text-lg font-medium hover:text-primary transition"><a href="details.php">{{$product->name}}</a></h4>
                            <div class="flex justify-center items-center space-x-2 mt-1">
                                <span class="text-primary font-bold">{{$product->regular_price}}</span>
                                <span class="text-gray-400 line-through text-sm">{{$product->sale_price}}</span>
                            </div>
                        </div>
                    </div>
                    
            @endforeach
        </div>
    </section>
  

    <section class="py-16 bg-gray-100 overflow-hidden">
        <div class="container mx-auto px-4">
            @foreach ($new_products as $product )
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-6">
                    <h2 class="text-4xl font-bold">{{$product->name}} Collection <span class="text-primary">50%</span> Off</h2>
                    <p class="text-gray-600 leading-relaxed">
                        {{$product->information}}
                    </p>

                        <div class="flex space-x-4 text-center" id="countdown-timer">
                        <div class="bg-white p-4 rounded shadow w-20">
                            <span class="block text-2xl font-bold text-primary" id="days">00</span>
                            <span class="text-xs text-gray-500 uppercase">Days</span>
                        </div>
                        <div class="bg-white p-4 rounded shadow w-20">
                            <span class="block text-2xl font-bold text-primary" id="hours">00</span>
                            <span class="text-xs text-gray-500 uppercase">Hrs</span>
                        </div>
                        <div class="bg-white p-4 rounded shadow w-20">
                            <span class="block text-2xl font-bold text-primary" id="minutes">00</span>
                            <span class="text-xs text-gray-500 uppercase">Mins</span>
                        </div>
                        <div class="bg-white p-4 rounded shadow w-20">
                            <span class="block text-2xl font-bold text-primary" id="seconds">00</span>
                            <span class="text-xs text-gray-500 uppercase">Secs</span>
                        </div>
                    </div>

                    <a href="{{route('shop.index')}}" class="inline-block bg-primary text-white px-8 py-3 rounded hover:bg-blue-600 transition shadow-lg">Shop Now</a>
                </div>
                    <div class="relative">
                        <img src="{{asset('uploads/products/thumbnails')}}/{{$product->image}}" alt="{{$product->name}}" class="relative z-10 w-full max-w-md mx-auto" />
                    </div>
            </div>
             @endforeach
        </div>
    </section>

    <section class="py-16 mb-8">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-end mb-8">
                <h2 class="text-2xl font-bold">Featured Products</h2>
                <div class="flex space-x-2">
                    <button class="feat-prev w-10 h-10 rounded-full border border-gray-300 hover:bg-primary hover:border-primary hover:text-white transition flex items-center justify-center"><i class="fa-solid fa-angle-left text-xl"></i></button>
                    <button class="feat-next w-10 h-10 rounded-full border border-gray-300 hover:bg-primary hover:border-primary hover:text-white transition flex items-center justify-center"><i class="fa-solid fa-angle-right text-xl"></i></button>
                </div>
            </div>

            <div class="swiper featured-slider overflow-hidden">
                <div class="swiper-wrapper">
                    @foreach ($products_featured as $product )
                    <div class="swiper-slide">
                        <div class="group text-center">
                            <div class="overflow-hidden rounded bg-gray-100 mb-4 relative">
                                <a href="{{route('shop.product.details',$product->slug)}}"><img src="{{asset('uploads/products/thumbnails')}}/{{$product->image}}" class="w-full object-cover group-hover:scale-105 transition duration-500" alt="{{$product->name}}"></a>
                            </div>
                            <h4 class="font-medium"><a href="{{route('shop.product.details',$product->slug)}}">{{$product->name}}</a></h4>
                            <p class="text-primary font-bold">${{$product->sale_price}}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <script>
        new Swiper('.featured-slider', {
            slidesPerView: 1,
            spaceBetween: 20,
            loop: false,
            navigation: {
                nextEl: '.feat-next',
                prevEl: '.feat-prev',
            },
            breakpoints: {
                640:  { slidesPerView: 2 },
                768:  { slidesPerView: 3 },
                1024: { slidesPerView: 4 },
            },
        });
    </script>
</x-app-layout>