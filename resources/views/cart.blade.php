<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Carrito - Tienda Hardware</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #191970 0%, #000080 100%);
            min-height: 100vh;
        }
        .container {
            background: rgba(255,255,255,0.95);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            margin-top: 2rem;
            margin-bottom: 2rem;
            padding: 2rem;
        }
        h3 {
            color: #191970;
            font-weight: 700;
            margin-bottom: 2rem;
            text-align: center;
        }
        .table {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .table thead th {
            background: linear-gradient(135deg, #191970 0%, #000080 100%);
            color: white;
            border: none;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .table tbody tr {
            transition: background-color 0.3s;
        }
        .table tbody tr:hover {
            background-color: #f8f9fa;
        }
        .table tbody td {
            vertical-align: middle;
            border: none;
        }
        .product-img {
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .qty-input {
            border-radius: 8px;
            border: 2px solid #e9ecef;
            text-align: center;
            font-weight: 600;
        }
        .qty-input:focus {
            border-color: #191970;
            box-shadow: 0 0 0 0.2rem rgba(25,25,112,0.25);
        }
        .btn-danger {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            border: none;
            border-radius: 8px;
            transition: transform 0.2s;
        }
        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220,53,69,0.4);
        }
        .total-section {
            background: linear-gradient(135deg, #191970 0%, #000080 100%);
            color: white;
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            font-size: 1.2rem;
            font-weight: 700;
        }
        .btn-secondary {
            background: #6c757d;
            border: none;
            border-radius: 8px;
            transition: transform 0.2s;
        }
        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(108,117,125,0.4);
        }
        .btn-success {
            background: linear-gradient(135deg, #28a745 0%, #218838 100%);
            border: none;
            border-radius: 8px;
            transition: transform 0.2s;
        }
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40,167,69,0.4);
        }
        .empty-cart {
            text-align: center;
            padding: 3rem;
        }
        .empty-cart i {
            font-size: 4rem;
            color: #6c757d;
            margin-bottom: 1rem;
        }
        .empty-cart .alert {
            background: #f8f9fa;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
        }
    </style>
</head>
<body>
<div class="container">
    <h3><i class="bi bi-cart3 me-2"></i>Tu carrito</h3>

    @if(empty($cart))
        <div class="empty-cart">
            <i class="bi bi-cart-x"></i>
            <div class="alert alert-light">
                <strong>Tu carrito está vacío</strong><br>
                ¡Agrega algunos productos para comenzar!
            </div>
            <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">
                <i class="bi bi-shop me-2"></i>Volver a la tienda
            </a>
        </div>
    @else
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th><i class="bi bi-box-seam me-2"></i>Producto</th>
                    <th><i class="bi bi-cash me-2"></i>Precio</th>
                    <th style="width:120px"><i class="bi bi-dash-circle me-2"></i>Cantidad</th>
                    <th><i class="bi bi-calculator me-2"></i>Subtotal</th>
                    <th><i class="bi bi-gear me-2"></i>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cart as $item)
                <tr data-id="{{ $item['id'] }}">
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" style="width:60px;height:60px;object-fit:cover" class="me-3 product-img">
                            <div>
                                <strong>{{ $item['name'] }}</strong>
                            </div>
                        </div>
                    </td>
                    <td class="fw-semibold">${{ number_format($item['price'],2) }}</td>
                    <td>
                        <input type="number" class="form-control qty-input" min="1" value="{{ $item['qty'] }}" style="width:90px">
                    </td>
                    <td class="item-subtotal fw-semibold">${{ number_format($item['price'] * $item['qty'],2) }}</td>
                    <td>
                        <button class="btn btn-sm btn-danger remove-btn">
                            <i class="bi bi-trash me-1"></i>Eliminar
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="row mt-4">
        <div class="col-md-6">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-lg">
                <i class="bi bi-arrow-left me-2"></i>Seguir comprando
            </a>
        </div>
        <div class="col-md-6">
            <div class="total-section">
                <div class="mb-2">Total a pagar:</div>
                <div style="font-size: 1.5rem;">$<span id="cart-total">{{ number_format($total,2) }}</span></div>
            </div>
            <div class="text-end mt-3">
                <a href="https://s.wompi.sv/339082zkc" class="btn btn-success btn-lg">
                    <i class="bi bi-credit-card me-2"></i>Proceder al pago
                </a>
            </div>
        </div>
    </div>
    @endif
</div>

<script>
document.addEventListener('click', async function(e){
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    if (e.target.matches('.remove-btn')) {
        const row = e.target.closest('tr');
        const id = row.getAttribute('data-id');
        const res = await fetch("{{ route('cart.remove') }}", {
            method: 'POST',
            headers: {'Content-Type':'application/json','X-CSRF-TOKEN': token},
            body: JSON.stringify({ id: parseInt(id) })
        });
        const data = await res.json();
        if (data.success) row.remove();
        document.getElementById('cart-total').textContent = parseFloat(data.cart_total).toFixed(2);
        // actualizar contador si existe en DOM (desde layout/dashboard)
        const countEl = document.getElementById('cart-count');
        if (countEl) countEl.textContent = data.cart_count;
    }

    if (e.target.matches('.qty-input')) return; // handled on change
}, true);

document.addEventListener('change', async function(e){
    if (e.target.matches('.qty-input')) {
        const row = e.target.closest('tr');
        const id = parseInt(row.getAttribute('data-id'));
        const qty = parseInt(e.target.value) || 1;
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        const res = await fetch("{{ route('cart.update') }}", {
            method: 'POST',
            headers: {'Content-Type':'application/json','X-CSRF-TOKEN': token},
            body: JSON.stringify({ id: id, qty: qty })
        });
        const data = await res.json();
        if (data.success) {
            // actualizar subtotal y total
            const price = parseFloat(row.querySelector('td:nth-child(2)').textContent.replace('$',''));
            row.querySelector('.item-subtotal').textContent = '$' + (price * qty).toFixed(2);
            document.getElementById('cart-total').textContent = parseFloat(data.cart_total).toFixed(2);
            const countEl = document.getElementById('cart-count');
            if (countEl) countEl.textContent = data.cart_count;
        }
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
