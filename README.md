# Dashboard Backend – Teste Técnico

Este projeto implementa um dashboard analítico utilizando Laravel, consumindo dados de uma API externa. O objetivo é demonstrar domínio em arquitetura backend, processamento de dados, uso de coleções, DTOs, Value Objects e apresentação de métricas em uma interface simples construída com Blade e Bootstrap.

> [Link do desafio original](https://github.com/Gregory-Pattrick/DashboardBackend-GrupoSix)

## Contexto do Desafio

Temos um endpoint público contendo dados de pedidos, produtos e clientes, utilizados para composição de métricas e KPIs em um painel administrativo.

O desafio consiste em:

* Consumir a API externa.
* Normalizar e tratar os dados recebidos.
* Calcular métricas de pedidos, produtos e clientes.
* Exibir informações em um dashboard com KPIs, gráfico e tabela paginada.

Endpoint original do desafio:

```
https://dev-crm.ogruposix.com/candidato-teste-pratico-backend-dashboard/test-orders
```

## Tecnologias e Arquitetura

O projeto utiliza:

* PHP 8+
* Laravel 10
* Pest v4 para testes
* Blade
* Bootstrap 5
* Chart.js
* Cache com Laravel Cache
* Collections customizadas
* DTOs e Value Objects (`Money`)

### Estrutura relevante do projeto

```
app/
├── Collection/OrderCollection.php
├── DTO/
│   ├── CustomerDTO.php
│   ├── LineItemDTO.php
│   └── OrderDTO.php
├── Services/OrderService.php
├── ValueObject/Money.php
└── Http/Controllers/DashboardController.php

resources/views/
├── dashboard.blade.php
└── components/dashboard/
    ├── kpi-card.blade.php
    ├── ranking-customers.blade.php
    ├── revenue-week.blade.php
    ├── top-products.blade.php
    └── orders-table.blade.php
```

A lógica principal concentra-se em:

* `OrderService`: consumo da API e cache dos dados.
* `OrderCollection`: agregações e cálculos de métricas.
* `DTOs`: normalização dos dados brutos da API.
* `Money`: formatação e operações com valores financeiros.

## Instalação e Uso

### 1. Instalar dependências

```
composer install
npm install
npm run build
```

### 2. Gerar App Key

```
php artisan key:generate
```

### 3. Configurar arquivo `.env`

Defina a URL da API:

```
SIX_API_ENDPOINT=https://dev-crm.ogruposix.com/candidato-teste-pratico-backend-dashboard/test-orders
```

### 4. Rodar o servidor

```
composer run dev
```

Acesse:

```
http://localhost:8000/
```

## Uso de Mock da API

Como a API do desafio pode ficar indisponível futuramente, foi incluído um dump da resposta real para facilitar a execução do projeto sem depender do endpoint remoto.

O arquivo de mock está disponível em:

```
storage/private/orders.json
```

Para utilizá-lo, basta substituir a chamada no controller:

Original:

```php
$allOrders = app(OrderService::class)->fetch();
```

Usando mock:

```php
$allOrders = app(OrderService::class)->fakeFetch();
```

Isto permite que qualquer pessoa execute o dashboard mesmo sem acesso à API original.

## Rodando os Testes

O projeto possui cobertura de testes utilizando Pest v4.

Para executar todos os testes:

```
php artisan test
```

Os testes incluem:

* Testes unitários de:

    * Money (Value Object)
    * OrderDTO e LineItemDTO
    * OrderCollection (métricas, ranking, agrupamentos, filtros)

