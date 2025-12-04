# Tutorial 2 — Role Middleware + Category Management

## Tujuan
Membuat middleware IsAdmin, migrations categories & products, CRUD kategori.

## Langkah-langkah (step-by-step)

1. **Migration categories & products**
- `php artisan make:migration create_categories_table`
- `php artisan make:model Product -m`

Contoh migration for categories:
```php
Schema::create('categories', function (Blueprint $table) {
    $table->id();
    $table->string('name')->unique();
    $table->timestamps();
});
```

Example migration for products:
```php
Schema::create('products', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->text('description')->nullable();
    $table->decimal('price',12,2)->default(0);
    $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
    $table->string('image')->nullable();
    $table->timestamps();
});
```

2. **Model Category & Product**
- `app/Models/Category.php` with `$fillable = ['name']`
- `app/Models/Product.php` with `$fillable = ['name','description','price','category_id','image']`

3. **Middleware IsAdmin**
- Create `app/Http/Middleware/IsAdmin.php` and register in Kernel `$routeMiddleware`.

4. **CategoryController**
- index() and store() methods.

5. **ProductController (partial)**
- index() and show() accessible to all authenticated users, store/update/destroy restricted to admin via middleware.

6. **Routes**
Add category and product routes to `routes/api.php`.

7. **Testing**
- Create admin via seeder
- Use Bearer token of admin to create category/product
- Use user token to test product listing

## Files to copy
- app/Http/Middleware/IsAdmin.php
- app/Models/Category.php
- app/Models/Product.php
- app/Http/Controllers/Api/CategoryController.php
- app/Http/Controllers/Api/ProductController.php
- migrations for categories & products
