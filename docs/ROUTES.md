# Daftar Route FoodSave

Sumber: `routes/web.php` dan `routes/auth.php`. Cek ulang dengan `php artisan route:list --except-vendor`.

## Publik dan Tamu

| Method | URI | Nama | Controller | Akses |
|---|---|---|---|---|
| GET | `/` | `home` | `HomeController@index` | Publik |
| GET | `/jelajahi` | `catalog.index` | `CatalogController@index` | Publik |
| GET | `/produk/{product}` | `catalog.show` | `CatalogController@show` | Publik |
| GET | `/daftar-mitra` | `register.mitra` | `Auth\MerchantRegistrationController@create` | Tamu |
| POST | `/daftar-mitra` | - | `Auth\MerchantRegistrationController@store` | Tamu |

## Setelah Login (Semua Role)

| Method | URI | Nama | Controller | Akses |
|---|---|---|---|---|
| GET | `/dashboard` | `dashboard` | closure, redirect sesuai role | Login |
| GET | `/profile` | `profile.edit` | `ProfileController@edit` | Login |
| PATCH | `/profile` | `profile.update` | `ProfileController@update` | Login |
| DELETE | `/profile` | `profile.destroy` | `ProfileController@destroy` | Login |

## Konsumen (`role:konsumen`)

| Method | URI | Nama | Controller |
|---|---|---|---|
| GET | `/konsumen` | `konsumen.dashboard` | redirect ke `/` |
| POST | `/konsumen/produk/{product}/pesan` | `konsumen.orders.store` | `Konsumen\OrderController@store` |
| GET | `/konsumen/pesanan` | `konsumen.orders.index` | `Konsumen\OrderController@index` |
| GET | `/konsumen/pesanan/{order}` | `konsumen.orders.show` | `Konsumen\OrderController@show` |

## Mitra (`role:mitra`)

| Method | URI | Nama | Controller |
|---|---|---|---|
| GET | `/mitra` | `mitra.dashboard` | `Mitra\DashboardController@index` |
| GET | `/mitra/products` | `mitra.products.index` | `Mitra\ProductController@index` |
| GET | `/mitra/products/create` | `mitra.products.create` | `Mitra\ProductController@create` |
| POST | `/mitra/products` | `mitra.products.store` | `Mitra\ProductController@store` |
| GET | `/mitra/products/{product}/edit` | `mitra.products.edit` | `Mitra\ProductController@edit` |
| PUT/PATCH | `/mitra/products/{product}` | `mitra.products.update` | `Mitra\ProductController@update` |
| DELETE | `/mitra/products/{product}` | `mitra.products.destroy` | `Mitra\ProductController@destroy` |
| GET | `/mitra/orders` | `mitra.orders.index` | `Mitra\OrderController@index` |
| GET | `/mitra/orders/{order}` | `mitra.orders.show` | `Mitra\OrderController@show` |
| PATCH | `/mitra/orders/{order}` | `mitra.orders.update` | `Mitra\OrderController@update` |
| GET | `/mitra/tagihan` | `mitra.tagihan.index` | `Mitra\TagihanController@index` |
| GET | `/mitra/tagihan/{periode}` | `mitra.tagihan.show` | `Mitra\TagihanController@show` |
| POST | `/mitra/tagihan/{periode}/bukti` | `mitra.tagihan.store` | `Mitra\TagihanController@store` |

`{periode}` berformat `YYYY-MM`.

## Admin (`role:admin`)

| Method | URI | Nama | Controller |
|---|---|---|---|
| GET | `/admin` | `admin.dashboard` | `Admin\DashboardController@index` |
| GET | `/admin/merchants` | `admin.merchants.index` | `Admin\MerchantController@index` |
| GET | `/admin/merchants/{merchant}` | `admin.merchants.show` | `Admin\MerchantController@show` |
| PATCH | `/admin/merchants/{merchant}` | `admin.merchants.update` | `Admin\MerchantController@update` |
| GET | `/admin/settlement` | `admin.settlement.index` | `Admin\SettlementController@index` |
| GET | `/admin/settlement/{payment}` | `admin.settlement.show` | `Admin\SettlementController@show` |
| GET | `/admin/settlement/{payment}/bukti` | `admin.settlement.bukti` | `Admin\SettlementController@bukti` (berkas privat) |
| PATCH | `/admin/settlement/{payment}` | `admin.settlement.update` | `Admin\SettlementController@update` |

## Autentikasi (bawaan Breeze, `routes/auth.php`)

| Method | URI | Nama | Controller | Akses |
|---|---|---|---|---|
| GET | `/register` | `register` | `Auth\RegisteredUserController@create` | Tamu |
| POST | `/register` | - | `Auth\RegisteredUserController@store` | Tamu |
| GET | `/login` | `login` | `Auth\AuthenticatedSessionController@create` | Tamu |
| POST | `/login` | - | `Auth\AuthenticatedSessionController@store` | Tamu |
| GET | `/forgot-password` | `password.request` | `Auth\PasswordResetLinkController@create` | Tamu |
| POST | `/forgot-password` | `password.email` | `Auth\PasswordResetLinkController@store` | Tamu |
| GET | `/reset-password/{token}` | `password.reset` | `Auth\NewPasswordController@create` | Tamu |
| POST | `/reset-password` | `password.store` | `Auth\NewPasswordController@store` | Tamu |
| GET | `/verify-email` | `verification.notice` | `Auth\EmailVerificationPromptController` | Login |
| GET | `/verify-email/{id}/{hash}` | `verification.verify` | `Auth\VerifyEmailController` | Login |
| POST | `/email/verification-notification` | `verification.send` | `Auth\EmailVerificationNotificationController@store` | Login |
| GET | `/confirm-password` | `password.confirm` | `Auth\ConfirmablePasswordController@show` | Login |
| POST | `/confirm-password` | - | `Auth\ConfirmablePasswordController@store` | Login |
| PUT | `/password` | `password.update` | `Auth\PasswordController@update` | Login |
| POST | `/logout` | `logout` | `Auth\AuthenticatedSessionController@destroy` | Login |