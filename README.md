# To-Do List - PHP Backend + Angular Frontend

Kompletan projekat za vaje iz programiranja spletnih aplikacij s PHP backendom i Angular frontendom.

## 📋 Funkcionalnosti

- ✅ CRUD operacije (Create, Read, Update, Delete) sa PDO
- ✅ RESTful API sa PHP
- ✅ MySQL baza podataka
- ✅ Docker okolina
- ✅ phpMyAdmin za upravljanje bazom
- ✅ Angular frontend sa HTTP komunikacijom

## 🏗️ Struktura projekta

```
projekt/
├── backend/
│   └── api.php              # PHP API endpoint
├── frontend/
│   ├── src/
│   │   ├── app/
│   │   │   ├── app.ts       # Angular component
│   │   │   ├── app.html     # Template
│   │   │   ├── app.css      # Stilovi
│   │   │   └── task.service.ts  # HTTP servis
├── docker-compose.yml       # Docker konfiguracija
├── Dockerfile              # PHP kontejner
├── apache-config.conf      # Apache konfiguracija
├── init.sql               # SQL schema i test podaci
└── README.md
```

## 🚀 Instalacija i pokretanje

### Preduvjeti

- Docker i Docker Compose instalirani
- Node.js i npm (za Angular)

### Korak 1: Pokreni Backend (Docker)

```bash
# Kloniraj projekat
git clone <repo-url>
cd projekt

# Pokreni Docker kontejnere
docker-compose up -d

# Proveri da li kontejneri rade
docker-compose ps
```

Backend će biti dostupan na:

- **API**: http://localhost:8080/api.php
- **phpMyAdmin**: http://localhost:8081

### Korak 2: Pokreni Angular Frontend

```bash
cd frontend

# Instaliraj zavisnosti
npm install

# Pokreni development server
ng serve

# Ili
npm start
```

Frontend će biti dostupan na: http://localhost:4200

## 📡 API Endpoints

### GET /api.php/tasks

Dohvaća sve taskove

```bash
curl http://localhost:8080/api.php/tasks
```

### POST /api.php/tasks

Kreira novi task

```bash
curl -X POST http://localhost:8080/api.php/tasks \
  -H "Content-Type: application/json" \
  -d '{"day":"MONDAY","hour":"10:00","task_name":"Meeting"}'
```

### PUT /api.php/task

Ažurira postojeći task

```bash
curl -X PUT http://localhost:8080/api.php/task \
  -H "Content-Type: application/json" \
  -d '{"day":"MONDAY","hour":"10:00","task_name":"Updated Meeting"}'
```

### DELETE /api.php/task

Briše jedan task

```bash
curl -X DELETE http://localhost:8080/api.php/task \
  -H "Content-Type: application/json" \
  -d '{"day":"MONDAY","hour":"10:00"}'
```

### DELETE /api.php/tasks

Briše sve taskove

```bash
curl -X DELETE http://localhost:8080/api.php/tasks
```

## 🗄️ Baza podataka

### ER Model

```
┌─────────────────┐
│     TASKS       │
├─────────────────┤
│ id (PK)         │
│ day             │
│ hour            │
│ task_name       │
│ created_at      │
│ updated_at      │
└─────────────────┘
```

### Pristup bazi

**phpMyAdmin**: http://localhost:8081

- Server: `db`
- Username: `root`
- Password: `rootpassword`
- Database: `todolist`

**Direktan MySQL pristup**:

```bash
docker exec -it todolist_db mysql -uroot -prootpassword todolist
```

### SQL export za predavanje

```bash
# Export baze
docker exec todolist_db mysqldump -uroot -prootpassword todolist > todolist_export.sql

# Import baze
docker exec -i todolist_db mysql -uroot -prootpassword todolist < todolist_export.sql
```

## 🧪 Testiranje

### Test API-ja sa curl

```bash
# Dodaj task
curl -X POST http://localhost:8080/api.php/tasks \
  -H "Content-Type: application/json" \
  -d '{"day":"FRIDAY","hour":"15:00","task_name":"Test Task"}'

# Dohvati sve taskove
curl http://localhost:8080/api.php/tasks

# Obriši task
curl -X DELETE http://localhost:8080/api.php/task \
  -H "Content-Type: application/json" \
  -d '{"day":"FRIDAY","hour":"15:00"}'
```

## 🎯 Ocenjivanje (prema uputstvima)

### Osnovni dio (35 bodova) ✅

- ✅ Delujoča spletna aplikacija sa PHP
- ✅ PDO konekcija na bazu
- ✅ CRUD operacije (branje, pisanje, ažuriranje, brisanje)
- ✅ Docker konfiguracija

### Dodatni bodovi (do 75 bodova ukupno)

- ✅ RESTful API arhitektura
- ✅ ER model i struktura baze
- ✅ Test podaci u bazi
- ✅ Frontend integracija
- ✅ Error handling
- ✅ CORS podrška

## 🔧 Development

### Zaustavi kontejnere

```bash
docker-compose down
```

### Restartuj kontejnere

```bash
docker-compose restart
```

### Logs

```bash
# Svi kontejneri
docker-compose logs -f

# Samo web kontejner
docker-compose logs -f web
```

### Reset baze podataka

```bash
docker-compose down -v
docker-compose up -d
```

## 📦 Priprema za predavanje

1. **Izvezi bazu**:

```bash
docker exec todolist_db mysqldump -uroot -prootpassword todolist > todolist_export.sql
```

2. **Zapakiraj projekat**:

```bash
zip -r projekt.zip backend/ frontend/ docker-compose.yml Dockerfile apache-config.conf init.sql todolist_export.sql README.md
```

3. **Proveri da sve radi**:
   - Restartuj Docker kontejnere
   - Testiraj sve API endpointe
   - Proveri frontend funkcionalnost

## 🐛 Troubleshooting

### Problem: Kontejneri se ne pokreću

```bash
docker-compose down -v
docker-compose up -d --build
```

### Problem: Frontend ne može pristupiti API-ju

- Proveri CORS headers u `api.php`
- Proveri da li backend radi na portu 8080
- Proveri Angular proxy konfiguraciju

### Problem: Baza se ne kreira

```bash
# Proveri logs
docker-compose logs db

# Ručno kreiraj bazu
docker exec -it todolist_db mysql -uroot -prootpassword -e "CREATE DATABASE todolist;"
docker exec -i todolist_db mysql -uroot -prootpassword todolist < init.sql
```

## 📝 Zagovor - Što pokazati

1. **Razvojno okolje** (Docker)
2. **ER model i struktura baze** (phpMyAdmin)
3. **PHP kod sa PDO** (api.php)
4. **CRUD operacije** (testiranje sa curl ili Postman)
5. **Frontend integracija** (Angular aplikacija)

## 👨‍💻 Autor

Projekat izrađen za predmet "Programiranje spletnih aplikacij"
