@extends('layouts.app')

@section('title', 'Editar Artículo Deportivo')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 relative z-10 max-w-3xl">
    
    <!-- Page Header -->
    <div class="mb-8">
        <a href="{{ route('admin.products.index') }}" class="text-xs font-bold text-slate-400 hover:text-white transition-colors flex items-center gap-1.5 mb-3">
            <i class="fa-solid fa-arrow-left"></i> VOLVER A LA LISTA
        </a>
        <h1 class="text-3xl font-black tracking-tight text-white">
            EDITAR ARTÍCULO DEPORTIVO
        </h1>
        <p class="text-xs text-slate-400 mt-1">Actualiza los datos del producto, stock o imagen de venta</p>
    </div>

    <!-- Edit Form Card -->
    <div class="glass-panel rounded-3xl p-8 shadow-2xl relative overflow-hidden neon-border-glow">
        <form id="product-form" action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div class="space-y-2 md:col-span-2">
                    <label for="name" class="text-xs font-semibold uppercase tracking-wider text-slate-300 block">Nombre del Producto</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}"
                        class="w-full bg-slate-900/60 border border-slate-800 rounded-xl py-3 px-4 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all"
                        placeholder="Ej. Balón de Baloncesto Spalding" required>
                    <span id="name-error" class="text-xs text-red-400 hidden flex items-center gap-1">
                        <i class="fa-solid fa-circle-info"></i> El nombre del producto es obligatorio
                    </span>
                </div>

                <!-- Barcode -->
                <div class="space-y-2">
                    <label for="barcode" class="text-xs font-semibold uppercase tracking-wider text-slate-300 block">Código de Barras / SKU</label>
                    <input type="text" name="barcode" id="barcode" value="{{ old('barcode', $product->barcode) }}"
                        class="w-full bg-slate-900/60 border border-slate-800 rounded-xl py-3 px-4 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all"
                        placeholder="Ej. 7501025408901" required>
                    <span id="barcode-error" class="text-xs text-red-400 hidden flex items-center gap-1">
                        <i class="fa-solid fa-circle-info"></i> El código de barras es obligatorio
                    </span>
                </div>

                <!-- Price -->
                <div class="space-y-2">
                    <label for="price" class="text-xs font-semibold uppercase tracking-wider text-slate-300 block">Precio de Venta ($)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500">$</span>
                        <input type="number" step="0.01" name="price" id="price" value="{{ old('price', $product->price) }}"
                            class="w-full bg-slate-900/60 border border-slate-800 rounded-xl py-3 pl-8 pr-4 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all"
                            placeholder="0.00" required>
                    </div>
                    <span id="price-error" class="text-xs text-red-400 hidden flex items-center gap-1">
                        <i class="fa-solid fa-circle-info"></i> El precio debe ser mayor a 0.00
                    </span>
                </div>

                <!-- Stock -->
                <div class="space-y-2">
                    <label for="stock" class="text-xs font-semibold uppercase tracking-wider text-slate-300 block">Stock Disponible</label>
                    <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}"
                        class="w-full bg-slate-900/60 border border-slate-800 rounded-xl py-3 px-4 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all"
                        placeholder="0" required>
                    <span id="stock-error" class="text-xs text-red-400 hidden flex items-center gap-1">
                        <i class="fa-solid fa-circle-info"></i> El stock no puede ser negativo
                    </span>
                </div>

                <!-- Image Upload & Preview -->
                <div class="space-y-2 flex flex-col justify-between">
                    <div>
                        <label for="image" class="text-xs font-semibold uppercase tracking-wider text-slate-300 block mb-1">Cambiar Imagen</label>
                        <input type="file" name="image" id="image" accept="image/*"
                            class="w-full bg-slate-900/60 border border-slate-800 rounded-xl py-2 px-3 text-xs text-slate-300 file:mr-4 file:py-1.5 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-indigo-600/20 file:text-indigo-300 hover:file:bg-indigo-600/30 file:cursor-pointer cursor-pointer focus:outline-none">
                        <span id="image-error" class="text-xs text-red-400 hidden flex items-center gap-1">
                            <i class="fa-solid fa-circle-info"></i> Imagen inválida (Formatos: JPG, PNG, WEBP. Máx: 2MB)
                        </span>
                    </div>

                    @if($product->image_path)
                        <div class="mt-2 flex items-center gap-3 p-3 rounded-xl bg-slate-900/60 border border-indigo-950/20">
                            <div class="w-12 h-12 rounded-lg bg-slate-950 overflow-hidden flex-shrink-0">
                                <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <div class="text-[10px] text-slate-400 uppercase font-bold tracking-wider">Imagen actual</div>
                                <div class="text-xs text-slate-300 truncate max-w-[200px]">{{ basename($product->image_path) }}</div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Description -->
                <div class="space-y-2 md:col-span-2">
                    <label for="description" class="text-xs font-semibold uppercase tracking-wider text-slate-300 block">Descripción Detallada</label>
                    <textarea name="description" id="description" rows="4"
                        class="w-full bg-slate-900/60 border border-slate-800 rounded-xl py-3 px-4 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all"
                        placeholder="Describe las características principales del producto, materiales, tamaños, etc..." required>{{ old('description', $product->description) }}</textarea>
                    <span id="description-error" class="text-xs text-red-400 hidden flex items-center gap-1">
                        <i class="fa-solid fa-circle-info"></i> La descripción es obligatoria
                    </span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="pt-6 border-t border-slate-900 flex justify-end space-x-3">
                <a href="{{ route('admin.products.index') }}" 
                    class="px-5 py-3 rounded-xl border border-indigo-950/20 text-slate-300 hover:text-white hover:bg-slate-900/60 text-sm font-semibold transition-all">
                    Cancelar
                </a>
                <button type="submit" 
                    class="cursor-pointer px-6 py-3 rounded-xl bg-gradient-to-r from-indigo-500 to-cyan-500 text-white font-bold text-sm tracking-wide shadow-lg hover:shadow-indigo-500/20 transform hover:-translate-y-0.5 transition-all">
                    Actualizar Producto
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // JS Frontend Form Validation
    const form = document.getElementById('product-form');
    const nameInput = document.getElementById('name');
    const barcodeInput = document.getElementById('barcode');
    const priceInput = document.getElementById('price');
    const stockInput = document.getElementById('stock');
    const imageInput = document.getElementById('image');
    const descInput = document.getElementById('description');

    const nameError = document.getElementById('name-error');
    const barcodeError = document.getElementById('barcode-error');
    const priceError = document.getElementById('price-error');
    const stockError = document.getElementById('stock-error');
    const imageError = document.getElementById('image-error');
    const descError = document.getElementById('description-error');

    form.addEventListener('submit', (e) => {
        let valid = true;

        // Name
        if (nameInput.value.trim().length === 0) {
            nameError.classList.remove('hidden');
            nameInput.classList.add('border-red-500');
            valid = false;
        } else {
            nameError.classList.add('hidden');
            nameInput.classList.remove('border-red-500');
        }

        // Barcode
        if (barcodeInput.value.trim().length === 0) {
            barcodeError.classList.remove('hidden');
            barcodeInput.classList.add('border-red-500');
            valid = false;
        } else {
            barcodeError.classList.add('hidden');
            barcodeInput.classList.remove('border-red-500');
        }

        // Price
        if (parseFloat(priceInput.value) <= 0 || isNaN(parseFloat(priceInput.value))) {
            priceError.classList.remove('hidden');
            priceInput.classList.add('border-red-500');
            valid = false;
        } else {
            priceError.classList.add('hidden');
            priceInput.classList.remove('border-red-500');
        }

        // Stock
        if (parseInt(stockInput.value) < 0 || isNaN(parseInt(stockInput.value))) {
            stockError.classList.remove('hidden');
            stockInput.classList.add('border-red-500');
            valid = false;
        } else {
            stockError.classList.add('hidden');
            stockInput.classList.remove('border-red-500');
        }

        // Description
        if (descInput.value.trim().length === 0) {
            descError.classList.remove('hidden');
            descInput.classList.add('border-red-500');
            valid = false;
        } else {
            descError.classList.add('hidden');
            descInput.classList.remove('border-red-500');
        }

        // Image validation if file selected
        if (imageInput.files.length > 0) {
            const file = imageInput.files[0];
            const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
            const maxSize = 2 * 1024 * 1024; // 2MB

            if (!validTypes.includes(file.type) || file.size > maxSize) {
                imageError.classList.remove('hidden');
                valid = false;
            } else {
                imageError.classList.add('hidden');
            }
        }

        if (!valid) {
            e.preventDefault();
        }
    });

    // Inputs clean errors
    nameInput.addEventListener('input', () => {
        nameError.classList.add('hidden');
        nameInput.classList.remove('border-red-500');
    });
    barcodeInput.addEventListener('input', () => {
        barcodeError.classList.add('hidden');
        barcodeInput.classList.remove('border-red-500');
    });
    priceInput.addEventListener('input', () => {
        priceError.classList.add('hidden');
        priceInput.classList.remove('border-red-500');
    });
    stockInput.addEventListener('input', () => {
        stockError.classList.add('hidden');
        stockInput.classList.remove('border-red-500');
    });
    descInput.addEventListener('input', () => {
        descError.classList.add('hidden');
        descInput.classList.remove('border-red-500');
    });
    imageInput.addEventListener('change', () => {
        imageError.classList.add('hidden');
    });
</script>
@endpush
