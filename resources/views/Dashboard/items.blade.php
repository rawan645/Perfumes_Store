<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Product List</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.2/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .product-image {
            width: 120px;
            height: 150px;
            object-fit: contain;
            border-radius: 0.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            background-color: #fff;
            padding: 0.5rem;
        }

        .product-image:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        th {
            background: #fff1f2;
            padding: 1rem;
            font-weight: 600;
            text-align: left;
            border-bottom: 2px solid #fecdd3;
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid #fecdd3;
            vertical-align: middle;
        }

        tr:hover {
            background-color: #fff1f2;
        }

        .add-button {
            background: linear-gradient(45deg, #fb7185, #f472b6);
            transition: all 0.3s ease;
        }

        .add-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(251, 113, 133, 0.2);
        }
    </style>
</head>

<body class="bg-[#fdf6f0] text-[#403535] font-serif p-8">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-4xl font-bold text-rose-800">Products</h1>
            <a href="{{ route('products.create') }}" class="add-button text-white font-semibold py-3 px-6 rounded-xl shadow-md flex items-center">
                <i class="fas fa-plus mr-2"></i>Add New Product
            </a>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-lg">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Price</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                        <tr class="transition-colors duration-200">
                            <td>
                                @if($product->photo)
                                    <img src="{{ asset('storage/' . $product->photo) }}" 
                                         alt="{{ $product->name }}" 
                                         class="product-image"
                                         onerror="this.src='{{ asset('images/spiced-drift.jpg') }}'">
                                @else
                                    <img src="{{ asset('images/spiced-drift.jpg') }}" 
                                         alt="Default Product Image" 
                                         class="product-image">
                                @endif
                            </td>
                            <td class="font-semibold">{{ $product->name }}</td>
                            <td>{{ Str::limit($product->description, 50) }}</td>
                            <td class="font-semibold text-rose-600">${{ number_format($product->price, 2) }}</td>
                            <td>{{ $product->created_at->format('Y-m-d') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 text-gray-500">
                                <i class="fas fa-box-open text-4xl mb-4"></i>
                                <p>No products found.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>