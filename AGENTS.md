# Regras do projeto

Pacote Laravel público, compatível com as versões do PHP e do Laravel declaradas no `composer.json`.

## Checagem

- `composer check` precisa passar antes de todo push. Ele roda o lint, a análise estática, o Rector, a cobertura e
  a mutação.
- Cobertura de linhas e branches em 100%, medida com o Sonda (`composer test:coverage`).
- Nenhum mutante sobrevivente (`composer test:mutation`, que exige PCOV ou Xdebug).

## Código

- O código precisa funcionar na menor versão do Laravel suportada. Atributos que só existem no Laravel 13, como
  `#[Signature]`, ficam de fora enquanto o pacote aceitar versões anteriores.
- Toda classe tem teste próprio, em `tests/`, no mesmo caminho que ela tem em `src/`.
- Sem `else`, sem `if` aninhado e sem nome abreviado.
- Array montado dentro de método nunca é devolvido como literal: declarar vazio e compor por atribuição
  (`$items[] = ...` ou `$map['key'] = ...`). Arquivos de config e de lang seguem como literal.

## Idioma

- Código, comentários e descrições de teste em inglês.
- `README.md` em inglês e `README.pt-BR.md` em português, atualizados na mesma mudança.

## Git

- Branch principal: `master`.
- Commits em Conventional Commits: o semantic-release calcula a versão e escreve o `CHANGELOG.md` a partir deles.
