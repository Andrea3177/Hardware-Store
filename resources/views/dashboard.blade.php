<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Hardware</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #191970 0%, #000080 100%);
            min-height: 100vh;
        }
        .navbar {
            background: linear-gradient(135deg, #191970 0%, #000080 100%) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
            border-bottom: 3px solid #000080;
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: #191970 !important; /* texto en azul */
        }
        .navbar-brand i {
            color: #ffd700;
        }
        #cart-btn {
            background: #ffd700 !important;
            color: #191970 !important;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        #cart-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255,215,0,0.4);
        }
        .container {
            background: rgba(255,255,255,0.95);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            margin-top: 2rem;
            margin-bottom: 2rem;
            padding: 2rem;
        }
        .search-section {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .input-group .form-control {
            border-radius: 25px 0 0 25px;
            border: 2px solid #e9ecef;
            font-size: 1.1rem;
        }
        .input-group .btn {
            border-radius: 0 25px 25px 0;
            background: linear-gradient(135deg, #191970 0%, #000080 100%);
            border: 2px solid #191970;
            font-weight: 600;
        }
        .form-select {
            border-radius: 25px;
            border: 2px solid #e9ecef;
            font-weight: 600;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            overflow: hidden;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .card-img-top {
            height: 200px;
            object-fit: cover;
            transition: transform 0.3s;
        }
        .card:hover .card-img-top {
            transform: scale(1.05);
        }
        .card-body {
            padding: 1.5rem;
        }
        .card-title {
            color: #191970;
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
        }
        .card-text {
            color: #28a745;
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        .btn-primary {
            background: linear-gradient(135deg, #191970 0%, #000080 100%);
            border: none;
            border-radius: 25px;
            font-weight: 600;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(25,25,112,0.4);
        }
        .product-added {
            background: #28a745 !important;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-tools me-2" color="#191970"></i>Tienda Hardware
            </a>
            <div class="d-flex">
                <a href="{{ route('cart.index') }}" class="btn btn-light" id="cart-btn">
                    <i class="bi bi-cart3 me-2"></i>Carrito (<span id="cart-count">{{ array_sum(array_column(session('cart', []), 'qty') ?: [0]) }}</span>)
                </a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="search-section">
            <div class="row">
                <div class="col-md-6">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="🔍 Buscar productos..." id="search-input">
                        <button class="btn btn-primary" id="search-btn">
                            <i class="bi bi-search me-1"></i>Buscar
                        </button>
                    </div>
                </div>
                <div class="col-md-6 text-end">
                    <select class="form-select w-auto" id="sort-select">
                        <option value="name-asc">📝 Ordenar A-Z</option>
                        <option value="name-desc">📝 Ordenar Z-A</option>
                        <option value="price-asc">💰 Menor precio</option>
                        <option value="price-desc">💰 Mayor precio</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="row" id="products-container">
            @foreach($products as $product)
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4 product-card" data-name="{{ strtolower($product->name) }}" data-price="{{ $product->price }}">
                <div class="card h-100">
                    <img src="{{ $product->image }}" class="card-img-top" alt="{{ $product->name }}">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text mt-auto">${{ number_format($product->price, 2) }}</p>
                        <button class="btn btn-primary w-100 mt-2" onclick="addToCart({{ $product->id }}, this)">
                            <i class="bi bi-cart-plus me-2"></i>Agregar al carrito
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <script>
        async function addToCart(id, btnElement) {
            try {
                const res = await fetch("{{ route('cart.add') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ id })
                });

                const data = await res.json();

                if (data.success) {
                    document.getElementById('cart-count').textContent = data.cart_count;
                    // feedback visual mejorado
                    if (btnElement) {
                        const originalHTML = btnElement.innerHTML;
                        btnElement.innerHTML = '<i class="bi bi-check-circle me-2"></i>Agregado ✓';
                        btnElement.classList.add('product-added');
                        setTimeout(() => {
                            btnElement.innerHTML = originalHTML;
                            btnElement.classList.remove('product-added');
                        }, 1500);
                    }
                } else {
                    alert('No se pudo agregar el producto');
                }
            } catch (e) {
                console.error(e);
                alert('Error al agregar al carrito');
            }
        }

        // Funcionalidad de búsqueda
        document.getElementById('search-input').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const productCards = document.querySelectorAll('.product-card');

            productCards.forEach(card => {
                const productName = card.getAttribute('data-name');
                if (productName.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });

        // Funcionalidad de ordenamiento
        document.getElementById('sort-select').addEventListener('change', function() {
            const sortValue = this.value;
            const container = document.getElementById('products-container');
            const cards = Array.from(document.querySelectorAll('.product-card'));

            cards.sort((a, b) => {
                let aValue, bValue;

                switch(sortValue) {
                    case 'name-asc':
                        aValue = a.getAttribute('data-name');
                        bValue = b.getAttribute('data-name');
                        return aValue.localeCompare(bValue);
                    case 'name-desc':
                        aValue = a.getAttribute('data-name');
                        bValue = b.getAttribute('data-name');
                        return bValue.localeCompare(aValue);
                    case 'price-asc':
                        aValue = parseFloat(a.getAttribute('data-price'));
                        bValue = parseFloat(b.getAttribute('data-price'));
                        return aValue - bValue;
                    case 'price-desc':
                        aValue = parseFloat(a.getAttribute('data-price'));
                        bValue = parseFloat(b.getAttribute('data-price'));
                        return bValue - aValue;
                    default:
                        return 0;
                }
            });

            // Reordenar las tarjetas
            cards.forEach(card => container.appendChild(card));
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
