# :package_description

[![Latest Version on Packagist](https://img.shields.io/packagist/v/:vendor_slug/:package_slug.svg?style=flat-square)](https://packagist.org/packages/:vendor_slug/:package_slug)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/:vendor_slug/:package_slug/run-tests.yml?branch=master&label=tests&style=flat-square)](https://github.com/:vendor_slug/:package_slug/actions?query=workflow%3Arun-tests+branch%3Amaster)
[![GitHub Code Style Action Status](https://img.shields.io/github/actions/workflow/status/:vendor_slug/:package_slug/fix-php-code-style-issues.yml?branch=master&label=code%20style&style=flat-square)](https://github.com/:vendor_slug/:package_slug/actions?query=workflow%3A"Fix+PHP+code+style+issues"+branch%3Amaster)
[![Total Downloads](https://img.shields.io/packagist/dt/:vendor_slug/:package_slug.svg?style=flat-square)](https://packagist.org/packages/:vendor_slug/:package_slug)

**Idiomas:** [English](README.md) | Português
<!--delete-->
---
Este repositório serve de base para criar um pacote Laravel. Para começar:

1. Clique no botão "Use this template", no topo do repositório, para criar um repositório novo com este conteúdo.
2. Rode "php ./configure.php", que troca os marcadores em todos os arquivos.
3. Crie o seu pacote.

---
<!--/delete-->
Escreva aqui a descrição do pacote, em um ou dois parágrafos, de preferência com um exemplo curto.

## Instalação

Instale o pacote pelo Composer:

```bash
composer require :vendor_slug/:package_slug
```

Publique e rode as migrations:

```bash
php artisan vendor:publish --tag=":package_slug_without_prefix-migrations"
php artisan migrate
```

Publique o arquivo de configuração:

```bash
php artisan vendor:publish --tag=":package_slug_without_prefix-config"
```

Conteúdo do arquivo de configuração publicado:

```php
return [
];
```

Se precisar, publique as views:

```bash
php artisan vendor:publish --tag=":package_slug_without_prefix-views"
```

## Uso

```php
use VendorName\Skeleton\Skeleton;

$instance = app(Skeleton::class);
```

## Testes

```bash
composer test          # só os testes
composer test:coverage # cobertura de linhas e branches
composer test:mutation # testes de mutação, exigem PCOV ou Xdebug
composer check         # tudo o que precisa passar antes do push
```

## Changelog

Veja o que mudou em cada versão no [CHANGELOG](CHANGELOG.md).

## Vulnerabilidades de segurança

Veja na [política de segurança](../../security/policy) como relatar uma vulnerabilidade.

## Créditos

- [:author_name](https://github.com/:author_username)
- [Todos os colaboradores](../../contributors)

## Licença

Licença MIT. Veja o [arquivo de licença](LICENSE.md).
