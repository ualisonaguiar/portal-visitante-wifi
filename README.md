# Portal de Visitantes Wi-Fi

Portal de cadastro e autenticação de visitantes para acesso à rede Wi-Fi, desenvolvido com Laravel, MySQL, Bootstrap e Docker.

## Tecnologias utilizadas

- Laravel 13
- PHP 8.4
- Apache
- MySQL 8.4
- Node.js
- Bootstrap 5
- Bootstrap Icons
- jQuery
- Vite
- Docker e Docker Compose

## Pré-requisitos

- Git
- Docker
- Docker Compose

## Instalação e configuração

### 1. Clonar o repositório

```bash
git clone https://github.com/ualisonaguiar/portal-visitante-wifi.git
cd portal-visitante-wifi
```

### 2. Configurar as variáveis de ambiente

Crie o arquivo `.env` a partir do arquivo de exemplo.

```bash
cp .env.example .env
```

Configure as variáveis de ambiente e as credenciais do banco de dados no arquivo `.env`.

### 3. Construir e iniciar os containers

```bash
docker compose up -d --build
```

### 4. Instalar as dependências do Laravel

```bash
docker compose exec portal composer install
```

### 5. Gerar a chave da aplicação

```bash
docker compose exec portal php artisan key:generate --show
```

Copie a chave gerada e atualize a variável `APP_KEY` no arquivo `.env` localizado na raiz do projeto.

Após atualizar o arquivo, reinicie o container para aplicar a configuração.

```bash
docker compose restart portal
```

### 6. Configurar as permissões dos diretórios

```bash
docker compose exec portal chown -R www-data:www-data storage bootstrap/cache
```

```bash
docker compose exec portal chmod -R 775 storage bootstrap/cache
```

### 7. Executar as migrations

Aguarde a inicialização do MySQL e execute o comando para criar as tabelas no banco de dados.

```bash
docker compose exec portal php artisan migrate
```

### 8. Instalar as dependências do Node.js

```bash
docker compose run --rm node npm ci
```

### 9. Compilar os arquivos CSS e JavaScript

```bash
docker compose run --rm node npm run build
```

### 10. Acessar a aplicação

Após concluir a instalação, acesse:

http://localhost

## Comandos úteis

| Descrição                    | Comando                                                 |
| ---------------------------- | ------------------------------------------------------- |
| Iniciar os containers        | `docker compose up -d`                                  |
| Parar os containers          | `docker compose stop`                                   |
| Reiniciar os containers      | `docker compose restart`                                |
| Remover os containers        | `docker compose down`                                   |
| Reconstruir as imagens       | `docker compose up -d --build`                          |
| Verificar os containers      | `docker compose ps`                                     |
| Visualizar os logs           | `docker compose logs -f`                                |
| Acessar o terminal do portal | `docker compose exec portal bash`                       |
| Limpar o cache do Laravel    | `docker compose exec portal php artisan optimize:clear` |
| Executar migrations          | `docker compose exec portal php artisan migrate`        |
| Compilar CSS e JavaScript    | `docker compose run --rm node npm run build`            |

## Atualização do projeto

Para atualizar o projeto após alterações no repositório, execute:

```bash
git pull
docker compose up -d --build
docker compose exec portal composer install
docker compose exec portal php artisan migrate
docker compose run --rm node npm ci
docker compose run --rm node npm run build
docker compose exec portal php artisan optimize:clear
```

## Observações

- Não é necessário instalar PHP, Composer, Node.js ou MySQL na máquina local.
- O serviço Node.js é executado sob demanda para instalação e compilação das dependências do frontend.
- O arquivo `.env` não deve ser versionado no Git.
- A chave `APP_KEY` deve ser gerada somente na instalação inicial.
- Os dados do MySQL são armazenados em um volume persistente do Docker.
- Não execute `docker compose down -v` caso deseje preservar os dados do banco de dados.
- Em ambiente de produção, configure `APP_ENV=production`, `APP_DEBUG=false` e utilize HTTPS.

## Lista de domíníos emails descartáveis

https://raw.githubusercontent.com/disposable-email-domains/disposable-email-domains/main/disposable_email_blocklist.conf
