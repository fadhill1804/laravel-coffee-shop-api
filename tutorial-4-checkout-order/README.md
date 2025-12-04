# Tutorial 4 — Checkout & Orders

## Tujuan
Membuat checkout process: convert cart into order, create order_items, clear cart, list orders.

## Langkah-langkah (step-by-step)

1. **Migrations orders & order_items**
Example:
```php
Schema::create('orders', function (Blueprint $t) {
    $t->id();
    $t->foreignId('user_id')->constrained()->cascadeOnDelete();
    $t->decimal('total',12,2)->default(0);
    $t->string('payment_method')->nullable();
    $t->enum('status',['pending','paid','cancelled'])->default('pending');
    $t->timestamps();
});
```

Order items:
```php
Schema::create('order_items', function (Blueprint $t) {
    $t->id();
    $t->foreignId('order_id')->constrained()->cascadeOnDelete();
    $t->foreignId('product_id')->constrained()->cascadeOnDelete();
    $t->integer('qty');
    $t->decimal('price',12,2);
    $t->timestamps();
});
```

2. **Model Order & OrderItem**
Add relations: Order->items, OrderItem->product

3. **CheckoutController**
- checkout(Request): collect cart items, calculate total, create order, create order_items, delete cart items, return order data.
- myOrders(Request): return orders for logged-in user including items.

4. **Routes**
```
Route::post('/checkout', [CheckoutController::class,'checkout']);
Route::get('/orders', [OrderController::class,'index']);
Route::get('/orders/{order}', [OrderController::class,'show']);
```

5. **Testing**
- Add items to cart
- POST /api/checkout {payment_method}
- GET /api/orders -> confirm order created and cart is empty

## Files to copy
- migrations for orders & order_items
- app/Models/Order.php
- app/Models/OrderItem.php
- app/Http/Controllers/Api/CheckoutController.php
- app/Http/Controllers/Api/OrderController.php
