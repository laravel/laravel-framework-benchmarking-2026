# Laravel framework benchmarking (2026)

See the original [blog post](https://laravel.com/blog/laravel-rust-benchmarks).

Six implementations of the same small JSON API, built for the Laravel Cloud
framework benchmarks. Each uses MySQL and exposes `GET /api/v1/chirps` for a
paginated feed and `GET /api/v1/chirps/{id}` for a single chirp.


| Application | Stack |
| --- | --- |
| [Laravel Rust](laravel-rust/) | Rust with Laravel Rust and its built-in MySQL support. |
| [Laravel PHP](laravel-php/) | Laravel 13 with Eloquent, served by Octane on FrankenPHP. |
| [Beego](beego-go/) | Go with Beego 2, Beego ORM, and `go-sql-driver/mysql`. |
| [Django](django-drf/) | Python with Django 5.2, Django REST Framework, and `mysqlclient`, served by Gunicorn. |
| [Rails](rails/) | Ruby with Rails 8.1, Active Record, `mysql2`, and Kaminari for pagination, served by Puma. |
| [Rocket](rocket/) | Rust with Rocket 0.5 for HTTP and SeaORM for MySQL. |
