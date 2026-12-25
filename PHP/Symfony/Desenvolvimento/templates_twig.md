# Templates com Twig

No [Airport em PHP puro](../../OrientacaoObjetos/projetos/airport/src/Views/ListaVoos.php) cada valor precisava de um `htmlspecialchars`  
Se esquecer um, vira uma falha de segurança, e o Twig existe para que o **seguro seja o padrão**

---

## As três marcações

| Marcação    | Serve para        | Exemplo                          |
|-------------|-------------------|----------------------------------|
| `{{ ... }}` | mostrar           | `{{ voo.numero }}`               |
| `{% ... %}` | fazer             | `{% if voo.situacao %}`          |
| `{# ... #}` | comentar          | `{# não aparece no HTML #}`      |

---

## Antes e depois

PHP puro:

```php
<?php foreach ($voos as $voo): ?>
    <li><?= htmlspecialchars($voo->Numero) ?> para <?= htmlspecialchars($voo->Destino) ?></li>
<?php endforeach; ?>
```

Twig:

```twig
{% for voo in voos %}
    <li>{{ voo.numero }} para {{ voo.destino }}</li>
{% else %}
    <li>Nenhum voo encontrado.</li>
{% endfor %}
```

O `else` do `for` roda quando a lista está vazia, sem precisar de um `if` antes

---

## Escape automático (XSS)

Se alguém cadastrar `<script>alert(1)</script>` como destino, o Twig mostra o **texto**, e o navegador não executa

O filtro `|raw` desliga essa proteção, então ele nunca pode ser usado com algo que o usuário digitou

---

## Herança

Mesma ideia da orientação a objetos: a base define o esqueleto e as filhas preenchem

```twig
{# base.html.twig #}
<title>{% block titulo %}Voos{% endblock %} · Airport</title>
<main>{% block conteudo %}{% endblock %}</main>
```

```twig
{# voo/ver.html.twig #}
{% extends 'base.html.twig' %}

{% block titulo %}Voo {{ voo.numero }}{% endblock %}

{% block conteudo %}
    <h1>Voo {{ voo.numero }}</h1>
{% endblock %}
```

---

## Pedaços reutilizáveis

```twig
{{ include('voo/_situacao.html.twig') }}
```

O `_` no começo do nome é só uma convenção: esse arquivo é um pedaço, não uma página

---

## Filtros e funções

| Uso                                    | Resultado                              |
|----------------------------------------|----------------------------------------|
| `{{ voo.partida\|date('d/m/Y H:i') }}` | data formatada                         |
| `{{ nome\|default('sem nome') }}`      | valor padrão                           |
| `{{ voos\|length }}`                   | quantidade                             |
| `{{ path('voo_lista') }}`              | URL pelo nome da rota                  |
| `{{ asset('css/app.css') }}`           | caminho de arquivo público             |
| `{{ csrf_token('apagar-voo') }}`       | token contra requisição forjada        |
| `{{ app.user }}`                       | o usuário logado, ou nada              |
| `is_granted('ROLE_ADMIN')`             | a permissão, para mostrar ou não um botão |

---

## Formulários

```twig
{{ form_start(form) }}
    {{ form_widget(form) }}
    <button>Salvar</button>
{{ form_end(form) }}
```

O `form_end` coloca o token CSRF e qualquer campo que ficou faltando

---

## O que não vai no template

Consulta ao banco, cálculo e regra de negócio  
Template decide **como** mostrar, e recebe pronto **o que** mostrar

> Esconder um botão com `is_granted` não protege nada, quem protege é o controller. O template só evita mostrar o que não vai funcionar

```bash
php bin/console lint:twig templates   # acha erro de sintaxe sem abrir a página
```

---
