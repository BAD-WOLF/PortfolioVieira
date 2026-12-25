# Rotas e Controllers

Rota é o que liga uma URL a um método  
No Symfony ela fica em um **atributo**, em cima do método que responde

---

## O básico

```php
#[Route('/voos/{id}', name: 'voo_ver', requirements: ['id' => Requirement::POSITIVE_INT], methods: ['GET'])]
public function ver(Voo $voo): Response
{
    return $this->render('voo/ver.html.twig', ['voo' => $voo]);
}
```

| Parte          | Para que serve                                                         |
|----------------|------------------------------------------------------------------------|
| `/voos/{id}`   | o caminho, com um parâmetro                                            |
| `name`         | o nome usado nos links, a URL pode mudar sem quebrar nada              |
| `requirements` | o formato aceito, `/voos/abc` nem chega aqui                           |
| `methods`      | os verbos HTTP aceitos                                                 |

E o detalhe mais legal: o método pede um `Voo`, não um `id`  
O Symfony busca no banco sozinho, e se não achar responde **404**

---

## Verbos HTTP

| Verbo    | Uso                 | Muda dados? |
|----------|---------------------|-------------|
| `GET`    | mostrar             | **nunca**   |
| `POST`   | criar ou executar   | sim         |
| `PUT`    | substituir inteiro  | sim         |
| `PATCH`  | alterar uma parte   | sim         |
| `DELETE` | apagar              | sim         |

Formulário HTML só envia `GET` e `POST`, por isso o apagar do projeto é um `POST` em `/voos/{id}/apagar`  
Nunca apague com `GET`, basta um link ou um robô visitar a página para disparar

---

## Parâmetros da URL

Para `/?busca=salvador&pagina=2`:

```php
public function lista(
    #[MapQueryParameter] string $busca = '',
    #[MapQueryParameter] int $pagina = 1,
): Response
```

O valor já chega com o tipo certo, e `?pagina=abc` responde erro em vez de virar `0` escondido

---

## Gerando links

Nunca escreva a URL na mão, use o **nome**:

```php
return $this->redirectToRoute('voo_ver', ['id' => $voo->id]);
```

```twig
<a href="{{ path('voo_ver', {id: voo.id}) }}">{{ voo.numero }}</a>
```

---

## A ordem das rotas

`/voos/novo` e `/voos/{id}` combinam com o mesmo endereço, e vale **a primeira que casar**  
Tem três jeitos de resolver:

1. Colocar a específica antes
2. Usar `requirements`, assim `novo` não é um número e não casa
3. Usar `priority` no atributo

---

## Post, Redirect, Get

Depois de salvar, **redirecione**  
Sem isso o F5 envia o formulário de novo e o voo é cadastrado duas vezes

```php
if ($form->isSubmitted() && $form->isValid()) {
    $em->persist($voo);
    $em->flush();

    return $this->redirectToRoute('voo_ver', ['id' => $voo->id], Response::HTTP_SEE_OTHER);
}
```

---

## Conferindo

```bash
php bin/console debug:router                # lista tudo
php bin/console debug:router voo_ver        # detalhes de uma
php bin/console router:match /voos/novo     # qual rota atende esta URL?
```

---

## Controller magro

O controller recebe, chama quem sabe fazer e responde  
Se começou a ter consulta ou regra de negócio dentro dele, isso vai para o repository, para a entidade ou para um serviço

Tudo isso está em uso no [VooController](../projetos/airport/src/Controller/VooController.php)

---
