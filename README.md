Para rodar o projeto deve ter instalado em sua máquina o docker e docker-compose e rodar os comandos abaixo após clonar o projeto:

# PROJETO DESENVOLVIDO PARA FINS DE TESTES DE CONHECIMENTO

cp .env.example .env
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate:fresh --seed
docker compose exec app npm install && npm run build

O projeto conta com a criação de um usuário via seeder e pode ser usado para fins de testes:
'email' => 'admin@email.com',
'password' => 'password'
