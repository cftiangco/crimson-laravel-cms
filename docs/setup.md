# How to setup this project

## Prerequisite
- PHP version: 8.1.2

## Steps
- Clone the repository
- install the packages in PHP and nodejs (for tailwind)
```sh
composer install \
npm install

php artisan db:seed
``
- generate a new .env file
```sh
cp .env.example
```
- Modify the .env file to connect to your database
- Go to navs.blade.php and set the condition to false to display necessary tools