# Job Board / Laravel

[Read in English](./README.md)

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](./LICENSE) ![Free](https://img.shields.io/badge/price-free-brightgreen)

Plataforma de recrutamento (job board) em Laravel 11 + Tailwind: site público (busca de vagas, detalhe, candidatura, empresas) e painel do recrutador (ATS) com dashboard (vagas abertas, candidatos, contratações, funil), gestão de vagas, pipeline de candidatos (kanban) e empresas. i18n pt-BR/en/es, PWA, dark mode.

## Destaques

- Busca de vagas + detalhe + candidatura
- ATS: pipeline de candidatos (kanban)
- Gestão de vagas e empresas
- Dashboard: vagas, candidatos, funil
- i18n pt-BR/en/es, PWA, dark mode

## Telas em destaque

- Vagas: Busca e filtros
- Candidatura: Detalhe da vaga
- Pipeline: Kanban de candidatos
- Dashboard: Funil e contratações

## Stack

- Laravel 11
- PHP 8.2+
- Blade
- Alpine.js
- Tailwind CSS v4
- ApexCharts
- Vite

## Requisitos

- PHP 8.2 ou mais novo, com Composer
- Node.js 20 ou mais novo, com npm

## Como rodar

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
php artisan serve
```

Não precisa de banco de dados: os dados de exemplo ficam em classes PHP e o login é simulado por middleware.

Durante o desenvolvimento, use `npm run dev` no lugar de `npm run build` para ter hot reload dos assets.

Conta de demonstração:

- `recrutador@vagas.com` / `demo123`

## Estrutura do projeto

```
app/
├── Http/  Controllers, Middleware
├── Models/
├── Providers/
├── Support/
resources/  css/, js/, views/
routes/  console.php, web.php
```

## Outras tecnologias

Este template também existe em outras 4 tecnologias, com as mesmas telas e a mesma identidade visual. Todas são gratuitas:

- React 19: https://github.com/danilo62x/jobs-react
- Vue 3: https://github.com/danilo62x/jobs-vue3
- Angular 19: https://github.com/danilo62x/jobs-angular
- HTML estático: https://github.com/danilo62x/jobs-html

Mais templates gratuitos (painéis admin, sistemas por segmento e apps Flutter): https://github.com/danilo62x?tab=repositories

## Licença

[MIT](./LICENSE), copyright 2026 Danilo Quinelato.
