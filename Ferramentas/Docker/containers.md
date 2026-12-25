# Trabalhando com Containers

---

## O ciclo de vida

```bash
docker run -d --name web -p 8080:80 php:8.4-apache   # cria e inicia
docker ps                    # os que estão rodando (-a mostra os parados)
docker logs -f web           # acompanha a saída
docker exec -it web bash     # abre um terminal lá dentro
docker stop web              # pede para encerrar
docker start web             # inicia de novo, o mesmo container
docker rm -f web             # apaga
```

| Opção                | Para que serve                                        |
|----------------------|-------------------------------------------------------|
| `-d`                 | roda em segundo plano                                 |
| `-p 8080:80`         | porta do **host** : porta do **container**            |
| `-v`                 | monta um volume ou uma pasta                          |
| `-e NOME=valor`      | variável de ambiente                                  |
| `--rm`               | apaga o container quando ele termina                  |
| `--name`             | dá um nome                                            |

---

## O container termina junto com o processo

Se o processo principal (PID 1) acaba, o container acaba  
Por isso `docker run ubuntu` parece não funcionar: o `bash` abre, não tem terminal para ler, e termina

---

## Onde ficam os dados?

O que é escrito dentro do container **some** quando ele é apagado  
Para guardar existem dois caminhos:

| Tipo           | Exemplo                       | Uso                                            |
|----------------|-------------------------------|------------------------------------------------|
| **Volume**     | `-v dados:/var/lib/mysql`     | dados de verdade, o Docker cuida do lugar      |
| **Bind mount** | `-v "$PWD":/app`              | desenvolvimento, a sua pasta aparece lá dentro |

---

## Containers conversando

Na mesma rede, um acha o outro pelo **nome do serviço**

```php
// dentro de um container, localhost é o próprio container
$pdo = new PDO('mysql:host=localhost;dbname=app', $usuario, $senha); // errado
$pdo = new PDO('mysql:host=banco;dbname=app', $usuario, $senha);     // certo
```

---

## Docker Compose

Quando são vários containers, em vez de decorar comandos a gente descreve tudo em um `compose.yaml`

O [exemplo daqui](exemplos/compose.yaml) sobe o [Airport Project](../../PHP/OrientacaoObjetos/projetos/airport) e um MySQL já com o [banco do aeroporto](../../BancoDados/MySQL):

```bash
cd Ferramentas/Docker/exemplos
docker compose up -d --build --wait   # sobe e espera ficar pronto
docker compose ps
docker compose logs -f
docker compose down                   # para e apaga os containers
docker compose down -v                # apaga os dados do banco também
```

- Aplicação: http://localhost:8080
- Banco: `docker compose exec banco mysql -uroot -p aeroporto_estudo`

### O detalhe do depends_on

`depends_on` sozinho espera o container **iniciar**, não o banco ficar **pronto**  
Quem resolve é o `healthcheck` junto com `condition: service_healthy`

---

## Só a imagem, sem Compose

Da raiz do repositório:

```bash
docker build -f Ferramentas/Docker/exemplos/Dockerfile -t airport PHP/OrientacaoObjetos/projetos/airport
docker run --rm -p 8080:80 airport
```

---

## Limpeza

```bash
docker system df       # quanto está ocupando
docker system prune    # apaga containers parados, redes e imagens sem uso
```

Com `--volumes` ele apaga também volumes, então é bom olhar antes o que tem lá

---
