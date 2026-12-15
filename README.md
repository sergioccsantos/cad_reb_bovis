# Fazenda Velho Oeste — Gestão Pecuária

Aplicação web responsiva para cadastro e consulta de animais e lotes, mapa de brincos, listas configuráveis e relatórios.

## Requisitos

- PHP 8.2 ou superior com extensões `PDO` e `pdo_sqlite` para execução padrão.
- Python 3.9 ou superior apenas se for usar a importação da planilha.
- A interface usa Bootstrap via CDN; o primeiro acesso requer conexão com a internet para carregar esse CSS.

## Executar com SQLite

Na pasta do projeto, execute:

```powershell
php -S localhost:8000 -t public
```

Abra `http://localhost:8000`. O arquivo `database/fazenda.sqlite` e as listas iniciais são criados automaticamente no primeiro acesso.

## Importar o arquivo Excel

Com `ModeloCadastro_Dados.xlsx` na pasta do projeto:

```powershell
py importar_excel.py
```

É possível indicar outro arquivo e outro destino SQLite:

```powershell
py importar_excel.py "C:\dados\ModeloCadastro_Dados.xlsx" --db "database\fazenda.sqlite"
```

O importador usa somente a biblioteca padrão do Python, importa as abas `Dados_de_Lotes` e `Dados_de_Animais`, interpreta datas do Excel e completa os brincos numéricos com três dígitos. Duplicatas de nome de lote e de número são ignoradas para não substituir cadastros existentes.

## MySQL / MariaDB

Crie o banco `fazenda_mare_mansa` e configure as variáveis de ambiente:

```powershell
$env:DB_DRIVER = "mysql"
$env:DB_HOST = "127.0.0.1"
$env:DB_PORT = "3306"
$env:DB_NAME = "fazenda_mare_mansa"
$env:DB_USER = "root"
$env:DB_PASSWORD = "sua-senha"
```

Ao iniciar o servidor, as tabelas e as listas iniciais são criadas pelo esquema MySQL. O importador fornecido grava em SQLite; para migrar diretamente para MySQL, importe primeiro para SQLite e use uma ferramenta de migração compatível com o seu servidor.

Para publicar na Alwaysdata, consulte [DEPLOY_ALWAYSDATA.md](DEPLOY_ALWAYSDATA.md).

## Módulos

- Painel com indicadores de animais, gênero, lotes, idades e pastos.
- Cadastro e edição de animais e lotes, com exclusão confirmada e vínculo entre registros.
- Pesquisa com filtros combináveis e contadores.
- Mapa de numeração de 001 a 200, expansível até 5.000; clique num número livre para iniciar seu cadastro.
- Relatório para impressão/Salvar PDF e exportação CSV compatível com Excel.
- Listas de gênero, pastos/status, marcas e origens gerenciáveis pela tela **Listas**.

O DDL SQLite está em `database/schema.sql`; o DDL MySQL/MariaDB equivalente está em `database/schema.mysql.sql`.
