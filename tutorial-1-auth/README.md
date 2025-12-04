# Tutorial 1 — Setup Project & Authentication (Register, Login, Logout)

## Tujuan
Membuat project Laravel, setup Sanctum, membuat register/login/logout, seeder admin/user.

## Langkah-langkah (step-by-step)

1. **Buat project Laravel baru**
```bash
composer create-project laravel/laravel coffee-backend
cd coffee-backend
```

2. **Pasang Sanctum**
```bash
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate
```

3. **Update model User**
File: `app/Models/User.php` — tambahkan `HasApiTokens` dan kolom role di `$fillable`.
Contoh:
```php
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name','email','password','role'
    ];
}
```

4. **Migration: tambah kolom role**
Buat migration: `php artisan make:migration add_role_to_users_table --table=users` dan masukkan:
```php
Schema::table('users', function (Blueprint $table) {
    $table->string('role')->default('user')->after('email');
});
```

5. **AuthController**
Buat `app/Http/Controllers/Api/AuthController.php` (isi dapat ditemukan pada root project template).

6. **Routes**
Tambahkan route di `routes/api.php`:
```php
Route::post('/register', [AuthController::class,'register']);
Route::post('/login', [AuthController::class,'login']);
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class,'logout']);
```

7. **Seeder admin & user**
Tambahkan admin dan user sample pada `DatabaseSeeder`.

8. **Test di Postman**
- Register: POST /api/register (name, email, password, password_confirmation)
- Login: POST /api/login -> dapat token
- Gunakan header Authorization: Bearer <token> untuk endpoint protek.

## Files to copy
- app/Http/Controllers/Api/AuthController.php
- database/seeders/DatabaseSeeder.php
- database/migrations/*add_role_to_users_table.php
- README (this file)
