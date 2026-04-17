Teste prático para vaga de DevOps.


Stack Tecnológica

- **Docker** & Docker Compose
- **Nginx** (Alpine) - Servidor web
- **PHP 8.2-FPM** (Alpine) - Processamento PHP
- **MySQL 8.0** - Banco de dados

Arquitetura

┌─────────────────────────────────────────┐
│          Cliente (Navegador)            │
└─────────────────┬───────────────────────┘
│ HTTP (porta 80)
↓
┌─────────────────────────────────────────┐
│         Container: Nginx                │
│         (Servidor Web)                  │
└─────────────────┬───────────────────────┘
│ FastCGI (porta 9000)
↓
┌─────────────────────────────────────────┐
│         Container: PHP-FPM              │
│    (Processamento de requisições)       │
└─────────────────┬───────────────────────┘
│ MySQL (porta 3306)
↓
┌─────────────────────────────────────────┐
│         Container: MySQL                │
│         (Banco de Dados)                │

## Instalação

### Pré-requisitos

- Docker 20.10+
- Docker Compose 2.0+
- Git

### Passos

1. **Clone o repositório:**
```bash
git clone https://github.com/SEU_USUARIO/devops-test-sci.git
cd devops-test-sci
```

2. **Configure as variáveis de ambiente:**
```bash
cp .env.example .env
nano .env
# Edite as senhas com valores fortes
```

3. **Inicie os containers:**
```bash
docker-compose up -d
```

5. **Acesse a aplicação:**└─────────────────────────────────────────┘

## Segurança

### Medidas Implementadas

**Infraestrutura:**
- Senhas em variáveis de ambiente (.env)
- MySQL não exposto publicamente
- Volumes com permissões adequadas
- Network isolation entre containers

**Nginx:**
- Headers de segurança (X-Frame-Options, CSP, etc)
- Versão do servidor oculta
- Bloqueio de bots maliciosos (Nikto, SQLMap, etc)
- Proteção contra Slowloris (timeouts)
- Bloqueio de arquivos sensíveis (.env, .git, backups)
- Limites de upload (2MB)

**PHP:**
- Funções perigosas desabilitadas
- Versão oculta (expose_php off)
- Limites de recursos (memória, execução)
- Session cookies seguros (HttpOnly, SameSite)
- XSS Protection (htmlspecialchars)

**MySQL:**
- Senhas fortes
- Limites de conexões
- Timeouts configurados

## Estrutura do Projeto

devops-teste/
├── docker-compose.yml       # Orquestração dos containers
├── .env.example            # Template de variáveis de ambiente
├── .gitignore             # Arquivos ignorados pelo Git
├── README.md              # Documentação
├── nginx/
│   ├── default.conf       # Configuração do Nginx
│   └── conf/
│       └── rate-limit.conf # Rate limiting
├── php/
│   ├── index.php          # Aplicação principal
│   └── config/
│       └── php.ini        # Configuração do PHP
└── mysql/
├── init.sql           # Schema e dados iniciais
└── config/
└── my.cnf         # Configuração do MySQL

## Autor

**Fernando Gomes Alves de Lima**
- Teste prático para vaga de DevOps
