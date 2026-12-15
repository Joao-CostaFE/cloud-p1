# Cloud P1 — Aplicação na Cloud (Laravel em contentor) — Plano de Execução

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

> **DECISÃO (15/12/2026): fornecedor = Azure for Students.** O método das aulas PL01–PL04 aplica-se diretamente: firewall da VM = **UFW** (não iptables); builds Docker **x86** (sem ARM/arm64); VM **Standard_B1s** (1 vCPU/1 GB) + **swap 1 GB obrigatório**; **IP público estático** reservado para o registo A. As alternativas Oracle ficam como nota, não como caminho.

> **CORREÇÕES PÓS-ANÁLISE DAS FICHAS (15/12/2026):**
> 1. **Contentor app serve HTTP** (não PHP-FPM nu): o Nginx do anfitrião faz `proxy_pass` (HTTP), logo o contentor app tem de ter **nginx + php-fpm dentro** e ouvir numa porta não-privilegiada (**8080**), para poder correr sem root. compose passa a `127.0.0.1:8080:8080`. (O plano antigo punha `8080:9000` + `proxy_pass` — isso partia-se.)
> 2. **Swap 1 GB** antes do `docker build` (PL02 Parte E / PL04): a B1s tem 1 GB e o build do Laravel (Vite + Composer) sem swap falha sem mensagem clara.
> 3. **IP estático** já estava no plano (Task 5) — confirmado essencial pelo PL01-D3 (IP dinâmico muda ao reiniciar e parte o DNS).
> 4. **Docker do repositório oficial** já estava (Task 6) — confirmado pela PL04-A (não usar `docker.io`).
> 5. **Db sem porta publicada** já estava no compose — confirmado pela PL04 (UFW não protege portas de contentores; a BD vive na rede interna do Docker).

**Goal:** Criar uma VM nova no **Azure for Students**, correr o projecto Laravel PWS1 (`videojogos`) num contentor Docker com MySQL noutro contentor do mesmo compose, atrás de Nginx no anfitrião com HTTPS (Let's Encrypt) num subdomínio do .me, e entregar um PDF de até 4 páginas no Moodle até 16/12 às 23h59.

**Architecture:** VM Ubuntu 24.04 LTS com SSH só por chave. Duas firewalls (NSG + UFW) só com portas 22/80/443. fail2ban na jail sshd. Docker do repositório oficial. `compose.yaml` com dois serviços: `app` (Laravel servido por **nginx + php-fpm dentro do mesmo contentor**, multi-stage, sem root) que **ouve HTTP na porta 8080** e é publicado **só em 127.0.0.1:8080**, e `db` (MySQL 8.0) com volume para os dados e **sem porta publicada** (só rede interna do Docker). Nginx no anfitrião faz proxy inverso (`proxy_pass http://127.0.0.1:8080`) e termina o TLS com certbot. O DNS (registo A do subdomínio para o **IP estático**) é criado logo que a VM tem IP — a propagação é o Factor mais lento de todo o plano.

**Tech Stack:** Laravel 13 / PHP 8.3, MySQL 8.0 (contentor), Docker + Docker Compose, Nginx (anfitrião + dentro do contentor app), certbot/Let's Encrypt, **UFW (Azure)**, Ubuntu Server 24.04 LTS.

**Spec:** Enunciado «Projecto P1 · Cloud Computing» colado pelo utilizador a 2026-12-14 (ISLA DWDM, Mário Amorim). Entrega: PDF ≤ 4 páginas no Moodle até **quarta 16/12 23h59**; verificação ao vivo 5 min a **quinta 17/12**.

## Global Constraints

- VM **nova**, criada **depois de 26/11/2026**, com nome próprio (ex.: `proj-jc`), diferente da VM das aulas. Na verificação mostra-se a data de criação no portal.
- **Fornecedor escolhido: Azure for Students.** (A Oracle Always Free fica só como nota: nessa a VM é ARM e a firewall da VM seria iptables rules.v4, nunca UFW — não é o nosso caminho.)
- Firewall da cloud (**NSG**) e firewall da VM (**UFW**) só com **22, 80, 443**, cada uma justificada.
- SSH só por chave: `PasswordAuthentication no`, `PermitRootLogin no`. Sistema actualizado.
- Contentor publicado **só em 127.0.0.1**, nunca em todas as interfaces.
- Aplicação tua, Dockerfile teu; página inicial com **nome, número de aluno, versão (v1.0) e o caminho de um pedido**: browser → DNS → firewall da cloud → firewall da VM → Nginx (HTTPS) → contentor.
- Repositório GitHub com código + Dockerfile + compose.yaml, **commits ao longo do trabalho**. **Sem .env, chaves nem palavras-passe no repositório.**
- Subdomínio do .me (ex.: `app.<domain>.me`) com registo A próprio para a VM + HTTPS Let's Encrypt + redirect HTTP→HTTPS. O domínio principal fica na VM das aulas.
- fail2ban activo na jail `sshd`. Docker do repositório oficial. compose.yaml arranca sozinho depois de reboot (`restart: unless-stopped`).
- Documento PDF ≤ 4 páginas (sem contar capa e anexos) com: 1 Identificação, 2 Arquitectura (diagrama com portas), 3 Decisões (requisito a requisito), 4 Evidências (saídas de comandos **com data**), 5 Uso de IA (o que pediste, o que verificaste à mão e como, o que rejeitaste).
- IA permitida e **declarada**; comandos de IA aplicados sem verificação contam contra na verificação e defesa.
- Reversível: copiar cada ficheiro de configuração antes de o alterar.
- Nome do aluno: **João Victor Dionisio da Costa**, nº **a22607200**.

## Cronograma (madrugada de ~4h + preparação hoje)

| Bloco | Duração | Tarefas |
|---|---|---|
| **P0 — Preparação (hoje, 15/12)** | ~60 min | Tarefas 1–4 |
| **P1 — Main run (madrugada de hoje para amanhã, 15→16/12)** | 4h | Tarefas 5–10 |
| P1.1 VM + acesso SSH | 25 min | Tarefa 5 |
| P1.2 Docker + firewall + fail2ban | 35 min | Tarefa 6 |
| P1.3 App em contentores + BD | 60 min | Tarefa 7 |
| P1.4 Nginx + HTTPS + DNS | 50 min | Tarefa 8 |
| P1.5 Evidências | 15 min | Tarefa 9 |
| P1.6 Documento PDF | 35 min | Tarefa 10 |
| **P2 — Margem (16/12 até às 20h)** | — | Task 11: correções + entrega |

**Regra de ouro da madrugada:** se algo bloquear mais de 15 minutos, salta para a tarefa seguinte e volta depois — o documento e as evidências valem mais do que um requisito perfeccionista. O fallback de emergência está na Task 3 (SQLite).

---

### Task 1: Chave SSH e acesso à VM

**Files:**
- Create: `~/.ssh/id_ed25519_cloudp1` (chave, nunca vai para o repo)
- Modify: `~/.ssh/config`

- [ ] **Step 1: Gerar chave**

```bash
ssh-keygen -t ed25519 -f ~/.ssh/id_ed25519_cloudp1 -C "cloud-p1-a22607200"
```

Aceitar o caminho por defeito, passphrase pessoal (não partilhar com ninguém — regra individual do enunciado).

- [ ] **Step 2: Configurar SSH**

Adicionar a `~/.ssh/config` (o IP preenche-se na Task 5; o utilizador tem de ser **o mesmo** que criar na VM na Task 5 — aqui `aluno`, como na PL01-B2; nunca `root`/`admin`/`azureuser`):

```
Host cloudp1
  HostName IP_DA_VM
  User aluno
  IdentityFile ~/.ssh/id_ed25519_cloudp1
  StrictHostKeyChecking accept-new
```

- [ ] **Step 3: Verificar**

Run: `ls -l ~/.ssh/id_ed25519_cloudp1.pub`
Expected: ficheiro existe.

---

### Task 2: Repo GitHub novo e código base

**Files:**
- Create: repo `cloud-p1` no GitHub (conta Joao-CostaFE)
- Modify: `.gitignore` (confirmar `.env`)

- [ ] **Step 1: Copiar o projecto para fora do workspace actual**

```bash
cp -R /Users/joao_costa/videojogos /Users/joao_costa/cloud-p1
cd /Users/joao_costa/cloud-p1
rm -rf .git vendor node_modules
```

- [ ] **Step 2: Confirmar que o .env está ignorado**

Run: `grep -n "^\.env" .gitignore`
Expected: linha `.env` presente. Se não estiver, acrescentar. **Nunca fazer `git add .env`.**

- [ ] **Step 3: Commit inicial e push**

```bash
git init && git add -A && git commit -m "chore: base do projecto PWS1 para o projecto cloud P1"
git branch -M main
git remote add origin git@github.com:Joao-CostaFE/cloud-p1.git
git push -u origin main
```

(Repositório `cloud-p1` criado vazio antes no GitHub.) Os commits ao longo do trabalho são critérios de avaliação — commitar a cada tarefa.

---

### Task 3: Ficheiros de configuração do contentor (preparados hoje)

**Files:**
- Create: `Dockerfile`
- Create: `docker-compose.yaml`
- Create: `docker/entrypoint.sh`
- Create: `docker/nginx.conf` (nginx **dentro do contentor app**: serve Laravel em HTTP 8080, passa PHP a php-fpm)
- Create: `docker/www.conf` (pool php-fpm: corre como appuser, ouve 127.0.0.1:9000)
- Create: `.dockerignore` (excluir .env, node_modules, storage/logs — para não entrar segredos na imagem)
- Create: `nginx/app.conf` (config do proxy no anfitrião, usada na Task 8)
- Modify: `config/app.php` (versão v1.0)
- Modify: `resources/views/layouts/` (rodapé com nome/número/versão)
- Create: `routes/web.php` nova rota `/info` (ou editar a existente)

- [ ] **Step 1: `Dockerfile` (multi-stage, sem root)**

```dockerfile
# Stage 1: assets do frontend
FROM node:24-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json* ./
RUN npm ci || npm install
COPY resources ./resources
COPY vite.config.js ./
RUN npm run build

# Stage 2: dependências PHP
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --ignore-platform-reqs
COPY . .
RUN composer dump-autoload --optimize --ignore-platform-reqs

# Stage 3: imagem final — nginx + php-fpm, HTTP em 8080, sem root
FROM php:8.3-fpm-alpine
RUN apk add --no-cache nginx icu-dev libzip-dev oniguruma-dev \
    && docker-php-ext-install pdo_mysql bcmath zip intl opcache
COPY --from=vendor /app /var/www/html
COPY --from=assets /app/public/build /var/www/html/public/build
# nginx DO contentor: ouve 8080, serve Laravel, passa .php a php-fpm (127.0.0.1:9000)
COPY docker/nginx.conf /etc/nginx/nginx.conf
# pool php-fpm: corre como appuser, ouve 127.0.0.1:9000
COPY docker/www.conf /usr/local/etc/php-fpm.d/www.conf
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh \
    && addgroup -g 1000 -S appuser && adduser -u 1000 -S appuser -G appuser \
    && mkdir -p /var/www/html/storage /var/www/html/bootstrap/cache \
                /var/lib/nginx /var/log/nginx /tmp/nginx \
    && chown -R appuser:appuser /var/www/html /var/lib/nginx /var/log/nginx
USER appuser
WORKDIR /var/www/html
EXPOSE 8080
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
```

> **Nota (a correção central):** o contentor app **não** expõe PHP-FPM (9000) para fora. Ele próprio tem um nginx que **serve HTTP na 8080** e fala com o php-fpm por dentro (127.0.0.1:9000). Assim o Nginx do **anfitrião** faz `proxy_pass http://127.0.0.1:8080` (HTTP→HTTP), que é o que o requisito 9 pede («proxy inverso»). A porta 8080 é não-privilegiada (>1024), por isso o contentor pode correr **sem root** (`USER appuser`) — isso dá a valorização «utilizador sem root».

- [ ] **Step 1b: `docker/nginx.conf` (nginx dentro do contentor)**

```nginx
pid /tmp/nginx/nginx.pid;
events { worker_connections 1024; }
http {
  include /etc/nginx/mime.types;
  default_type application/octet-stream;
  sendfile on;
  access_log /dev/stdout;
  error_log /dev/stderr;
  client_body_temp_path /tmp/nginx/client_body;
  proxy_temp_path /tmp/nginx/proxy;
  fastcgi_temp_path /tmp/nginx/fastcgi;
  uwsgi_temp_path /tmp/nginx/uwsgi;
  scgi_temp_path /tmp/nginx/scgi;

  server {
    listen 8080;
    server_name _;
    root /var/www/html/public;
    index index.php;

    location / {
      try_files $uri $uri/ /index.php?$query_string;
    }
    location ~ \.php$ {
      fastcgi_pass 127.0.0.1:9000;
      fastcgi_index index.php;
      include fastcgi_params;
      fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
      fastcgi_param PATH_INFO $fastcgi_path_info;
    }
    # negar ficheiros ocultos (ex.: .env, .git)
    location ~ /\.(?!well-known).* { deny all; }
  }
}
```

- [ ] **Step 1c: `docker/www.conf` (pool php-fpm)**

```ini
[www]
user = appuser
group = appuser
listen = 127.0.0.1:9000
pm = dynamic
pm.max_children = 5
pm.start_servers = 2
pm.min_spare_servers = 1
pm.max_spare_servers = 3
```

- [ ] **Step 2: `docker/entrypoint.sh` (migrations + seeders automáticos no primeiro arranque)**

```bash
#!/bin/sh
set -e

echo "À espera da base de dados..."
until php -r "
try { new PDO('mysql:host=' . getenv('DB_HOST') . ';port=' . getenv('DB_PORT'), getenv('DB_USERNAME'), getenv('DB_PASSWORD')); echo 'ok'; }
catch (Throwable \$e) { exit(1); }
" 2>/dev/null; do
  sleep 3
done
echo "Base de dados disponível."

if ! php artisan migrate --force; then
  echo "migrate falhou" >&2
  exit 1
fi

# seeders só na primeira criação (tabela vazia)
COUNT=$(php artisan tinker --execute="echo \App\Models\Jogo::count();" 2>/dev/null || echo 0)
if [ "$COUNT" = "0" ]; then
  php artisan db:seed --force
  php artisan cache:clear
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

# php-fpm em segundo plano (ouve 127.0.0.1:9000); pid e err para /tmp/nginx (gravável por appuser)
php-fpm --daemonize --pid /tmp/nginx/php-fpm.pid 2>/tmp/nginx/php-fpm.err
# esperar o php-fpm aceitar ligações antes de servir
until php -r '$s=@fsockopen("127.0.0.1",9000); if($s){fclose($s);exit(0);} exit(1);' 2>/dev/null; do
  sleep 1
done

# nginx em primeiro plano (é este processo que mantém o contentor vivo); ouve 8080
exec nginx -g 'daemon off;'
```

- [ ] **Step 3: `docker-compose.yaml` (app só em 127.0.0.1 + db com volume)**

```yaml
services:
  app:
    build: .
    restart: unless-stopped
    ports:
      - "127.0.0.1:8080:8080"   # só loopback do anfitrião -> nginx do contentor (HTTP)
    env_file: .env
    environment:
      DB_HOST: db
      APP_CONTAINER_NAME: ${APP_CONTAINER_NAME:-app-videojogos}
    depends_on:
      db:
        condition: service_healthy
    volumes:
      - storage-data:/var/www/html/storage

  db:
    image: mysql:8.0
    restart: unless-stopped
    environment:
      MYSQL_DATABASE: videojogos
      MYSQL_USER: videojogos
      MYSQL_PASSWORD: ${DB_PASSWORD}
      MYSQL_ROOT_PASSWORD: ${DB_ROOT_PASSWORD}
    volumes:
      - db-data:/var/lib/mysql
    healthcheck:
      test: ["CMD", "mysqladmin", "ping", "-h", "localhost", "-u", "root", "-p${DB_ROOT_PASSWORD}"]
      interval: 5s
      timeout: 5s
      retries: 20

volumes:
  db-data:
  storage-data:
```

**Nota Oracle (não é o nosso caminho — só por referência):** numa VM Oracle ARM acrescentar-se-ia `platform: linux/arm64` ao serviço `app`. Como escolhemos **Azure (x86)**, não é preciso. O `mysql:8.0` funciona em x86 sem ajustes.

- [ ] **Step 3b: `.dockerignore` (não metemos segredos nem lixo na imagem)**

```
.env
.git
node_modules
vendor
storage/logs/*
bootstrap/cache/*
tests/
*.md
```

> O `.env` **não** deve entrar na imagem (os segredos chegam por `env_file` no compose, só em runtime). Isto cumpre a regra «sem .env no repositório/imagem».

- [ ] **Step 4: `.env` de produção (nunca no repo)**

Copiar `.env.example` → `.env` e ajustar:

```
APP_NAME=Videojogos
APP_ENV=production
APP_DEBUG=false
APP_URL=https://SUBDOMINIO.DOMINIO.me
APP_CONTAINER_NAME=app-videojogos-a22607200

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=videojogos
DB_USERNAME=videojogos
DB_PASSWORD=<palavra-passe-forte-1>
DB_ROOT_PASSWORD=<palavra-passe-forte-2>
```

Gerar `APP_KEY` com `php artisan key:generate` localmente (ou `docker compose run --rm app php artisan key:generate` na VM). **O `.env` só existe na VM e no portátil — nunca no GitHub.** Transferir para a VM via `scp` (Task 7).

- [ ] **Step 5: Versão e identificação na página inicial**

Em `config/app.php`: `'version' => 'v1.0',`.

Criar `resources/views/partials/footer-info.blade.php`:

```blade
<footer style="margin-top:2rem; padding:1rem; border-top:1px solid #ccc; font-size:0.9rem;">
    <p>João Victor Dionisio da Costa · a22607200 · Versão: {{ config('app.version') }} · Contentor: {{ env('APP_CONTAINER_NAME', 'app') }}</p>
    <p>Caminho do pedido: browser → DNS → firewall da cloud → firewall da VM → Nginx (HTTPS) → contentor</p>
</footer>
```

Incluir no layout principal (`resources/views/layouts/`): `@include('partials.footer-info')` antes de `</body>`.

- [ ] **Step 6: Testar o build e a stack localmente (Docker Desktop) — a prova da arquitetura**

```bash
cd /Users/joao_costa/cloud-p1
# .env local só para testar (NUNCA commitar)
cp .env.example .env    # ajustar DB_PASSWORD, DB_ROOT_PASSWORD; gerar APP_KEY
php artisan key:generate || docker compose run --rm app php artisan key:generate

docker compose up -d --build
docker compose ps                       # app + db (db healthy)
curl -I http://127.0.0.1:8080           # esperado: HTTP/1.1 200 (ou 302 para /login)
curl -s http://127.0.0.1:8080 | grep -i "a22607200"   # rodapé com nome/número/versão
docker compose logs app --tail 30       # ver nginx + php-fpm arrancar sem erros
docker compose down
```

Expected: build termina sem erros; `curl` recebe **200**; o rodapé mostra nome/número/versão; nos logs vê-se o php-fpm a aceitar ligações e o nginx a ouvir 8080. **Isto é o que torna a madrugada exequível: a arquitetura (nginx no contentor → php-fpm → Laravel) já foi provada antes, em HTTP local.** Se falhar aqui, corrigir hoje — não à 1 da manhã.

> **Fallback se o nginx+php-fpm sem root falhar localmente** (permissões em /tmp, pid, ou 502): o caminho simples é correr o contentor **como root** e o nginx na **porta 80**. Nesse caso: (1) remover `USER appuser` do Dockerfile, (2) no `docker/nginx.conf` trocar `listen 8080` → `listen 80` e `pid /tmp/nginx/nginx.pid` → `pid /var/run/nginx.pid`, (3) no compose trocar `127.0.0.1:8080:8080` → `127.0.0.1:8080:80`. Perde-se a sub-valorização «sem root», mas mantêm-se multi-stage + tamanho + todo o resto. **Decidir no teste local, não na madrugada.**

**Fallback de emergência (se Laravel+MySQL bloquear > 30 min na VM):** trocar para SQLite — no `.env`: `DB_CONNECTION=sqlite`, remover o serviço `db` do compose e o `depends_on`, e no Dockerfile trocar `pdo_mysql` por nada (pdo_sqlite já vem no php:8.3-alpine). Perde-se a valorização «dois contentores» mas cumpre-se tudo o resto. Decidir na hora, não hesitar.

- [ ] **Step 7: Commit**

```bash
git add Dockerfile docker-compose.yaml docker/entrypoint.sh docker/nginx.conf docker/www.conf .dockerignore config/app.php resources/views .gitignore
git commit -m "feat: Dockerfile multi-stage (nginx+php-fpm em 8080) e compose app + mysql"
```

---

### Task 4: Rota/página de verificação local

**Files:**
- Modify: `routes/web.php`

- [ ] **Step 1: Testar a app localmente**

```bash
cd /Users/joao_costa/cloud-p1
composer install
php artisan serve
```

Abrir `http://localhost:8000` — confirmar que a listagem, o filtro por plataforma, o detalhe e a página da relação funcionam e que o rodapé mostra nome/número/versão/caminho do pedido.

- [ ] **Step 2: Commit se houver alterações**

```bash
git add -A && git commit -m "feat: identificação do aluno e versão na página inicial" || true
```

---

### Task 5: Criar a VM e acesso SSH (25 min)

**Files:** nenhum no repo (tudo na VM/portail).

- [ ] **Step 1: Fornecedor já decidido — Azure for Students**

A conta Azure for Students está verificada (crédito 100 USD). Não criar conta nova à noite. Confirmar no portal.azure.com → Subscrições que está activa e com crédito (PL00-A2).

- [ ] **Step 2: Criar a VM no portal (método PL01)**

Parâmetros (justificar no documento — Task 10):
- **Nome:** `proj-jc-a22607200` (próprio, ≠ VM das aulas; criado depois de 26/11/2026).
- **Imagem:** Ubuntu Server 24.04 LTS (x86).
- **Tamanho:** `Standard_B1s` (1 vCPU / 1 GB). Justificação: catálogo pequeno de ~20 jogos; 1 GB chega **com swap** (Task 6). Muda-se depois com a VM parada.
- **Região:** `West Europe` (mesma do grupo de recursos rg-cc-<nº>). Justificação: latência baixa a partir de PT + dados sob jurisdição UE (RGPD). **Irreversível** — escolher bem.
- **Autenticação:** chave SSH pública (`~/.ssh/id_ed25519_cloudp1.pub`, da Task 1). **Utilizador admin:** criar um próprio (ex.: `aluno`) — **não** usar `root`, `admin` nem `azureuser` (PL01-B2).
- **IP público:** criar um **Public IP estático** (Standard, SKU estático) **antes/anexado à VM** — o IP dinâmico muda ao reiniciar e parte o registo A (PL01-D3). É este IP fixo que vai para o DNS.
- **Rede/NSG:** regras de entrada só para **22 (SSH — administração)**, **80 (HTTP — desafio ACME do Let's Encrypt + redirect 301)**, **443 (HTTPS — tráfego da app)**. Nada mais. (Saída livre.)
- **Disco:** SSD Standard (o Premium é mais caro).

> Inventariar os recursos criados (PL01-B3): VM, disco, IP público, interface de rede, rede virtual, NSG. Anotar quais continuam a custar com a VM parada (disco + IP estático). Para não gastar crédito entre sessões: **Parar (desalocada)** pelo portal, não `shutdown` interno.

- [ ] **Step 3: Registo A do DNS — fazer JÁ, não deixar para o fim**

No painel do domínio .me: criar `app` → tipo **A** → valor = IP da VM. Guardar screenshot com data. A propagação pode demorar horas; quanto mais cedo, melhor. Confirmar com:

```bash
nslookup app.DOMINIO.me
```

Expected: responde com o IP da VM (pode demorar — se não resolver em 15 min, continuar o plano e repetir mais tarde; o certbot só corre quando o DNS resolver).

- [ ] **Step 4: SSH por chave e hardening**

```bash
ssh cloudp1   # usa ~/.ssh/config da Task 1
```

Na VM:

```bash
sudo cp /etc/ssh/sshd_config /etc/ssh/sshd_config.bak
sudo sed -i 's/^#\?PasswordAuthentication.*/PasswordAuthentication no/' /etc/ssh/sshd_config
sudo sed -i 's/^#\?PermitRootLogin.*/PermitRootLogin no/' /etc/ssh/sshd_config
sudo systemctl restart ssh
sudo sshd -T | grep -Ei 'passwordauthentication|permitrootlogin'
```

Expected: `passwordauthentication no` e `permitrootlogin no`. **Testar nova sessão SSH antes de fechar a atual** (reversível): `ssh -i ~/.ssh/id_ed25519_cloudp1 <UTILIZADOR-ADMIN>@IP` (o utilizador é o que criou na Task 5, ex.: `aluno`).

```bash
sudo apt update && sudo apt upgrade -y
```

- [ ] **Step 5: Evidência inicial**

```bash
hostnamectl && uptime && free -h
```

Guardar a saída (Task 9). Screenshot do portal com a **data de criação da VM** (critério de avaliação — VM tem de ser posterior a 26/11).

---

### Task 6: Docker, firewall da VM e fail2ban (35 min)

- [ ] **Step 0: Swap 1 GB (PL02 Parte E) — obrigatório ANTES do Docker/build**

A B1s tem 1 GB de RAM; `npm run build` (Vite) + Composer podem ser mortos sem mensagem clara. Criar swap já (PL04: «lembra-te do swap que criaste na PL02; vai ser preciso»).

```bash
sudo fallocate -l 1G /swapfile
sudo chmod 600 /swapfile
sudo mkswap /swapfile
sudo swapon /swapfile
echo '/swapfile none swap sw 0 0' | sudo tee -a /etc/fstab   # sobrevive a reboot
free -h        # confirmar linha "Swap: 1.0Gi"
```

Expected: `free -h` mostra ~1 Gi de swap. Se o build do Laravel ainda assim for morto (OOM), subir para 2 GB (`sudo swapoff /swapfile && sudo fallocate -l 2G /swapfile && sudo mkswap /swapfile && sudo swapon /swapfile`).

- [ ] **Step 1: Docker do repositório oficial (PL04-A)**

```bash
sudo apt install -y ca-certificates curl gnupg
sudo install -m 0755 -d /etc/apt/keyrings
curl -fsSL https://download.docker.com/linux/ubuntu/gpg | sudo gpg --dearmor -o /etc/apt/keyrings/docker.gpg
echo "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.gpg] https://download.docker.com/linux/ubuntu $(lsb_release -cs) stable" | sudo tee /etc/apt/sources.list.d/docker.list > /dev/null
sudo apt update
sudo apt install -y docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
sudo usermod -aG docker $USER
newgrp docker
docker --version && docker compose version
```

Expected: versões impressas sem erro. **Não usar `docker.io`/`docker-compose` do Ubuntu** (PL04-A): só o repositório oficial dá as versões atuais e o plugin `compose`.

- [ ] **Step 2: Firewall da VM — UFW (Azure)**

> **Ordem que salva a sessão (PL02):** permitir SSH **antes** de `ufw enable`. Como a regra 22 já entra primeiro, a ligação SSH atual não cai. Copiar cada ficheiro antes de alterar (reversível).

```bash
sudo cp /etc/ufw/user.rules /etc/ufw/user.rules.bak 2>/dev/null || true
sudo ufw allow 22/tcp   # SSH — administração da VM (só por chave)
sudo ufw allow 80/tcp   # HTTP — desafio ACME do Let's Encrypt e redirect 301 para HTTPS
sudo ufw allow 443/tcp  # HTTPS — tráfego da aplicação
sudo ufw enable
sudo ufw status verbose
```

Expected: três regras ALLOW + DENY (incoming) por defeito. **As duas firewalls têm de ser coerentes:** o NSG (cloud) e o UFW (VM) abrem as mesmas portas 22/80/443. Se uma fechar o que a outra abre, o tráfego pára — por isso justificar cada porta no documento.

> **Nota (não é o nosso caminho):** na Oracle a firewall da VM seria `iptables` guardado em `rules.v4` (nunca UFW), com loopback + ESTABLISHED primeiro e DROP no fim. Como escolhemos Azure, usamos UFW.

- [ ] **Step 3: fail2ban**

```bash
sudo apt install -y fail2ban
sudo tee /etc/fail2ban/jail.local > /dev/null <<'EOF'
[sshd]
enabled = true
port = ssh
maxretry = 5
bantime = 10m
findtime = 10m
EOF
sudo systemctl enable --now fail2ban
sudo fail2ban-client status sshd
```

Expected: `Status for the jail: sshd` com filtro Active.

- [ ] **Step 4: Actualizações automáticas (valorização)**

```bash
sudo apt install -y unattended-upgrades
sudo dpkg-reconfigure -plow unattended-upgrades   # aceitar <yes>
```

- [ ] **Step 5: Evidências**

```bash
sudo ss -tlnp
```

Guardar saídas de `ufw status verbose`, `fail2ban-client status sshd`, `ss -tlnp`, `free -h` (swap) e `docker --version`. (Na Oracle seria `iptables -L INPUT -n --line-numbers`; nós usamos UFW.)

---

### Task 7: Aplicação em contentores na VM (60 min)

- [ ] **Step 1: Transferir código e .env**

No portátil:

```bash
cd /Users/joao_costa/cloud-p1
scp -r . cloudp1:~/cloud-p1
scp .env cloudp1:~/cloud-p1/.env
```

(O `.env` via scp, nunca via git.)

- [ ] **Step 2: Build e arranque na VM**

```bash
cd ~/cloud-p1
docker compose up -d --build
docker compose ps
```

Expected: `app` e `db` Up. O entrypoint espera o MySQL (healthcheck), corre `migrate --force` e `db:seed --force` na primeira vez.

Se o build falhar: ler a saída do `docker compose build`, corrigir **hoje não é possível — usar o fallback SQLite da Task 3 Step 6 se bloquear > 15 min**.

- [ ] **Step 3: Verificar o contentor só em 127.0.0.1**

```bash
docker ps
curl -I http://127.0.0.1:8080
```

Expected: `docker ps` mostra `127.0.0.1:8080->8080/tcp` (não `0.0.0.0:8080`); curl responde (pode ser 302/200 conforme a rota). **Esta saída é evidência directa do requisito 7 e pergunta da defesa.** O `curl -I http://127.0.0.1:8080` fala HTTP com o nginx **dentro do contentor**, que serve o Laravel — é exactamente o que o Nginx do anfitrião vai fazer em proxy.

- [ ] **Step 4: Dados na base de dados**

```bash
docker compose exec db mysql -u videojogos -p"$DB_PASSWORD" -e "SELECT COUNT(*) FROM jogos;" videojogos
```

(Ou confirmar via `docker compose exec app php artisan tinker --execute="echo \App\Models\Jogo::count();"`)

Expected: contagem > 0 (seeders correram).

- [ ] **Step 5: Sobreviver a reboot (requisito 6)**

```bash
sudo reboot
# aguardar ~60s, voltar a entrar:
ssh cloudp1
docker compose ls && docker ps
```

Expected: contentores Up sozinhos (`restart: unless-stopped`). **Tirar screenshot disto — é evidência do requisito 6.**

- [ ] **Step 6: Commit na VM? Não — commitar só o que mudou no repo local se houver correções**

```bash
# no portátil, se corrigiu ficheiros:
git add -A && git commit -m "fix: ajustes do compose/Dockerfile provados na VM" && git push
```

---

### Task 8: Nginx proxy inverso + HTTPS + redirect (50 min)

**Pré-condição:** `nslookup app.DOMINIO.me` resolve para o IP da VM (Task 5 Step 3). Se ainda não resolver, fazer tudo exceto o certbot e voltar ao certbot quando resolver.

- [ ] **Step 1: Instalar Nginx e certbot**

```bash
sudo apt install -y nginx
sudo snap install core && sudo snap refresh core
sudo snap install --classic certbot
sudo ln -s /snap/bin/certbot /usr/bin/certbot
```

- [ ] **Step 2: Config do proxy (copiar de `nginx/app.conf` do repo)**

No portátil o ficheiro já existe (Task 3). Na VM:

```bash
sudo cp /etc/nginx/sites-available/default /etc/nginx/sites-available/default.bak
sudo tee /etc/nginx/sites-available/app > /dev/null <<'EOF'
server {
    listen 80;
    server_name app.DOMINIO.me;

    location /.well-known/acme-challenge/ {
        root /var/www/certbot;
    }

    location / {
        proxy_pass http://127.0.0.1:8080;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
    }
}
EOF
sudo mkdir -p /var/www/certbot
sudo ln -sf /etc/nginx/sites-available/app /etc/nginx/sites-enabled/app
sudo rm -f /etc/nginx/sites-enabled/default
sudo nginx -t && sudo systemctl reload nginx
```

Expected: `nginx -t` OK. Testar: `curl -I http://app.DOMINIO.me` → 200/302 do Laravel.

- [ ] **Step 3: Certificado Let's Encrypt**

```bash
sudo certbot certonly --webroot -w /var/www/certbot -d app.DOMINIO.me --agree-tos -m p8626@islagaia.pt --no-eff-email
sudo certbot certificates
```

Expected: certificado válido listado. (Se o DNS não propagar, o certbot falha — é o único ponto do plano que depende de espera.)

- [ ] **Step 4: HTTPS + redirect + cabeçalhos de segurança (valorização)**

Substituir o server block por:

```nginx
server {
    listen 80;
    server_name app.DOMINIO.me;
    location /.well-known/acme-challenge/ { root /var/www/certbot; }
    location / { return 301 https://$host$request_uri; }
}

server {
    listen 443 ssl;
    server_name app.DOMINIO.me;

    ssl_certificate     /etc/letsencrypt/live/app.DOMINIO.me/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/app.DOMINIO.me/privkey.pem;

    add_header X-Content-Type-Options "nosniff" always;
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;

    location / {
        proxy_pass http://127.0.0.1:8080;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
    }
}
```

```bash
sudo nginx -t && sudo systemctl reload nginx
curl -I http://app.DOMINIO.me     # esperado: 301 → https
curl -I https://app.DOMINIO.me    # esperado: 200 + cabeçalhos de segurança
```

- [ ] **Step 5: Renovação automática**

```bash
sudo systemctl list-timers | grep certbot   # ou: sudo certbot renew --dry-run
```

Expected: timer activo / dry-run sem erros.

- [ ] **Step 6: Copiar a config final para o repo e commitar**

No portátil: actualizar `nginx/app.conf` com a versão final (HTTPS + headers) e:

```bash
git add nginx/app.conf && git commit -m "feat: nginx reverse proxy com HTTPS e headers de segurança" && git push
```

---

### Task 9: Evidências com data (15 min)

**Files:**
- Create: `evidencias/` no repo (pode ser só local; o PDF usa estas saídas)

- [ ] **Step 1: Correr o anexo do enunciado e guardar tudo**

```bash
cd ~/cloud-p1  # na VM
mkdir -p ~/evidencias && cd ~/evidencias
{
  echo "=== $(date) ==="
  hostnamectl && uptime && free -h
  echo "=== SSH ==="
  sudo sshd -T | grep -Ei 'passwordauthentication|permitrootlogin'
  sudo fail2ban-client status sshd
  echo "=== Firewalls e portas ==="
  sudo ufw status verbose
  sudo ss -tlnp
  echo "=== Contentores ==="
  docker ps && docker compose ls
  docker images
  curl -I http://127.0.0.1:8080
  echo "=== Nginx, DNS e HTTPS ==="
  sudo nginx -t
  nslookup app.DOMINIO.me
  curl -I http://app.DOMINIO.me && curl -I https://app.DOMINIO.me
  sudo certbot certificates
} | tee evidencia-$(date +%Y-%m-%d).txt
```

- [ ] **Step 2: Screenshots com data visível**

1. Portal cloud: data de criação da VM.
2. NSG (cloud) + UFW (VM), regra a regra — as duas firewalls coerentes.
3. `docker ps` com `127.0.0.1:8080`.
4. Browser em `https://app.DOMINIO.me` com **cadeado visível** e a página com nome/número/versão.
5. Listagem com filtro aplicado + detalhe + página da relação (herdado do PWS1, mas useful aqui também).

- [ ] **Step 3: Trazer para o portátil**

```bash
scp -r cloudp1:~/evidencias /Users/joao_costa/cloud-p1/evidencias
```

---

### Task 10: Documento PDF (35 min)

**Files:**
- Create: `docs/entrega-p1.md` → PDF `Entrega-P1-a22607200.pdf`

- [ ] **Step 1: Escrever as 5 secções (≤ 4 páginas sem capa/anexos)**

1. **Identificação:** nome, nº a22607200, fornecedor (**Azure for Students**), região (West Europe), IP estático, subdomínio, URL do repo GitHub.
2. **Arquitectura:** diagrama do caminho de um pedido com portas de cada camada: browser → DNS (registo A do subdomínio → IP estático) → NSG da cloud (22/80/443) → UFW da VM (mesmas portas) → Nginx do anfitrião :80/:443 (TLS termina aqui, `proxy_pass`) → contentor app **127.0.0.1:8080** (nginx dentro do contentor → php-fpm 127.0.0.1:9000 → Laravel) → contentor db :3306 (só rede interna do compose, sem porta publicada).
3. **Decisões:** requisito a requisito com justificação — porquê Ubuntu 24.04 (LTS, suporte até 2029), porquê `Standard_B1s` (catálogo pequeno ~20 jogos; 1 GB + swap 1 GB), porquê cada porta (22 administração só por chave; 80 só para desafio ACME + redirect 301; 443 tráfego real), porquê `127.0.0.1:8080` (o contentor nunca é atingível directamente; só o Nginx do anfitrião fala com ele), porquê nginx+php-fpm no mesmo contentor (o anfitrião faz proxy HTTP; a app serve Laravel inteira), porquê multi-stage + user não-root `appuser` (imagem menor, superfície de ataque reduzida), porquê `restart: unless-stopped` (reboot sem intervenção), porquê IP estático (o dinâmico mudava e partia o DNS).
4. **Evidências:** colar as saídas da Task 9 **com a data** (`=== 2026-12-15 ... ===`) + screenshots numerados.
5. **Uso de IA:** honesto — ferramentas usadas (Qoder), o que foi pedido (planos, comandos, explicação de conceitos), o que foi verificado à mão e como (cada comando foi lido e compreendido antes de correr; `docker ps`, `curl`, firewalls testados um a um), o que foi rejeitado (se aplicável). **Não copiar texto de declaracões de outros projects; a defesa pergunta sobre isto.**

- [ ] **Step 2: Gerar o PDF**

Opção A (local): `docs/entrega-p1.md` → `pandoc docs/entrega-p1.md -o Entrega-P1-a22607200.pdf` (requer pandoc; se não existir, opção B).
Opção B: escrever no Google Docs/Word e exportar PDF. Contar páginas: **máximo 4 sem capa e anexos** — as evidências longas vão para anexos.

- [ ] **Step 3: Commit final do repo**

```bash
git add -A && git commit -m "docs: documento de entrega P1 e evidências" && git push
```

Confirmar: repo tem código + Dockerfile + compose.yaml + nginx/app.conf, commits ao longo do trabalho, **zero .env/chaves/palavras-passe** (`git log -p | grep -i password` para auditoria rápida).

---

### Task 11: Entrega + preparação da verificação (16/12)

- [ ] **Step 1: Entregar o PDF no Moodle até 16/12 23h59.** Screenshot da confirmação.

- [ ] **Step 2: Ensaio da verificação (5 min, ao vivo, 17/12)**

Roteiro a praticar:
1. Portal: data de criação da VM → SSH com a chave (`ssh cloudp1`).
2. `docker ps` → mostrar `127.0.0.1:8080`.
3. Browser: `https://app.DOMINIO.me` com cadeado → mostrar nome/número/versão/caminho do pedido na página.
4. Firewalls regra a regra (NSG na cloud + UFW na VM + fail2ban).

Respostas preparadas para as perguntas típicas:
- «Se tirasses o `127.0.0.1` do compose.yaml, quem passava a chegar ao contentor?» → O `ports: "8080:8080"` sem o bind publicava em `0.0.0.0`, ou seja, em todas as interfaces da VM. Como o NSG da cloud só abre 22/80/443, o tráfego externo ainda seria bloqueado na cloud — mas a VM ficava com a porta 8080 aberta localmente e qualquer processo/processo na VM (ou qualquer host que alcance a VM se o NSG abrisse) acededia directamente ao contentor, saltando o Nginx do anfitrião, o TLS e os headers de segurança. A defesa em profundidade depende das duas camadas estarem coerentes.
- «Apaga-se o registo A: o que deixa de funcionar, e quando?» → Novos visitors deixam de resolver `app.DOMINIO.me` (NXDomain) e não chegam à app; conexões HTTPS já estabelecidas podem continuar até ao timeout; o certbot deixa de conseguir renovar (o desafio HTTP também falha), então depois de ~90 dias o certificado expira. O que **não** muda: a VM, os contentores e o acesso por IP direto.

- [ ] **Step 3: Checklist final dos 10 requisitos obrigatórios**

| # | Requisito | Onde verificar |
|---|---|---|
| 1 | VM nova Ubuntu 24.04, nome/região/tamanho justificados | portal + Task 10 secção 3 |
| 2 | SSH só por chave, sistema actualizado | `sshd -T` |
| 3 | Firewall cloud só 22/80/443 | NSG |
| 4 | Firewall VM activa (UFW) | `ufw status verbose` |
| 5 | fail2ban jail sshd | `fail2ban-client status sshd` |
| 6 | Docker oficial + compose arranca após reboot | `docker compose ls` pós-reboot |
| 7 | Contentor só em 127.0.0.1 | `docker ps` |
| 8 | App tua, Dockerfile teu, página inicial com nome/número/versão/caminho | browser |
| 9 | Nginx anfitrião proxy inverso | `nginx -t` + `curl -I` |
| 10 | Subdomínio A + HTTPS Let's Encrypt + redirect | `nslookup`, `curl -I`, cadeado |

---

## Riscos e mitigação

| Risco | Mitigação |
|---|---|
| DNS não propaga a tempo | Registo A criado na Task 5 (cedo); certbot é o único passo dependente; repetir `nslookup` a cada bloco |
| B1s sem capacidade / quota no Azure | Trocar de região (West↔North Europe) ou de tamanho; a conta students raramente tem «Out of host capacity» — se acontecer, é raro e resolve-se mudando região |
| Build Laravel (Vite+Composer) morto por falta de RAM | Swap 1 GB criado na Task 6 Step 0 (subir para 2 GB se ainda assim falhar); build já testado localmente (Task 3 Step 6) |
| Build Laravel+MySQL falha na madrugada | Build já testado localmente (Task 3 Step 6); fallback SQLite documentado |
| Bloqueio > 15 min em qualquer tarefa | Saltar e voltar; documento + evidências valem mais que um requisito extra |
| Esquecer-se de algo antes das 23h59 de 16/12 | Há o dia 16 inteiro como margem (P2); a madrugada é 15/12 |

**Nota de calendário:** hoje é **15/12**. O prazo da Parte 1 é **16/12 às 23h59** (Moodle), verificação ao vivo **17/12**, defesa **07/01**. A preparação (P0, Tarefas 1–4) faz-se hoje à tarde; a main run (P1, Tarefas 5–10, ~4h) é a **madrugada de hoje para amanhã**; o dia **16** fica como margem (P2) para correções e entrega. O TP01 (PWS1) já foi submetido (14/12) — este plano é só sobre o **Projecto P1 de Cloud Computing**.