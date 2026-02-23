# Dependency Injection com PHP

Projeto simples para demonstrar um **container de injeção de dependência** em PHP, com resolução automática de dependências via Reflection.

## Requisitos

- PHP 8.1+
- Composer

## Instalação

```bash
composer install
```

## Como executar

```bash
php index.php
```

## O que este exemplo faz

No arquivo `index.php`, o container resolve automaticamente:

- `FooService` (depende de `BarService`)
- `OtherService` (depende de `FooService` e `BarService`)

Depois, o script chama `execute()` em ambos para mostrar a cadeia de chamadas e a reutilização de instâncias já resolvidas.

## Estrutura

```text
src/
  Container.php
  Services/
    BarService.php
    FooService.php
    OtherService.php
index.php
```

## Como o container funciona (resumo)

O `Container`:

1. Mantém cache de instâncias em memória (`instances`).
2. Resolve classes por Reflection.
3. Lê parâmetros do construtor e tenta instanciar dependências automaticamente.
4. Lança exceção quando encontra parâmetros não resolvíveis (tipos nativos sem valor padrão, por exemplo).

## Arquivos principais

- `src/Container.php`: lógica de resolução e construção de objetos.
- `index.php`: ponto de entrada com exemplo de uso.
- `src/Services/*`: serviços de exemplo para validar o comportamento do container.

## Próximos passos sugeridos

- Adicionar método de binding explícito (ex.: interface → implementação).
- Suporte a singleton/transient configurável.
- Testes automatizados para o container.
