# Requisitos
- php 8.3 con extensiones comunes a proyectos de Laravel

Mas info:

https://laravel.com/docs/12.x/deployment

- Extension para php con sqlite. Ejemplo para ubuntu 22.04:
`sudo apt install php8.3-sqlite3`

- NodeJS 22 LTS



# Instrucciones

1. `git clone https://github.com/RocioRomano95/tasks`
2. cd luq-tasks
3. `composer install`
4. `npm install && npm run build`
5. Copiar `.env.example` en `.env`
6. `php artisan key:generate`
7. `touch database/database.sqlite`
8. `php artisan migrate:fresh --seed`