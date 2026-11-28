# Padrões de Projeto GoF em PHP

Exemplos simples e diretos dos **23 padrões de projeto do GoF** (*Gang of Four*), descritos no livro
*Design Patterns: Elements of Reusable Object-Oriented Software* (1994), escritos em PHP.

Cada padrão fica em sua própria pasta, com uma classe por arquivo e um `Index.php` que mostra o padrão funcionando.

## Como executar

Requisito: **PHP 8.1 ou superior**.

```bash
php Criacionais/Singleton/Index.php
php Estruturais/Decorator/Index.php
php Comportamentais/Observer/Index.php
```

Os exemplos imprimem texto no terminal. Cada pasta é independente: basta rodar o `Index.php` dela.

## Estrutura

```
Criacionais/      -> como os objetos são criados
Estruturais/      -> como classes e objetos são combinados
Comportamentais/  -> como os objetos se comunicam e dividem responsabilidades
```

## Padrões Criacionais

| Padrão | Ideia | Exemplo |
| --- | --- | --- |
| [Abstract Factory](Criacionais/AbstractFactory) | Cria famílias de objetos relacionados sem expor as classes concretas. | Fábricas Apple e Samsung criando smartphone e laptop. |
| [Builder](Criacionais/Builder) | Monta um objeto complexo passo a passo. | Montagem de um computador peça por peça. |
| [Factory Method](Criacionais/FactoryMethod) | Deixa a subclasse decidir qual objeto criar. | Fábricas de documentos PDF e Word. |
| [Prototype](Criacionais/Prototype) | Cria novos objetos copiando (clonando) um existente. | Clonagem de relatórios e contratos. |
| [Singleton](Criacionais/Singleton) | Garante uma única instância da classe, com acesso global. | Objeto único de configuração. |

## Padrões Estruturais

| Padrão | Ideia | Exemplo |
| --- | --- | --- |
| [Adapter](Estruturais/Adapter) | Faz uma interface incompatível funcionar onde outra é esperada. | API que entrega JSON adaptada para quem só lê XML. |
| [Bridge](Estruturais/Bridge) | Separa abstração e implementação para variarem de forma independente. | Formas (círculo, quadrado) e cores (vermelho, azul). |
| [Composite](Estruturais/Composite) | Trata objetos individuais e grupos de objetos da mesma forma. | Árvore de pastas e arquivos com tamanho total. |
| [Decorator](Estruturais/Decorator) | Adiciona comportamentos a um objeto envolvendo-o em outros. | Notificação enviada por e-mail, SMS e push. |
| [Facade](Estruturais/Facade) | Oferece uma interface simples para um conjunto complexo de classes. | Processar pedido (estoque + pagamento + envio). |
| [Flyweight](Estruturais/Flyweight) | Compartilha objetos para economizar memória. | Vários caracteres reutilizando poucas fontes. |
| [Proxy](Estruturais/Proxy) | Coloca um substituto que controla o acesso ao objeto real. | Página protegida que exige autenticação. |

## Padrões Comportamentais

| Padrão | Ideia | Exemplo |
| --- | --- | --- |
| [Chain of Responsibility](Comportamentais/ChainOfResponsibility) | Passa a requisição por uma corrente até alguém tratá-la. | Suporte com atendentes de nível 1, 2 e 3. |
| [Command](Comportamentais/Command) | Transforma uma ação em objeto (permite desfazer, enfileirar etc.). | Controle remoto de lâmpada com "desfazer". |
| [Interpreter](Comportamentais/Interpreter) | Representa uma gramática e interpreta expressões dela. | Expressões matemáticas de soma e subtração. |
| [Iterator](Comportamentais/Iterator) | Percorre uma coleção sem expor sua estrutura interna. | Biblioteca de livros percorrida com `foreach`. |
| [Mediator](Comportamentais/Mediator) | Centraliza a comunicação entre objetos em um mediador. | Sala de chat entre colaboradores. |
| [Memento](Comportamentais/Memento) | Salva e restaura o estado de um objeto. | Editor de texto com "desfazer". |
| [Observer](Comportamentais/Observer) | Avisa automaticamente vários objetos quando algo muda. | Newsletter notificando assinantes. |
| [State](Comportamentais/State) | Muda o comportamento do objeto conforme seu estado interno. | Semáforo verde → amarelo → vermelho. |
| [Strategy](Comportamentais/Strategy) | Encapsula algoritmos intercambiáveis. | Calculadora com operações trocáveis. |
| [Template Method](Comportamentais/TemplateMethod) | Define o esqueleto de um algoritmo e deixa subclasses preencherem passos. | Preparo de café e chá. |
| [Visitor](Comportamentais/Visitor) | Adiciona operações a objetos sem alterar suas classes. | Cálculo de aumento e bônus de funcionários. |

## Referências

- GAMMA, E.; HELM, R.; JOHNSON, R.; VLISSIDES, J. *Padrões de Projeto: Soluções Reutilizáveis de Software Orientado a Objetos*. Bookman.
- [Refactoring Guru – Padrões de Projeto](https://refactoring.guru/pt-br/design-patterns)
