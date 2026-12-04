# Portal de Eventos — ACR

Adaptação direta do ZIP `loja_info(4).zip`, mantendo o layout vermelho e branco, a estrutura MVC, as rotas explícitas, o Breeze e os formulários originais. `Product` passa a `Event`, `Sale` passa a `Ticket`; `Category` e `User` mantêm-se. Foram acrescentados data/hora e local, destaque aleatório, ordenação e contactos para corresponder ao enunciado. A compra é simulada (um registo em `tickets` por compra), sem pagamentos reais. Os eventos e os contactos de exemplo não são reais.

## 1. Preparar o Laragon

Extrai o ZIP para `C:\laragon\www`, numa pasta nova `portal_eventos`. Se já existir uma pasta com esse nome, renomeia a antiga antes de extrair. Abre no VS Code a pasta que contém `artisan` e `composer.json`. Não precisas de criar outro Laravel: o Breeze, as migrations, os models, os controllers e as views já existem.

No Laragon, escolhe PHP 8.4 (conforme a ficha) e carrega em Start All. Usa o Terminal do Laragon ou o terminal do VS Code com PHP e Composer no PATH. Confirma:

```powershell
php -v
composer --version
php -m
```

Deve estar disponível `pdo_mysql`. Para os testes automatizados, também `pdo_sqlite` e `sqlite3`.

## 2. Instalar o projeto

No terminal PowerShell, na pasta do projeto:

```powershell
Copy-Item .env.example .env
composer install
php artisan key:generate
```

O ZIP já contém `public/build` do original, suficiente para começar. Caso faltem os assets ou alteres os ficheiros CSS/JS, utiliza Node compatível com o lockfile (por exemplo, Node 24 atualizado): `npm ci` e `npm run build`. Não precisas de executar `npm run dev` para usar os assets compilados.

## 3. Base de dados — escolher UMA opção

O ZIP original usava Aiven com SSL, não o MySQL local. O novo `.env.example` usa MySQL local por defeito, sem credenciais privadas da aula. Para não misturar com a loja ou com a versão anterior do portal, usa a base nova `portal_eventos_aula_db`.

### A — MySQL local no Laragon

Abre Database no Laragon (normalmente HeidiSQL). Usa a sessão que liga ao MySQL local. Confirma host, porta, utilizador e senha. Se não conseguires entrar pelo HeidiSQL, tens de resolver essa ligação primeiro; o Laravel não altera senhas do MySQL. Não assumes que root não tem senha.

Na sessão local, cria a base (se não existir) numa aba de consultas SQL:

```sql
CREATE DATABASE IF NOT EXISTS portal_eventos_aula_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

No `.env` confirma (ajusta aos dados que funcionam no HeidiSQL):

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portal_eventos_aula_db
DB_USERNAME=root
DB_PASSWORD=
```

Se houver senha, coloca-a entre aspas no `.env` (se tiver caracteres especiais, em particular espaços ou #). Deixa `MYSQL_ATTR_SSL_CA` comentado nesta opção. Se existir outra instalação MySQL na mesma porta, usa a porta da sessão correta.

### B — Aiven (mesmo serviço usado na aula, mas nova base)

No Aiven cria uma base **nova** `portal_eventos_aula_db` na página Databases do teu serviço MySQL (ou via HeidiSQL com uma ligação autenticada que tenha autorização para CREATE DATABASE). Não uses a base da loja. Copia o host, porta, utilizador e senha do painel Aiven (ou do `.env` original se continuarem válidos). No `.env`:

```ini
DB_CONNECTION=mysql
DB_HOST=HOST_DO_AIVEN
DB_PORT=PORTA_DO_AIVEN
DB_DATABASE=portal_eventos_aula_db
DB_USERNAME=UTILIZADOR_DO_AIVEN
DB_PASSWORD="SENHA_DO_AIVEN"
MYSQL_ATTR_SSL_CA="C:/laragon/www/portal_eventos/storage/certs/ca.pem"
```

Substitui todos os valores de exemplo, incluindo o caminho do certificado se a pasta estiver noutro local. O certificado público do serviço original está em `storage/certs/ca.pem`; se usares outro serviço Aiven, descarrega o CA desse serviço e substitui-o. Não publiques o `.env` nem as credenciais no GitHub.

## 4. Criar as tabelas e inserir os seeders (ficha, secções 2.3 e 2.4)

Com a nova base vazia e a ligação configurada:

```powershell
php artisan config:clear
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Abre http://127.0.0.1:8000. `migrate --seed` equivale a `php artisan migrate` seguido de `php artisan db:seed`, comandos da ficha. Só executar os seeders uma vez numa base vazia; os seeders originais inserem registos e não são idempotentes. Se já executaste apenas `migrate` com sucesso numa base vazia, executa `php artisan db:seed` uma vez. `storage:link` disponibiliza as imagens locais submetidas pelo administrador. Se o Windows impedir a criação da ligação simbólica, usa um terminal com privilégios de administrador ou ativa o Modo de Programador.

Apenas para reiniciar os dados de demonstração **da base nova e descartável**, após confirmar DB_DATABASE:

```powershell
php artisan migrate:fresh --seed
```

Atenção: elimina todas as tabelas e dados dessa base. Nunca executar na loja original ou numa base que queres preservar.

## 5. Testar o portal

- Visitante: página inicial, quatro eventos fictícios, detalhes, categorias, filtro, ordenação, destaque e contactos.
- Admin: `admin@portaleventos.pt` / `admin` (conta local, como na aula). Criar, editar e eliminar categorias e eventos; comprar não é permitido.
- Cliente: `client@portaleventos.pt` / `client`. Comprar bilhetes e consultar Os Meus Bilhetes. Não pode editar eventos ou categorias.
- Eventos com bilhetes e categorias com eventos não podem ser eliminados, para manter as relações.
- `php artisan route:list` mostra as rotas. `php artisan test` (com dev dependencies e PDO SQLite) corre os testes de Breeze e os novos testes do portal, numa base SQLite em memória.

## 6. Erro Access denied (1045)

`using password: NO` significa que o Laravel tentou ligar sem senha. Confirma a mesma ligação que funciona no HeidiSQL ou Aiven e altera o `.env`, guarda e executa `php artisan config:clear`. A versão nova usa `SESSION_DRIVER=file`, `CACHE_STORE=file` e `QUEUE_CONNECTION=sync`, para não precisar da base para cache/sessões durante a instalação. Isto não substitui uma ligação MySQL válida. Não executar `cache:clear` para tentar corrigir uma senha errada.

## 7. Publicar (secções 5.2.3.2 e 6 da ficha)

O Dockerfile e `.dockerignore` já estão preparados a partir do exemplo (PHP 8.4, Composer, Node e build dos assets). O Dockerfile usa uma etapa Node separada para compatibilidade com a versão de Vite do ZIP. Não precisas de Docker para testar no Laragon.

- Aiven: configura a opção B e corre as migrations/seeders diretamente nessa base a partir do computador. Para publicação, muda **antes** do primeiro seed as variáveis `DEMO_ADMIN_PASSWORD` e `DEMO_CLIENT_PASSWORD` para senhas fortes privadas e comunica-as ao professor. Se já fizeste seed com senhas de aula numa base remota, altera as senhas dos utilizadores antes de publicar (mudar só o `.env` não muda registos existentes). Não faças seed repetidamente.
- Cloudinary: acrescenta no `.env` `CLOUDINARY_CLOUD_NAME`, `CLOUDINARY_API_KEY`, `CLOUDINARY_API_SECRET`. Mantive o input de imagem original; se as três variáveis estiverem configuradas, o controller envia a imagem para Cloudinary através de upload assinado, após validação de tipo e tamanho. Não é preciso instalar um SDK ou criar um upload preset. Ao apagar/substituir imagens remotas, remove-as manualmente no painel Cloudinary se quiseres libertar espaço. Sem estas variáveis, funciona com armazenamento local, não persistente num Render sem disco.
- GitHub: cria um repositório, carrega os ficheiros do projeto sem `.env`, `vendor` ou `node_modules`. O `.gitignore` já exclui esses itens. Se ainda não inicializaste Git, usa `git init`, `git add .`, `git commit -m "Portal de Eventos"`, `git branch -M main`, `git remote add origin URL_DO_REPOSITORIO` e `git push -u origin main`.
- Render: criar Web Service, selecionar repositório GitHub e linguagem Docker. Copiar para Environment as variáveis necessárias do `.env` (incluindo APP_KEY gerada), `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://URL_DO_RENDER`, as variáveis Aiven e Cloudinary; usar `MYSQL_ATTR_SSL_CA=/var/www/html/storage/certs/ca.pem`. Usar `SESSION_SECURE_COOKIE=true` para HTTPS. Fazer deploy e testar. Não correr `migrate:fresh` no arranque; a base já deve estar preparada. A entrega também exige relatório PDF e dados de acesso, que deves completar com a tua identificação e opções reais.

Verificação efetuada: sintaxe PHP e coerência de nomes, views, rotas, migrations, ficheiros de imagem e arquivo ZIP. Não foi possível executar Composer/Laravel/MySQL nem Docker neste ambiente (Composer e drivers PDO ausentes, rede indisponível), pelo que a execução e o deploy precisam de ser confirmados no teu Laragon e contas de serviços.
