    1. Odpal bazę danych SQLite
php bin/console doctrine:migrations:migrate

Odaplić seedry - php bin/console doctrine:fixtures:load

    2. BackEnd - Symfony
Otworzyć Terminal 1

W terminalu 
Clone repository z git huba

Jeśli nie jest zainstalowane symphony to: composer install

cd backend

php -S localhost:8000 -t public (serwer działa pod http://localhost:8000/)


FrontEnd jest już zbudowany i znajduje się w `backend/public/spa`.

