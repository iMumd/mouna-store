# Mouna

A small Laravel 12 website that showcases Palestinian pantry products. First practical assignment for the DWEB1337 course.

The data comes from an array inside `ProductController`, so the project needs no database and no Node. The site interface is in Arabic (RTL).

## Getting started

Requirements: PHP 8.2 or newer, and Composer.

```bash
git clone https://github.com/iMumd/mouna-store.git
cd mouna-store
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Then open http://127.0.0.1:8000

To run the tests: `php artisan test`

## Routes

| URL | Name | Description |
| --- | --- | --- |
| `/` | `home` | Home page |
| `/about` | `about` | About us |
| `/contact` | `contact` | Contact us |
| `/faq` | `faq` | FAQ (`Route::view`) |
| `/products` | `products.index` | Product list |
| `/products/{product}` | `products.show` | Product details |
| `/products/category/{name}` | `products.category` | Optional requirement: category filter with `whereIn` |
| Any other URL | `fallback` | 404 page |

## Screenshots

### Home
![Home page](screenshots/1-home.png)

### Product list
![Product list](screenshots/2-products.png)

### Product details
![Product details](screenshots/3-details.png)

### Error page
![404 page](screenshots/4-not-found.png)

### Output of `php artisan route:list --except-vendor`
![Route list](screenshots/5-route-list.png)
