# Autenticação e Autorização

Parecem a mesma coisa, mas respondem perguntas diferentes:

| Conceito          | Pergunta                | Quando falha            |
|-------------------|-------------------------|-------------------------|
| **Autenticação**  | quem é você?            | `401`, ou vai pro login |
| **Autorização**   | você pode fazer isso?   | `403`                   |

---

## 1. O usuário

Uma entidade comum que implementa duas interfaces:

```php
class Usuario implements UserInterface, PasswordAuthenticatedUserInterface
```

- `getUserIdentifier()`: o que identifica, aqui o e-mail
- `getRoles()`: os papéis, e todo mundo tem pelo menos `ROLE_USER`
- `getPassword()`: o **hash** da senha

---

## 2. Senha nunca é guardada

O que vai para o banco é um hash, que não tem volta

```php
$usuario->senha = $hasher->hashPassword($usuario, $senha);
```

- `auto` escolhe o melhor algoritmo disponível, e troca o hash no próximo login quando ele ficar velho
- `md5` e `sha1` não servem para senha: são **rápidos**, e isso ajuda quem está tentando adivinhar

---

## 3. O firewall

```yaml
security:
    providers:
        usuarios:
            entity: { class: App\Entity\Usuario, property: email }
    firewalls:
        main:
            lazy: true
            provider: usuarios
            form_login:
                login_path: login
                check_path: login
                enable_csrf: true
            logout:
                path: logout
```

O controller do login **só mostra a tela**, quem confere a senha é o `form_login`

---

## 4. Papéis

```yaml
role_hierarchy:
    ROLE_ADMIN: ROLE_USER   # quem é admin também é usuário
```

```php
#[IsGranted('ROLE_ADMIN')]
public function novo(): Response
```

---

## 5. Voter: quando o papel não basta

"Admin pode editar voo" é papel  
"Admin pode editar voo **que ainda não decolou**" depende **do voo**, e aí entra o voter:

```php
protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
{
    return $this->decisao->decide($token, ['ROLE_ADMIN'])
        && !($subject->situacao?->encerrado() ?? false);
}
```

```php
#[IsGranted(VooVoter::ALTERAR, subject: 'voo')]
public function editar(Voo $voo): Response
```

A regra fica em um lugar só, e serve para o controller e para o template

---

## 6. CSRF

O navegador manda o cookie de sessão sozinho, então outro site poderia enviar um formulário em seu nome  
O token é um valor que só a sua página conhece, e sem ele a requisição é recusada

- Formulários do Symfony já colocam
- Em botão solto: `csrf_token('apagar-voo')` no template e `#[IsCsrfTokenValid('apagar-voo')]` no controller

---

## Sessão ou JWT?

|                   | Sessão                              | JWT                                        |
|-------------------|-------------------------------------|--------------------------------------------|
| Onde fica o estado| no servidor                         | no próprio token                           |
| Combina com       | site com páginas, como este projeto | API usada por app ou front separado        |
| Encerrar o acesso | é só apagar a sessão                | vale até expirar, precisa de lista ou refresh |

---

## Cuidados

- A mensagem de erro é a **mesma** para e-mail que não existe e senha errada, senão a tela conta quem tem cadastro
- `login_throttling` limita as tentativas (precisa do `symfony/rate-limiter`), e é o primeiro passo antes de publicar
- Senha não vai como argumento de comando, porque fica no histórico do terminal

Tudo funcionando em [Airport em Symfony](../projetos/airport): [security.yaml](../projetos/airport/config/packages/security.yaml) e [VooVoter](../projetos/airport/src/Security/VooVoter.php)

---
