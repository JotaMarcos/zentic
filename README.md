# 🛡️ Zentic

**Zentic** é um sistema de autenticação corporativa ultrarrápido, seguro e independente. Desenvolvido com foco em **Zero-Dependency** (sem frameworks pesados), ele utiliza as melhores práticas de Engenharia de Software para garantir uma porta de entrada impenetrável e com uma Experiência de Usuário (UX) fluida.

![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Ready-2496ED?style=for-the-badge&logo=docker&logoColor=white)
![Vanilla JS](https://img.shields.io/badge/Vanilla_JS-ES6-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)

---

## 🎯 Visão Geral

O projeto foi concebido sob a necessidade de um sistema corporativo rígido. O **Zentic** não depende de provedores de identidade externos (como Keycloak ou integrações com TJAM). Tudo é gerenciado internamente com alto padrão de qualidade de código.

### ✨ Principais Funcionalidades

- **Autenticação em Duas Etapas (2FA):** Envio de código OTP via e-mail com expiração rigorosa no backend (5 minutos).
- **Validação de Domínio:** Bloqueio de e-mails não autorizados. Apenas provedores aprovados (`@gmail.com`, `@outlook.com`, `@hotmail.com`) têm acesso.
- **Identidade Única (CPF):** Exigência de CPF válido para criação e acesso à conta, com máscara dinâmica em tempo real no frontend.
- **Single Page Application (SPA) Feeling:** Interface de login desenvolvida em Vanilla JS utilizando a _Fetch API_, garantindo transições de tela sem recarregar a página.

---

## 🏗️ Arquitetura e Metodologias

O código-fonte do **Zentic** é um case de estudo sobre como aplicar padrões de nível empresarial (Enterprise Patterns) em aplicações nativas:

- **DDD (Domain-Driven Design):** Utilização de _Value Objects_ para encapsular as regras de negócio de `Cpf` e `Email`, além de _Entities_ ricas como `User`.
- **TDD (Test-Driven Development):** As regras vitais de domínio foram concebidas inicialmente através de testes unitários para garantir a confiabilidade.
- **MVC (Model-View-Controller):** Separação estrita entre rotas/controladores, regras de negócio e camada de visualização (HTML5/CSS3 puro).
- **Práticas Ágeis:** O projeto foi dividido em ciclos incrementais baseados no SCRUM e guiados pelas diretrizes do Extreme Programming (XP), como _Simple Design_ e código semântico.

---

## 📁 Estrutura do Projeto

```text
/zentic
├── docker/                 # Scripts de banco (init.sql) e Dockerfiles
├── docs/                   # Artefatos, requisitos e documentações de base
├── src/                    # Código-fonte da aplicação
│   ├── Controllers/        # Orquestração (Ex: AuthController)
│   ├── Domain/             # (DDD) Entidades e Value Objects (Email, Cpf)
│   ├── Infrastructure/     # Camada de Dados (Conexões PDO MySQL)
│   ├── Views/              # Frontend (HTML5, CSS3, Vanilla JS)
│   └── index.php           # Front Controller (Roteador da aplicação)
├── tests/                  # (TDD) Testes unitários do Domínio
├── docker-compose.yml      # Orquestração dos serviços
└── README.md               # Documentação do projeto
```

---

## 🚀 Como Executar o Projeto

A aplicação é 100% conteinerizada para garantir a paridade entre desenvolvimento e produção.

### Pré-requisitos

- [Docker](https://www.docker.com/) instalado.
- [Docker Compose](https://docs.docker.com/compose/) instalado.

### Passo a Passo

1. **Clone o repositório:**

   ```bash
   git clone https://github.com/JotaMarcos/zentic.git
   cd zentic
   ```

2. **Suba os contêineres:**

   ```bash
   docker-compose up -d --build
   ```

   _Este comando irá baixar a imagem do PHP 8.2 e do MySQL 8.0, montar as redes, rodar os scripts de criação das tabelas e expor o servidor web._

3. **Acesse a Aplicação:**
   Abra o seu navegador e acesse:
   👉 **http://localhost:8080**

---

## 🧪 Como Testar o Fluxo (2FA)

1. Na tela inicial, insira um e-mail corporativo válido (ex: `teste@gmail.com`) ou um CPF. O JavaScript aplicará a máscara automaticamente se for numérico.
2. Ao clicar em "Continuar", o Backend verificará se o formato está correto pelas regras do DDD.
3. Se validado, a tela transita para o campo de código (sem recarregar a página).
4. O MySQL gravará o OTP gerado. Insira o código de 6 dígitos no campo para concluir a validação da sessão e acessar o `/dashboard`.

---

## 👨‍💻 Sobre o Autor

Desenvolvido por **João Marcos Aires Duarte**
_Analista Desenvolvedor Sênior com mais de 20 anos de experiência em engenharia de software, arquitetura de soluções backend (PHP) e frontend (HTML5/CSS3/JS)._

[![GitHub](https://img.shields.io/badge/GitHub-JotaMarcos-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/JotaMarcos)

---

## 📜 Licença

Este projeto está sob a licença MIT. Desenvolvido com foco absoluto em qualidade, segurança e boas práticas de código.
