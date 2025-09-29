# SaaS Estética — Backend (Deploy fácil no Railway)

Este pacote **não exige instalar nada no seu computador**.
Ao rodar no Railway, o script `bootstrap.sh` cria um projeto Laravel automaticamente,
instala os pacotes e aplica este código (overlay).

## Como usar (passos simples)
1) Envie este conteúdo para um repositório no GitHub (ex.: `saas-estetica-backend`).
2) No Railway: New Project → Deploy from GitHub → selecione o repositório.
3) Em **Service Settings → Start Command**, coloque:
```
bash bootstrap.sh
```
4) Em **Variables**, adicione (use credenciais do Postgres/Redis criados no Railway):
```
APP_NAME=SaaSEstetica
APP_ENV=production
APP_KEY=
APP_TIMEZONE=America/Fortaleza

DB_CONNECTION=pgsql
DB_HOST=${PGHOST}
DB_PORT=${PGPORT}
DB_DATABASE=${PGDATABASE}
DB_USERNAME=${PGUSER}
DB_PASSWORD=${PGPASSWORD}

CACHE_DRIVER=redis
QUEUE_CONNECTION=redis
REDIS_HOST=${REDIS_HOST}
REDIS_PORT=${REDIS_PORT}

STRIPE_KEY=sk_test_xxx
STRIPE_WEBHOOK_SECRET=whsec_xxx
STRIPE_PRICE_PRO=price_test_xxx

WHATSAPP_PHONE_ID=
WHATSAPP_TOKEN=
```

5) Clique **Deploy**. No final, você terá uma URL pública (ex.: `https://...up.railway.app`).

---

## Rotas principais (protegidas por token Sanctum)
- Services: `GET/POST/PATCH/DELETE /api/services`
- Professionals: `GET/POST/PATCH/DELETE /api/professionals`
- Appointments: `POST /api/appointments`, `PATCH /api/appointments/{id}/cancel`, `GET /api/professionals/{id}/slots`
- Agenda semanal: `GET /api/agenda/weekly?professional_id=&from=YYYY-MM-DD`
- Billing (Stripe): `POST /api/billing/checkout`, `POST /api/billing/cancel`
- Reports: `GET /api/reports/weekly`, `GET /api/reports/monthly`

## Rota pública por slug (sem token)
- `GET /api/public/{slug}/services`
- `GET /api/public/{slug}/professionals`
- `GET /api/public/{slug}/professionals/{id}/slots?date=YYYY-MM-DD`
- `POST /api/public/{slug}/appointments`

Usuário demo (criado pelo seed):
- Email: `owner@demo.com`
- Senha: `password`
