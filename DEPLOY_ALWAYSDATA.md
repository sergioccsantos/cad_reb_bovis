# Deploy na Alwaysdata

1. Envie o projeto para a conta Alwaysdata, mantendo `config/`, `database/`, `src/` e `views/` fora da pasta pública.
2. Em **Web > Sites**, configure o *Root directory* do site para a pasta `public/` deste projeto.
3. Crie o banco MySQL/MariaDB no painel e importe `database/schema.mysql.sql` pelo phpMyAdmin, selecionando o banco criado.
4. Copie `.env.example` para `.env` na raiz do projeto e preencha `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` e `DB_PASS` com os dados exibidos no painel. Ajuste também `APP_URL` e mantenha `APP_ENV=production`. O `.env` não deve ficar dentro de `public/`.
5. Se o provedor oferecer seleção de versão PHP para o site, escolha PHP 8.2 ou superior e confirme que a extensão PDO para MySQL (`pdo_mysql`) está habilitada.
6. Acesse o domínio e confirme que o painel carrega. A aplicação cria tabelas/listas ausentes ao iniciar; importar o schema antes é seguro.

O SQLite local não é migrado por esses passos. Se precisar levar os registros atuais para produção, faça uma migração separada para MySQL antes de usar o site.
