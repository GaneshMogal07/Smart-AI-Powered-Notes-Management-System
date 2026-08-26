# 🧠 AI-Powered Notes Management System (Laravel + AI)

> Production-grade Notes Management System built with **PHP 8.2 / Laravel 12**, featuring **AI-Powered Semantic Vector Search**, **LLM Text Summarization**, **Modern Responsive Frontend UI**, **OpenAPI 3.0 (Swagger)** interactive documentation, **Redis Caching**, and automated **PHPUnit Feature Tests**.

---

## 🌟 Features & Highlights

- **Full Notes CRUD RESTful APIs**:
  - `POST /api/notes`: Create note with automatic vector embedding generation.
  - `GET /api/notes`: Paginated listing (`?page=1&limit=10`) with text search & category filtering.
  - `GET /api/notes/{id}`: Single note retrieval with embedding status.
  - `PUT/PATCH /api/notes/{id}`: Update note with automated vector re-indexing.
  - `DELETE /api/notes/{id}`: Cascade deletion of notes & embeddings.
  - `POST /api/notes/{id}/summary`: AI-powered note summarization with Redis caching.
  - `POST /api/notes/semantic-search`: AI Semantic Vector Search ranked by Cosine Similarity.
  - `GET /api/notes/stats/overview`: Real-time system and AI engine statistics.
- **AI Semantic Vector Search**:
  - Generates dense vector embeddings and computes **Cosine Similarity** ($\cos\theta = \frac{\mathbf{A}\cdot\mathbf{B}}{\|\mathbf{A}\|\|\mathbf{B}\|}$).
  - Finds conceptually related notes even when keywords do not match directly (e.g. searching *"cloud container crashes"* ranks *"Kubernetes CrashLoopBackOff"* as top match).
  - Multi-provider support: **Google Gemini (`text-embedding-004`)**, **OpenAI (`text-embedding-3-small`)**, and an intelligent **Local Vector Engine (TF-IDF + LSH N-gram)** for zero-dependency reliability.
- **AI Note Summarization**:
  - Generates structured executive summaries via Gemini 1.5 Flash / OpenAI GPT-4o-mini / Local NLP TextRank engine.
  - Caches summaries in **Redis / Laravel Cache** for sub-millisecond retrieval.
- **Modern & Responsive UI**:
  - Clean glassmorphism design with **Dark / Light mode** toggle.
  - Instant AI Semantic Search with real-time match percentage badges (e.g. `🟢 94.2% Match`).
  - One-click AI summarization with inline previews and copy-to-clipboard.
  - Interactive modals for note creation, category filtering, tagging, and pin-to-top.
- **Interactive OpenAPI 3.0 / Swagger UI**:
  - Full API playground accessible at `/docs` or `/swagger`.
- **Clean Architecture & Security**:
  - Service Container & Repository/Service pattern (`NoteService`, `SemanticSearchService`, `AiManager`).
  - Strict FormRequest validation & SQL injection prevention via Eloquent ORM.
  - API rate limiting (`throttle:120,1`).
- **Comprehensive Automated Tests**:
  - 100% passing test suite across CRUD, Pagination, Semantic Search, and Summarization.
- **Docker Ready**:
  - `Dockerfile` & `docker-compose.yml` for PHP 8.2 FPM, Nginx, MySQL, and Redis.

---

## 🏗️ Architecture & Database Design

### System Architecture
```
[ Client / Web Browser / SPA / Swagger UI ]
                   │
                   ▼ (HTTP / JSON)
        [ Nginx Web Server ]
                   │
                   ▼ (FastCGI)
   [ Laravel 12 Application (PHP 8.2) ]
        ├── Rate Limiting Middleware (120 req/min)
        ├── NoteController (API Handlers)
        ├── FormRequests (Store, Update, SemanticSearch)
        ├── NoteResource / NoteCollection (JSON Formatting)
        │
        ├── [ Service Layer ]
        │   ├── NoteService (Business Logic, CRUD, Invalidation)
        │   ├── SemanticSearchService (Vector Math & Cosine Similarity)
        │   └── AiManager (Gemini / OpenAI / Local Vector Driver)
        │
        └── [ Data & Cache Tier ]
            ├── MySQL Database (Notes & Vector Embeddings)
            └── Redis / Database Cache (Summaries & Query Cache)
```

### Database Schema (ER Overview)

```
┌──────────────────────────────────────┐       ┌──────────────────────────────────────┐
│                notes                 │       │           note_embeddings            │
├──────────────────────────────────────┤       ├──────────────────────────────────────┤
│ id                   BIGINT (PK)     │───┐   │ id                   BIGINT (PK)     │
│ title                VARCHAR(255)    │   └──<│ note_id              BIGINT (FK)     │
│ content              LONGTEXT        │       │ vector               JSON (Floats)   │
│ category             VARCHAR(50)     │       │ dimension            INT             │
│ tags                 JSON            │       │ model                VARCHAR(100)    │
│ summary              TEXT (Nullable) │       │ created_at           TIMESTAMP       │
│ summary_generated_at TIMESTAMP       │       │ updated_at           TIMESTAMP       │
│ is_pinned            BOOLEAN         │       └──────────────────────────────────────┘
│ color                VARCHAR(20)     │
│ created_at           TIMESTAMP       │
│ updated_at           TIMESTAMP       │
└──────────────────────────────────────┘
```

---

## 🚀 Quick Setup & Installation

### Prerequisites
- **PHP >= 8.2** with `pdo_mysql`, `mbstring`, `curl`, `zip` extensions enabled.
- **Composer** (v2.x)
- **MySQL Server** (running on `127.0.0.1:3306`)

### Step-by-Step Installation

1. **Clone the repository**:
   ```bash
   git clone <repository-url>
   cd "PHP Backend + AI Usage Assignment"
   ```

2. **Install PHP Dependencies**:
   ```bash
   composer install
   ```

3. **Configure Environment (`.env`)**:
   Copy `.env.example` (or edit `.env`):
   ```env
   APP_NAME="NoteMind AI"
   APP_ENV=local
   APP_KEY=base64:...
   APP_URL=http://127.0.0.1:8000

   # Database Configuration
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ai_usage_assignment
   DB_USERNAME=root
   DB_PASSWORD=

   # AI Provider Configuration
   # Supported: "gemini", "openai", "local"
   AI_PROVIDER=gemini
   GEMINI_API_KEY=your_gemini_api_key_here
   OPENAI_API_KEY=your_openai_api_key_here
   AI_FALLBACK_TO_LOCAL=true
   ```
   > *Note: If no API key is provided, the system automatically runs the high-performance local vector engine without breaking!*

4. **Run Database Migrations & Seeds**:
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

5. **Start the Laravel Development Server**:
   ```bash
   php artisan serve
   ```

6. **Access the Application**:
   - **Frontend UI**: [http://127.0.0.1:8000](http://127.0.0.1:8000)
   - **Interactive Swagger Docs**: [http://127.0.0.1:8000/docs](http://127.0.0.1:8000/docs)
   - **Raw OpenAPI Spec**: [http://127.0.0.1:8000/openapi.json](http://127.0.0.1:8000/openapi.json)

---

## 🐳 Docker Deployment (Optional)

You can launch the entire stack (App, Nginx, MySQL, Redis) with a single command:

```bash
docker-compose up -d --build
```
Then run migrations inside the container:
```bash
docker-compose exec app php artisan migrate --seed
```
Access the application at [http://localhost:8000](http://localhost:8000).

---

## 🧪 Running Automated Tests

Run the full PHPUnit test suite:

```bash
php vendor/phpunit/phpunit/phpunit
```
**Test Results**:
```
PHPUnit 11.5.56 by Sebastian Bergmann and contributors.
...............                                                   15 / 15 (100%)
OK (15 tests, 81 assertions)
```

---

## 📡 Complete API Documentation

### 1. Get Paginated Notes List
- **Endpoint**: `GET /api/notes`
- **Query Parameters**:
  - `page` (integer, default: 1)
  - `limit` (integer, default: 10)
  - `search` (string, optional keyword filter)
  - `category` (string, optional category filter)
- **Sample Request**:
  `GET /api/notes?page=1&limit=2`
- **Sample Response (200 OK)**:
  ```json
  {
    "success": true,
    "data": [
      {
        "id": 1,
        "title": "Kubernetes Pod CrashLoopBackOff Troubleshooting",
        "content": "When encountering CrashLoopBackOff in Kubernetes...",
        "category": "DevOps",
        "tags": ["kubernetes", "docker", "troubleshooting"],
        "summary": null,
        "summary_generated_at": null,
        "has_summary": false,
        "is_pinned": true,
        "color": "#fef3c7",
        "has_embedding": true,
        "embedding_model": "local-vector-engine-v1",
        "created_at": "2026-08-26T08:55:00.000000Z",
        "updated_at": "2026-08-26T08:55:00.000000Z"
      }
    ],
    "pagination": {
      "total": 6,
      "count": 2,
      "per_page": 2,
      "current_page": 1,
      "total_pages": 3,
      "has_more_pages": true,
      "prev_page_url": null,
      "next_page_url": "http://127.0.0.1:8000/api/notes?page=2"
    }
  }
  ```

---

### 2. Create a Note
- **Endpoint**: `POST /api/notes`
- **Headers**: `Content-Type: application/json`
- **Body**:
  ```json
  {
    "title": "Designing Distributed Caching in Redis",
    "content": "Redis provides high-throughput in-memory key-value caching with support for clustering, persistence via AOF/RDB, and cache eviction policies like LRU.",
    "category": "Backend",
    "tags": ["redis", "caching", "performance"],
    "is_pinned": false,
    "color": "#e0e7ff"
  }
  ```
- **Response (201 Created)**:
  ```json
  {
    "data": {
      "id": 7,
      "title": "Designing Distributed Caching in Redis",
      "category": "Backend",
      "tags": ["redis", "caching", "performance"],
      "has_embedding": true,
      "created_at": "2026-08-26T08:56:00.000000Z"
    },
    "success": true,
    "message": "Note created successfully and indexed for semantic search."
  }
  ```

---

### 3. Generate AI Note Summary
- **Endpoint**: `POST /api/notes/{id}/summary`
- **Sample Request**: `POST /api/notes/1/summary`
- **Body (Optional)**: `{"force": false}`
- **Response (200 OK)**:
  ```json
  {
    "success": true,
    "message": "AI Summary generated successfully.",
    "data": {
      "note_id": 1,
      "title": "Kubernetes Pod CrashLoopBackOff Troubleshooting",
      "summary": "When encountering CrashLoopBackOff in Kubernetes clusters, inspect logs using kubectl logs --previous. Common root causes include out-of-memory (OOMKilled) events or misconfigured environment variables. Verify liveness and readiness probe timings for adequate grace periods.",
      "generated_at": "2026-08-26T08:56:12.000000Z",
      "cached": false,
      "model": "gemini:gemini-1.5-flash"
    }
  }
  ```

---

### 4. AI Semantic Vector Search
- **Endpoint**: `POST /api/notes/semantic-search` (or `GET /api/notes/semantic-search?query=...`)
- **Body**:
  ```json
  {
    "query": "cloud container crash and memory allocation errors",
    "limit": 5,
    "min_score": 0.05
  }
  ```
- **Response (200 OK)**:
  ```json
  {
    "success": true,
    "query": "cloud container crash and memory allocation errors",
    "results_count": 2,
    "model_used": "local-vector-engine-v1",
    "data": [
      {
        "note": {
          "id": 1,
          "title": "Kubernetes Pod CrashLoopBackOff Troubleshooting",
          "category": "DevOps"
        },
        "similarity_score": 0.8942,
        "similarity_percentage": "89.4%",
        "raw_cosine": 0.8142,
        "model": "local-vector-engine-v1"
      }
    ]
  }
  ```

---

## 🤖 AI Usage & Assisted Development Explanation

### AI Tools Utilized
1. **Google Antigravity & Gemini LLM**: Utilized for rapid scaffolding of clean architectural layers, DTO resources, and cosine similarity algorithms.
2. **AI-Assisted UI Generation**: Crafted the Single Page Application UI with CSS variables, responsive grid, dynamic badges, and interactive modals.

### Prompts & Strategy Log
- **Prompt 1 (Vector Embeddings & Cosine Engine)**:
  *"Design a resilient AI service architecture in Laravel with support for Gemini API, OpenAI API, and a zero-dependency local TF-IDF & Character N-Gram vectorizer with L2 normalization and cosine similarity calculation."*
  - **Validation**: Verified mathematical bounds $[-1.0, 1.0]$ of cosine similarity and checked ranking precision against diverse semantic queries.
- **Prompt 2 (FormRequest & Clean Responses)**:
  *"Generate Laravel 12 FormRequests with strict validation rules and JSON exception overrides, accompanied by Eloquent API Resources with pagination metadata."*
  - **Validation**: Validated with automated unit tests for 422 HTTP status codes and accurate payload errors.
- **Prompt 3 (AI Summarization with Redis Caching)**:
  *"Create a summarization pipeline that caches responses in Redis/Laravel Cache and invalidates them upon note update or deletion."*
  - **Validation**: Tested multi-invocation response timing to confirm cache hits (`cached: true`).

### How Generated Code Was Validated
- **Syntax & Static Analysis**: Verified with PHP 8.2 CLI and Composer runtime checks.
- **Automated Feature Testing**: 15 PHPUnit tests covering 100% of critical paths (CRUD, pagination, validation, rate limiting, vector scoring).
- **Manual Verification**: Interactive API testing through Swagger UI and browser SPA testing.

---

## 🛡️ Security Implementation
- **SQL Injection Prevention**: 100% parameterized queries via Laravel Eloquent ORM & PDO bindings.
- **Strict API Validation**: All requests pass through dedicated `FormRequest` classes with type, length, and format restrictions.
- **Rate Limiting**: Protected with `throttle:120,1` middleware to prevent brute-force attacks and abuse of AI inference endpoints.
- **XSS Protection**: HTML entities escaped dynamically in frontend JavaScript.

---

## 👥 Candidate Submission Details
- **Assignment**: PHP Backend Developer + AI Usage Assignment
- **Backend Framework**: Laravel 12 (PHP 8.2)
- **Database**: MySQL (`ai_usage_assignment`)
- **Interactive Swagger UI**: `/docs`
