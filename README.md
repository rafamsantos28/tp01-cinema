# Razonne+ · TP01 de Programação Web - Servidor I

Site público do catálogo de filmes da Razonne+ (a minha plataforma de streaming), feito em Laravel para o Trabalho Prático 01. Os filmes, cartazes e fundos vêm do catálogo da Razonne+; os realizadores foram acrescentados para a relação 1:N.

- **Tema:** 9 · Cinema
- **Aluno:** Rafael Santos · n.º a22507996
- **Curso:** CTeSP em Desenvolvimento Web e Dispositivos Móveis (DWDM), ISLA Gaia · 2026-2027

## O que tem

| Página | Endereço | Rota |
| --- | --- | --- |
| Início | `/` | `inicio` |
| Listagem de filmes, com filtro por género | `/filmes?genero=Thriller` | `filmes.index` |
| Detalhe de um filme | `/filmes/{id}` | `filmes.show` |
| Lista de realizadores | `/realizadores` | `realizadores.index` |
| Um realizador e os seus filmes (página da relação) | `/realizadores/{slug}` | `realizadores.show` |

Qualquer endereço desconhecido, ou um filme ou realizador que não existe, dá a página 404.

**Base de dados:** duas tabelas, `realizadores` (o lado «um») e `filmes` (o lado «muitos»), ligadas pela chave estrangeira `filmes.realizador_id`. Como o Laravel faria o plural em inglês (`realizadors`), o modelo `Realizador` usa `#[Table('realizadores')]`.

## Como pôr o projecto a correr

Precisa de PHP 8.4, Composer e MySQL (por exemplo o do XAMPP).

1. Clonar o repositório e entrar na pasta:

   ```bash
   git clone https://github.com/rafamsantos28/tp01-cinema.git
   cd tp01-cinema
   ```

2. Instalar as dependências:

   ```bash
   composer install
   ```

3. Criar o ficheiro `.env` a partir do exemplo:

   ```bash
   cp .env.example .env
   ```

   Se o MySQL tiver palavra-passe, pô-la em `DB_PASSWORD` no `.env`.

4. Gerar a chave da aplicação:

   ```bash
   php artisan key:generate
   ```

5. Criar a base de dados `tp01_cinema` no MySQL (no phpMyAdmin, ou na linha de comandos):

   ```sql
   CREATE DATABASE tp01_cinema CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

6. Criar as tabelas e preencher com os dados de exemplo:

   ```bash
   php artisan migrate:fresh --seed
   ```

7. Arrancar o servidor:

   ```bash
   php artisan serve
   ```

8. Abrir http://127.0.0.1:8000 no navegador.

## Declaração de uso de IA

Usei uma ferramenta de IA generativa (Claude, da Anthropic) para me ajudar a gerar o código deste projecto, os textos dos seeders e este README, como o enunciado permite. Revi o código, testei o projecto no meu computador e sou responsável pelo que é entregue.
