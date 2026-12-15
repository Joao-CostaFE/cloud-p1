# Catálogo de Videojogos — TP01 (Programação Web - Servidor I)

- **Tema:** 11 — Videojogos (`jogos` e `estudios`)
- **Aluno:** João Victor Dionisio da Costa
- **Número de aluno:** a22607200
- **Curso:** CTeSP em Desenvolvimento para a Web e Dispositivos Móveis (ISLA Gaia)

## Requisitos

- PHP 8.3+
- Composer
- MySQL

<!-- Passos para preparar e iniciar o projeto-->
## Passos para pôr o projeto a correr

1. Clonar o repositório e entrar na pasta:

   ```bash
   git clone https://github.com/Joao-CostaFE/videojogos.git
   cd videojogos
   ```

2. Instalar as dependências PHP:

   ```bash
   composer install
   ```

3. Criar o ficheiro de ambiente e gerar a chave da aplicação:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Configurar as credenciais do MySQL no `.env` e criar uma base de dados vazia chamada `videojogos`.

5. Criar as tabelas e inserir os dados iniciais:

   ```bash
   php artisan migrate:fresh --seed
   ```

6. Arrancar o servidor local e abrir http://127.0.0.1:8000 no navegador:

   ```bash
   php artisan serve
   ```

## Páginas

- `/jogos` — listagem de jogos com filtro por plataforma (`?plataforma=PS5`, `?plataforma=Xbox Series X`, …)
- `/jogos/{id}` — detalhe de um jogo
- `/estudios` — listagem de estúdios com o número de jogos de cada um
- `/estudios/{id}` — página da relação: um estúdio e os seus jogos

## Declaração do uso de IA

IA foi utilizada nesse projeto com objetivo de:
   - Explicar conceitos que nao estavam bem compreendidos
   - Sugerir como prosseguir com o trabalho, passos e tarefas para conseguir um bom resultado.
   - Revisão de codigo
   - Criaçao/Pesquisa dos dados presentes nos seeders
   
