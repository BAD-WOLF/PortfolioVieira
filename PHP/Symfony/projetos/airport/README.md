# ✈️ Airport em Symfony

O [Airport Project](../../../OrientacaoObjetos/projetos/airport) nasceu em PHP puro, para estudar MVC e Property Hooks  
Este é o mesmo aeroporto crescido: banco de dados, login, permissões, API e testes

---

## O que mudou de um para o outro

| Assunto       | PHP puro                       | Aqui                                          |
|---------------|--------------------------------|-----------------------------------------------|
| Dados         | dois voos escritos no controller | Doctrine, com SQLite ou MySQL               |
| Rotas         | uma página só                  | atributos `#[Route]`                          |
| View          | PHP com `htmlspecialchars`     | Twig, com escape automático                   |
| Validação     | exceção no `set`               | regras na entidade e erro ao lado do campo    |
| Permissão     | não tinha                      | login, papéis e voter                         |
| Testes        | não tinha                      | unidade e funcionais, com PHPUnit             |

---

## Rodando

Precisa do PHP 8.4 com `pdo_sqlite` e do Composer, não precisa de servidor de banco

```bash
composer install
php bin/console doctrine:migrations:migrate -n
php bin/console app:voos:exemplo
php bin/console app:usuario:criar voce@example.com --admin
php -S localhost:8000 -t public
```

Depois é abrir http://localhost:8000

Para usar MySQL, crie um `.env.local` com o `DATABASE_URL` que está comentado no [.env](.env)

---

## O que dá pra fazer

| Rota                   | Quem             | O que faz                          |
|------------------------|------------------|------------------------------------|
| `GET /`                | todos            | lista, com busca e paginação       |
| `GET /voos/{id}`       | todos            | detalhes                           |
| `GET /api/voos`        | todos            | a mesma lista em JSON              |
| `/voos/novo`           | admin            | cadastra                           |
| `/voos/{id}/editar`    | admin            | altera, se o voo não foi encerrado |
| `POST /voos/{id}/apagar` | admin          | apaga, se o voo não foi encerrado  |

---

## Onde olhar

- [Voo.php](src/Entity/Voo.php): entidade com Property Hook, `"vt101 "` vira `"VT101"` em um lugar só
- [VooVoter.php](src/Security/VooVoter.php): nem o admin altera voo que já decolou
- [VooRepository.php](src/Repository/VooRepository.php): busca paginada e sem SQL Injection
- [VooTest.php](tests/Functional/VooTest.php): os caminhos que não podem acontecer

---

## Testes

```bash
php vendor/bin/phpunit
```

---

## E a nomenclatura?

No projeto em PHP puro eu usei `_privado` e `Publico`, no estilo do C#  
Aqui sigo o padrão do Symfony (PSR), porque o framework, o Doctrine e o Twig esperam por ele, como eu disse lá, dentro de um projeto vale o padrão do projeto

---
