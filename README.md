# Gestão de Publicações - Digital One Test

Aplicação web para gestão de publicações em redes sociais, desenvolvida como teste técnico para a vaga de Desenvolvedor Full Stack na Digital One.

## Tecnologias Utilizadas

- **Backend:** PHP 8, Laravel, MySQL
- **Frontend:** Vue.js 3, Vuetify, TypeScript
- **Padrões:** REST API, Sanctum (Autenticação)

---

## Requisitos do Ambiente

Antes de iniciar, certifique-se de ter as seguintes ferramentas instaladas em sua máquina:

- [PHP](https://www.php.net/) (v8.1 ou superior)
- [Composer](https://getcomposer.org/)
- [Node.js](https://nodejs.org/) (v18 ou superior)
- [MySQL](https://www.mysql.com/)

---

## Como Executar o Projeto

### 1. Configurando o Backend (Laravel)

Abra o terminal na pasta raiz do backend e execute os seguintes comandos:

```bash
# Entre na pasta do backend
cd backend
# Instale as dependências do PHP
composer install

# Crie uma cópia do arquivo de configuração de ambiente
cp .env.example .env

# Gere a chave da aplicação
php artisan key:generate
```

Abra o arquivo `.env` gerado e configure as credenciais do seu banco de dados MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nome_do_seu_banco
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

Após configurar o banco, rode as migrations e os seeders:

```bash
# Cria as tabelas e popula com dados iniciais (incluindo o usuário de teste)
php artisan migrate --seed

# Inicie o servidor local do Laravel
php artisan serve
```

_O backend estará rodando em `http://localhost:8000`_

---

### 2. Configurando o Frontend (Vue 3)

Em um novo terminal, navegue até a pasta do frontend e execute:

```bash
# Instale as dependências do Node
npm install --legacy-peer-deps

# Copie o arquivo de ambiente
cp .env.example .env
```

Certifique-se de que o `.env` do frontend aponte para a URL correta da sua API:

```env
VITE_API_BASE_URL=http://localhost:8000/api
```

Inicie o servidor de desenvolvimento:

```bash
npm run dev
```

_O frontend estará acessível na URL informada no terminal (geralmente `http://localhost:5173`)._

---

## Acesso de Demonstração

Para testar a aplicação sem precisar criar um novo registro, utilize as credenciais geradas pelo seeder:

- **E-mail:** `admin@example.com`
- **Senha:** `password`

---

## Decisões Técnicas

A arquitetura do projeto foi guiada por dois princípios fundamentais da engenharia de software: **KISS** (Keep It Simple, Stupid) e **DRY** (Don't Repeat Yourself).

- **Tratamento Centralizado de Erros (Frontend):** Foi criada uma interface `ApiError` em TypeScript para tipar estritamente o retorno do interceptor do Axios. O uso de _optional chaining_ (`?.`) permitiu extrair as mensagens de erro de validação (HTTP 422) em uma única linha, eliminando blocos `if/else` repetitivos e garantindo que todos os formulários (Login, Recuperação de Senha, CRUD) apresentem o mesmo padrão de feedback ao usuário.
- **Respostas da API (Backend):** Os controllers mantiveram-se enxutos. Para retornos de sucesso, utilizou-se o padrão REST adequado (ex: `204 No Content` para exclusões). Para erros de regra de negócio, padronizou-se o lançamento de exceções ou respostas JSON contendo `message` e `errors`, alinhando perfeitamente a comunicação com o Form Request do Laravel.
- **Tipagem Forte:** O uso de TypeScript no frontend foi priorizado para garantir segurança e previsibilidade nos payloads trafegados e nos estados dos componentes.

---

## Como Executar os Testes

Este projeto possui uma suíte de testes automatizados estruturada com **PHPUnit**, focada em garantir a estabilidade das principais funcionalidades da API.

### Requisitos

Certifique-se de que o seu ambiente de testes (geralmente configurado no arquivo `phpunit.xml`) esteja conectado a um banco de dados de teste (como o SQLite em memória).

### Comandos

Para executar todos os testes automatizados da API no backend, rode o seguinte comando no terminal (na pasta `/backend`):

```bash
php artisan test
```

---

## Limitações Conhecidas e Próximos Passos

- **Aplicativo Mobile:** O desenvolvimento do aplicativo em React Native (Expo) ficou como próximo passo da arquitetura.
- **Testes Automatizados (Frontend):** A implementação de testes unitários no Vue.js utilizando Vitest ficou mapeada para um ciclo futuro de desenvolvimento.

---

## Uso de Inteligência Artificial

O **Google Gemini** foi utilizado neste projeto como uma ferramenta de "Pair Programming". A IA atuou como um copiloto para acelerar tarefas repetitivas e garantir a qualidade técnica, com o seguinte escopo:

- **Discussão Arquitetural:** Apoio na padronização do tratamento de exceções (Laravel/Vue.js), sempre visando a aderência aos princípios DRY e KISS.
- **Tipagem:** Geração de interfaces TypeScript (`ApiError`) para padronizar os retornos do interceptor do Axios.
- **Versionamento:** Revisão e formatação das mensagens de commit conforme o padrão _Conventional Commits_.
- **Implementação de Testes:** Suporte na escrita e refatoração da suíte de testes, auxiliando na compreensão de boas práticas de automação.
- **Revisão Humana (Crítico):** Todas as sugestões de código geradas pela IA foram submetidas a uma revisão rigorosa, testadas e refatoradas manualmente para garantir total compatibilidade com a arquitetura do projeto.

```

```
