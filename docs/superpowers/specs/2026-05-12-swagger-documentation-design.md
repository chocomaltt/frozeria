# Swagger/OpenAPI Documentation — Design Spec

**Date:** 2026-05-12
**Project:** Frozeria (Laravel 12 frozen food inventory management)
**Package:** darkaonline/l5-swagger

---

## Overview

Add OpenAPI 3.0 documentation to Frozeria using L5-Swagger. PHPDoc `@OA\` annotations are added directly to existing controllers and models. L5-Swagger reads these annotations and generates a Swagger UI at `/api/documentation`. No new routes or API layer is created — this is documentation only.

---

## Architecture

- **Package:** `darkaonline/l5-swagger` installed via Composer
- **Annotation style:** OpenAPI 3.0 `@OA\` PHPDoc blocks inline in PHP files
- **Spec output:** Auto-generated `storage/api-docs/api-docs.json`
- **UI endpoint:** `/api/documentation` (no auth guard)
- **Generation:** `L5_SWAGGER_GENERATE_ALWAYS=true` in `.env` for local dev

The package scans configured directories for `@OA\` annotations and compiles them into a single OpenAPI JSON spec. Swagger UI is served as a built-in view at the documentation endpoint.

---

## What Gets Annotated

### Top-level info block
- `app/Http/Controllers/Controller.php` — `@OA\Info` with app title (Frozeria), version (1.0.0), description, and server URL

### Models (schemas)
- `app/Models/Item.php` — `@OA\Schema` with all fields: id, name, stock, price, description, photo, category_id, created_at, updated_at
- `app/Models/Category.php` — `@OA\Schema` with id, name, created_at, updated_at

### Controllers (operations)
**ItemController** — 5 operations:
- `index` — GET /items, query params: search (string), category_id (integer)
- `store` — POST /items, multipart/form-data body with all item fields
- `show` — GET /items/{id}
- `update` — PUT /items/{id}, multipart/form-data body
- `destroy` — DELETE /items/{id}

**CategoryController** — 5 operations:
- `index` — GET /categories
- `store` — POST /categories, body: name (string)
- `edit` — GET /categories/{id}/edit
- `update` — PUT /categories/{id}, body: name (string)
- `destroy` — DELETE /categories/{id}

**ProfileController** — 3 operations:
- `edit` — GET /profile
- `update` — PATCH /profile, body: name, email
- `destroy` — DELETE /profile

---

## Auth Note

All routes are behind Laravel's session-based `auth` middleware. Swagger UI's "Try it out" feature will not work without an active session cookie. The documentation describes route shapes and data schemas only — it is not a callable API. A note to this effect is included in the `@OA\Info` description.

---

## Configuration

`.env` additions:
```
L5_SWAGGER_GENERATE_ALWAYS=true
```

`config/l5-swagger.php` (published via artisan):
- `documentations.default.paths.annotations` → points to `app/` directory
- `documentations.default.paths.docs` → `storage/api-docs`
- `documentations.default.paths.docs_json` → `api-docs.json`

---

## File Changes Summary

| File | Change |
|------|--------|
| `composer.json` | Add `darkaonline/l5-swagger` to require |
| `config/l5-swagger.php` | Published config (vendor:publish) |
| `.env` | Add `L5_SWAGGER_GENERATE_ALWAYS=true` |
| `app/Http/Controllers/Controller.php` | Add `@OA\Info` block |
| `app/Models/Item.php` | Add `@OA\Schema` block |
| `app/Models/Category.php` | Add `@OA\Schema` block |
| `app/Http/Controllers/ItemController.php` | Add `@OA\` blocks to all 5 methods |
| `app/Http/Controllers/CategoryController.php` | Add `@OA\` blocks to all 5 methods |
| `app/Http/Controllers/ProfileController.php` | Add `@OA\` blocks to 3 methods |

---

## Out of Scope

- No new API routes or JSON responses
- No authentication on the `/api/documentation` endpoint
- No CI/CD spec validation
- No versioning beyond 1.0.0
