<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Add New Product</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.2/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&display=swap');
        
        body {
            font-family: 'Playfair Display', serif;
            background: linear-gradient(135deg, #fff5f5 0%, #fff1f2 100%);
            min-height: 100vh;
        }

        .form-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .input-field {
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
        }

        .input-field:focus {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(251, 113, 133, 0.1);
        }

        .upload-area {
            background: rgba(255, 241, 242, 0.5);
            border: 2px dashed #fecdd3;
            transition: all 0.3s ease;
        }

        .upload-area:hover {
            background: rgba(255, 241, 242, 0.8);
            border-color: #fb7185;
        }

        .submit-btn {
            background: linear-gradient(45deg, #fb7185, #f472b6);
            position: relative;
            overflow: hidden;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        .cancel-btn {
            transition: all 0.3s ease;
        }

        .cancel-btn:hover {
            transform: translateX(-5px);
        }

        .error-box {
            animation: shake 0.5s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .floating-label {
            position: absolute;
            top: 0;
            left: 0;
            padding: 0 10px;
            background: white;
            color: #fb7185;
            font-size: 12px;
            transform: translateY(-50%);
            margin-left: 10px;
        }

        .price-input {
            background: linear-gradient(90deg, #fff1f2 0%, #fff5f5 100%);
        }

        .form-title {
            position: relative;
            display: inline-block;
        }

        .form-title::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, #fb7185, #f472b6);
            border-radius: 3px;
        }
    </style>
</head>

<body class="min-h-screen">
    <div class="container mx-auto px-4 py-12">
        <div class="max-w-3xl mx-auto">
            <!-- Header Section -->
            <div class="text-center mb-12">
                <h1 class="form-title text-5xl font-bold text-rose-800 mb-4">Add New Perfume</h1>
                <p class="text-rose-600 text-lg italic">Create a masterpiece for your collection</p>
            </div>

            <!-- Form Card -->
            <div class="form-card rounded-2xl p-10 mb-8 transform hover:scale-[1.01] transition-all duration-500">
                @if ($errors->any())
                <div class="error-box mb-8 bg-red-50 border-l-4 border-red-500 p-6 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-red-500 text-2xl mr-4"></i>
                        <div>
                            <h4 class="text-red-800 font-semibold text-lg">Please fix the following errors:</h4>
                            <ul class="mt-3 text-red-600 list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                @endif

                <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">

                    <!-- Name Field -->
                    <div class="relative space-y-2">
                        <label class="floating-label">Product Name</label>
                        <div class="input-field p-1 rounded-xl">
                            <input type="text" name="name" 
                                   class="w-full p-4 border-2 border-rose-100 rounded-xl focus:border-rose-300"
                                   value="{{ old('name') }}" 
                                   placeholder="Enter the name of your perfume" required>
                        </div>
                    </div>

                    <!-- Description Field -->
                    <div class="relative space-y-2">
                        <label class="floating-label">Description</label>
                        <div class="input-field p-1 rounded-xl">
                            <textarea name="description" rows="4" 
                                      class="w-full p-4 border-2 border-rose-100 rounded-xl focus:border-rose-300"
                                      placeholder="Describe the essence and notes of your perfume" required>{{ old('description') }}</textarea>
                        </div>
                    </div>

                    <!-- Price Field -->
                    <div class="relative space-y-2">
                        <label class="floating-label">Price</label>
                        <div class="input-field p-1 rounded-xl">
                            <div class="relative">
                                <span class="absolute left-4 top-4 text-rose-500 text-xl">$</span>
                                <input type="number" step="0.01" name="price" 
                                       class="price-input w-full pl-10 p-4 border-2 border-rose-100 rounded-xl focus:border-rose-300"
                                       value="{{ old('price') }}" 
                                       placeholder="0.00" required>
                            </div>
                        </div>
                    </div>

                    <!-- Photo Upload Field -->
                    <div class="space-y-2">
                        <label class="block text-rose-700 font-semibold text-lg">
                            <i class="fas fa-camera mr-2"></i>Product Photo
                        </label>
                        <div class="upload-area rounded-xl p-8 text-center">
                            <input type="file" name="photo" accept="image/*" 
                                   class="w-full cursor-pointer opacity-0 absolute" required>
                            <div class="text-center">
                                <i class="fas fa-cloud-upload-alt text-4xl text-rose-400 mb-4"></i>
                                <p class="text-lg text-rose-600 font-medium">Drag & Drop or Click to Upload</p>
                                <p class="text-sm text-rose-400 mt-2">PNG, JPG, JPEG up to 2MB</p>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex justify-end space-x-6 pt-8">
                        <a href="{{ route('products.index') }}" 
                           class="cancel-btn px-8 py-3 bg-rose-100 text-rose-700 rounded-xl hover:bg-rose-200 flex items-center text-lg">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>
                        <button type="submit" 
                                class="submit-btn px-8 py-3 text-white rounded-xl flex items-center text-lg shadow-lg hover:shadow-xl">
                            <i class="fas fa-plus mr-2"></i>Add Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Add animation to file input
        document.querySelector('input[type="file"]').addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name;
            if (fileName) {
                const uploadArea = this.parentElement;
                uploadArea.querySelector('p').textContent = fileName;
            }
        });

        // Add CSRF token to all AJAX requests
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>
</body>

</html>