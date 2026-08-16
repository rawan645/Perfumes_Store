<!-- resources/views/products/index.blade.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Products</title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
</head>

<body>
    <div class="product_section layout_padding">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <h1 class="product_taital">Our Products</h1>
                    <p class="product_text">incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation</p>
                </div>
            </div>

            <div class="row">
                @foreach($products as $product)
                <div class="col-lg-3 col-sm-6 mb-4">
                    <div class="product_box p-3 rounded-3 shadow" style="background-color: #fff0f3;">
                        <h4 class="bursh_text text-[#d28e8e] text-xl font-serif">{{ $product->name }}</h4>
                        <p class="lorem_text text-sm text-gray-600">{{ $product->description }}</p>
                        <img src="{{ asset('storage/' . $product->photo) }}" class="image_1 w-full h-48 object-cover rounded-xl my-2">

                        <div class="btn_main flex justify-between items-center mt-3">
                            <form method="POST" action="{{ route('buy.now', $product->id) }}">
                                @csrf
                                <button type="submit" class="bg-[#f4c2c2] hover:bg-[#f7a8a8] text-white py-1 px-3 rounded-lg shadow text-sm">
                                    Buy Now
                                </button>
                            </form>
                            <h3 class="price_text text-[#a76c6c] font-semibold">Price ${{ number_format($product->price, 2) }}</h3>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="seemore_bt"><a href="#">See More</a></div>
        </div>
    </div>
</body>

</html>