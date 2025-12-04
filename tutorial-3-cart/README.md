# Tutorial 3 — Cart (Keranjang Belanja)

## Tujuan
Membuat fitur keranjang: tambah, lihat, update qty, hapus item.

## Langkah-langkah (step-by-step)

1. **Migration carts & cart_items**
Example (simple cart table):
`php artisan make:migration create_carts_table`
But in this tutorial we use a single `cart_items` table linked to user:

Example migration for cart_items:
```php
Schema::create('cart_items', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->foreignId('product_id')->constrained()->cascadeOnDelete();
    $table->integer('qty')->default(1);
    $table->timestamps();
});
```

2. **Model CartItem**
`app/Models/CartItem.php` with `$fillable = ['user_id','product_id','qty']` and relation to product.

3. **CartController Methods**
- add(Request): add or update existing item
- list(Request): list user cart with product relation and subtotal per item
- updateQty(Request, id): change qty
- deleteItem(Request, id): remove item

4. **Routes**
```
Route::post('/cart/add', [CartController::class,'add']);
Route::get('/cart', [CartController::class,'list']);
Route::put('/cart/{id}', [CartController::class,'updateQty']);
Route::delete('/cart/{id}', [CartController::class,'deleteItem']);
```
(all inside auth:sanctum group)

5. **Testing in Postman (step-by-step)**
- Login -> get token
- POST /api/cart/add {product_id, qty}
- GET /api/cart
- PUT /api/cart/{id} {qty}
- DELETE /api/cart/{id}

## Files to copy
- database/migrations/*create_cart_items_table.php
- app/Models/CartItem.php
- app/Http/Controllers/Api/CartController.php
