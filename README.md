# DevBlog API

Este projeto é uma API em Laravel para um blog simples, com autenticação via Sanctum e endpoints públicos e administrativos. A documentação abaixo explica o que cada controller faz, quais endpoints existem e como eles podem ser utilizados.


## Estrutura dos controllers principais

### AuthController

Responsável por tudo relacionado à autenticação.

Funções:
- cadastrar novos usuários;
- fazer login;
- validar um token autenticado.

Arquivos relacionados:
- app/Http/Controllers/AuthController.php
- routes/api.php

### PostController

Responsável por expor os posts públicos do blog.

Funções:
- listar posts publicados;
- buscar um post por slug;
- buscar posts relacionados por tags.

Arquivo:
- app/Http/Controllers/PostController.php

### AdminController

Responsável por operações administrativas do blog.

Funções:
- listar posts do usuário autenticado;
- buscar um post específico do usuário;
- excluir um post;
- criar um novo post com tags e imagem de capa.

Arquivo:
- app/Http/Controllers/AdminController.php

## Autenticação

A autenticação desta API usa Laravel Sanctum. Quando um usuário faz login ou se cadastra, a API retorna um token. Esse token deve ser enviado no header Authorization nas rotas protegidas.

Exemplo:

```http
Authorization: Bearer SEU_TOKEN
```

## Endpoints da API

Todos os endpoints da API ficam sob o prefixo /api.

## Endpoints públicos

### 1. Listar posts públicos

Endpoint:

```http
GET /api/posts
```

Descrição:
- retorna os posts com status PUBLISHED;
- a resposta contém uma lista de posts e a página atual.

Exemplo com cURL:

```bash
curl http://localhost:8000/api/posts
```

### 2. Buscar um post por slug

Endpoint:

```http
GET /api/posts/{slug}
```

Descrição:
- retorna os detalhes de um post específico;
- só funciona se o post estiver publicado.

Exemplo:

```bash
curl http://localhost:8000/api/posts/meu-post
```

### 3. Buscar posts relacionados

Endpoint:

```http
GET /api/posts/{slug}/related
```

Descrição:
- retorna posts relacionados com base nas tags do post atual.

## Endpoints de autenticação

### 4. Cadastro de usuário

Endpoint:

```http
POST /api/auth/signup
```

Campos esperados:

```json
{
  "name": "João Silva",
  "email": "joao@email.com",
  "password": "123456"
}
```

Resposta:

```json
{
  "user": {
    "id": 1,
    "name": "João Silva",
    "email": "joao@email.com"
  },
  "token": "token-gerado"
}
```

### 5. Login

Endpoint:

```http
POST /api/auth/signin
```

Campos esperados:

```json
{
  "email": "joao@email.com",
  "password": "123456"
}
```

Resposta:

```json
{
  "user": {
    "id": 1,
    "name": "João Silva",
    "email": "joao@email.com"
  },
  "token": "token-gerado"
}
```

### 6. Validar token

Endpoint:

```http
POST /api/auth/validate
```

Descrição:
- valida se o token enviado é válido;
- retorna os dados do usuário autenticado.

Exemplo:

```bash
curl -X POST http://localhost:8000/api/auth/validate \
  -H "Authorization: Bearer SEU_TOKEN"
```

## Endpoints administrativos

Esses endpoints exigem autenticação via Sanctum.

### 7. Listar posts do usuário autenticado

Endpoint:

```http
GET /api/admin/posts
```

Descrição:
- retorna os posts criados pelo usuário logado.

### 8. Buscar um post do usuário autenticado

Endpoint:

```http
GET /api/admin/posts/{slug}
```

Descrição:
- retorna um post específico pertencente ao usuário autenticado.

### 9. Excluir um post

Endpoint:

```http
DELETE /api/admin/posts/{slug}
```

Descrição:
- remove um post pertencente ao usuário autenticado.

### 10. Criar um novo post

Endpoint:

```http
POST /api/admin/posts
```

Campos esperados:

```json
{
  "title": "Meu novo post",
  "body": "Conteúdo do post",
  "status": "DRAFT",
  "tags": "laravel,php"
}
```

Observações:
- o campo title é obrigatório;
- o campo body é obrigatório;
- o status pode ser PUBLISHED ou DRAFT;
- o campo tags aceita uma string separada por vírgulas;
- é possível enviar uma imagem de capa em cover.

## Como funciona cada controller em resumo

### AuthController
- cria usuários;
- autentica usuários;
- fornece tokens para proteger outras rotas.

### PostController
- serve conteúdo público para visitantes;
- não exige autenticação.

### AdminController
- serve conteúdo privado para autores/autores autenticados;
- permite criar, listar e remover posts.

## Como executar o projeto localmente

```bash
php artisan serve
```

A API ficará disponível em:

```text
http://localhost:8000/api
```

## Resumo

- AuthController: autenticação.
- PostController: posts públicos.
- AdminController: gestão de posts autenticada.

Essa estrutura separa bem as responsabilidades da aplicação e facilita a manutenção do projeto.
