## Conceito

- JavaScript é a linguagem de programação da web, responsável por tornar as páginas interativas e dinâmicas
- Interpretado, leve e multi-paradigma (suporte a orientação a objetos, funcional e imperativa)
- **Executado diretamente no navegador (client-side), mas também no servidor com Node.js (server-side)**

## Funcionalidades Comuns

| Categoria              | Exemplos                              |
|------------------------|---------------------------------------|
| Manipulação DOM        | `document.querySelector`, `innerHTML`|
| Eventos                | `click`, `mouseover`, `keydown`      |
| Controle de Fluxo      | `if`, `for`, `while`, `switch`       |
| Funções e Escopo       | `function`, `arrow functions`, `let` |
| Objetos e Arrays       | `{}`, `[]`, `.map()`, `.filter()`    |
| Assíncrono             | `setTimeout`, `fetch`, `async/await` |

## Assíncrono

JavaScript roda em **uma thread só**, então esperar parado travaria a página inteira  
O `await` pausa a **função**, e o navegador continua livre para o resto

| Situação                         | O que usar                                  |
|----------------------------------|---------------------------------------------|
| Uma coisa depende da outra       | um `await` depois do outro                  |
| Várias coisas independentes      | `await Promise.all([a(), b()])`             |
| Desistir de uma requisição       | `AbortController`                           |

O `fetch` só falha sozinho quando a **rede** falha, resposta 404 ou 500 precisa ser conferida com `resposta.ok`

## Exemplos

- [Manipulação do DOM](exemplos/manipulacao_dom.html): criar elementos e reagir a clique
- [Assíncrono](exemplos/assincrono.html): buscar na API do GitHub, com erro e cancelamento

É só abrir o arquivo no navegador
