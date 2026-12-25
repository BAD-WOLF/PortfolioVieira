# 🐳 Docker (Conceitos de Verdade)

"Na minha máquina funciona" é o problema que o Docker resolve  
Em vez de entregar só o código, você entrega o código **com o ambiente dele junto**

---

## O que é um container?

Um container é um **processo comum** do sistema, só que isolado  
Não é uma máquina virtual pequena, e entender isso evita muita confusão

|                 | Máquina virtual                      | Container                         |
|-----------------|--------------------------------------|-----------------------------------|
| Kernel          | um inteiro para cada VM              | o **mesmo** kernel do host        |
| Tamanho         | gigabytes                            | megabytes                         |
| Para iniciar    | dezenas de segundos                  | quase na hora                     |
| Isolamento      | mais forte, vem do hardware virtual  | feito pelo kernel                 |

### Por baixo dos panos

Quem isola é o Linux, o Docker só deixou fácil de usar:

- **Namespaces**: limitam o que o processo **enxerga** (outros processos, rede, arquivos)
- **Cgroups**: limitam o que ele pode **gastar** (CPU e memória)
- **Overlay filesystem**: empilha as camadas da imagem como se fossem uma pasta só

Por isso no Windows o Docker precisa do WSL2: containers Linux precisam de um kernel Linux

---

## O vocabulário

| Termo          | O que é                                                             |
|----------------|---------------------------------------------------------------------|
| **Imagem**     | o molde, só leitura, igual à `Classe`                               |
| **Container**  | a imagem rodando, igual ao `Objeto`                                 |
| **Dockerfile** | a receita que monta a imagem                                        |
| **Registry**   | onde as imagens ficam guardadas, como o Docker Hub                  |
| **Volume**     | dados que continuam existindo quando o container é apagado          |
| **Network**    | rede em que os containers se acham pelo nome                        |

---

## Camadas e cache

Cada instrução do Dockerfile gera uma etapa, e o Docker reaproveita as que não mudaram  
Quando uma muda, **todas as de baixo** são refeitas, então a ordem importa:

```dockerfile
# ruim: qualquer mudança no código reinstala tudo
COPY . .
RUN composer install

# bom: só reinstala quando as dependências mudam
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-autoloader
COPY . .
RUN composer dump-autoload --no-dev --optimize
```

---

## As instruções do Dockerfile

| Instrução    | Faz                                                                |
|--------------|--------------------------------------------------------------------|
| `FROM`       | de qual imagem partir                                              |
| `WORKDIR`    | a pasta de trabalho                                                |
| `COPY`       | copia arquivos para dentro                                         |
| `RUN`        | executa **na construção** da imagem                                |
| `ENV`        | variável de ambiente                                               |
| `EXPOSE`     | documenta a porta, **não publica**                                 |
| `USER`       | com qual usuário rodar                                             |
| `CMD`        | o que executar **quando o container inicia**                       |
| `ENTRYPOINT` | o executável fixo, o `CMD` vira os argumentos dele                 |

---

## Boas práticas

- Fixar a versão: `php:8.4-apache`, e não `php:latest`
- Usar **multi-stage**, o que só serve para construir não vai para a imagem final
- Ter um `.dockerignore`, para não mandar `vendor`, `.git` e `.env` para a imagem
- Um processo principal por container: aplicação em um, banco em outro
- **Nunca** colocar senha no Dockerfile, ela fica gravada na camada mesmo se for apagada depois

---

## Continua em

- [Trabalhando com containers](containers.md)
- [Dockerfile do Airport Project](exemplos/Dockerfile)
- [Aplicação e banco juntos com Compose](exemplos/compose.yaml)
