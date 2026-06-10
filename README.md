# Campus Library API

API REST en PHP con PDO y SQLite para gestionar libros, usuarios y préstamos. Representa fundamentos de backend, bases de datos y diseño de endpoints.

## Qué demuestra este proyecto

- Backend en PHP.
- API REST sin frameworks pesados.
- Persistencia con SQLite/PDO, fácilmente adaptable a MySQL.
- Endpoints organizados y respuestas JSON.
- GitHub Actions para validar sintaxis.

## Ejecutar

```bash
php -S localhost:8080 -t public
```

## Endpoints

```text
GET    /books
POST   /books
GET    /users
POST   /loans
GET    /loans
```

## Ejemplos

Crear libro:

```bash
curl -X POST http://localhost:8080/books   -H "Content-Type: application/json"   -d '{"title":"Clean Code","author":"Robert C. Martin","category":"Software"}'
```

Crear préstamo:

```bash
curl -X POST http://localhost:8080/loans   -H "Content-Type: application/json"   -d '{"book_id":1,"user_id":1}'
```
