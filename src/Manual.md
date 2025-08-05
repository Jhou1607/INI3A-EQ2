Backend:
cd backend
composer install
cp env.example .env
php artisan migrate
php artisan key:generate
php -S localhost:8000 -t public

Frontend:
cd frontend
npm install
ionic serve

=============================================//=============================================

Precisa baixar esse cacert.pem e deixar exatamente no local onde ele está do computador
no meu era C:\php\extras\ssl\cacert.pem mas pode variar o endereço como o próprio nome do arquivo cacert

Só rodar, no terminaL:
curl -o C:\php\extras\ssl\cacert.pem https://curl.se/ca/cacert.pem

Ou cria o caminho manual e baixa da internet
link de download: https://curl.se/ca/cacert.pem

Depois de fazer isso, é necessário alterar o php.ini, deixe de:
;curl.cainfo =
;openssl.cafile =

Para:

curl.cainfo = C:\php\extras\ssl\cacert.pem
openssl.cafile = C:\php\extras\ssl\cacert.pem


