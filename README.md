# CRM Translators (Yii2 Advanced + Vue.js + Docker)

Тестовое задание: Система управления графиком переводчиков. 
Автоматически фильтрует список специалистов в зависимости от текущего дня недели (будни/выходные).

## Стек технологий
- **Backend:** PHP 8.3 (Yii2 Advanced Framework)
- **Frontend:** Vue.js (через CDN) + Axios
- **Database:** MySQL 8.0
- **Environment:** Docker / Docker Compose

---

## Быстрый запуск

1. **Клонируйте репозиторий:**
```
   git clone <url_репозитория>
   cd crm-translators
   ```

### Запуск:

```
docker-compose up -d
```
### Зависимости и миграции:

```
docker-compose exec app composer install
docker-compose exec app php init --env=Development --overwrite=All
docker-compose exec app php yii migrate --interactive=0
docker-compose exec app php yii seed/fill
```

Главная страница (Frontend + Vue.js): http://localhost

REST API Endpoint: http://localhost/index.php?r=api/status

Backend (Админка Yii2): http://localhost/backend/web

### Troubleshoot:

Если вдруг под веслом будете запускать (WSL2), то нужно будет дать права на папки:
```
docker-compose exec app chmod -R 777 frontend/runtime frontend/web/assets backend/runtime backend/web/assets console/runtime
```