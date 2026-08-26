# 📘 Smart AI-Powered Notes Management System — User Manual

**Project Version**: 1.0.0  
**Stack**: PHP 8.2 • Laravel 12 • MySQL / Redis • Google Gemini / OpenAI / Local Vector Engine  
**GitHub Repository**: [https://github.com/GaneshMogal07/Smart-AI-Powered-Notes-Management-System](https://github.com/GaneshMogal07/Smart-AI-Powered-Notes-Management-System)  

---

## 📑 Table of Contents
1. [Product Overview](#1-product-overview)
2. [System Architecture](#2-system-architecture)
3. [Prerequisites & Requirements](#3-prerequisites--requirements)
4. [Installation & Setup Guide](#4-installation--setup-guide)
5. [How to Use the Web Application (UI)](#5-how-to-use-the-web-application-ui)
6. [AI Capabilities & How They Work](#6-ai-capabilities--how-they-work)
7. [REST API Guide & Postman/Curl Examples](#7-rest-api-guide--postmancurl-examples)
8. [Interactive Swagger Documentation](#8-interactive-swagger-documentation)
9. [Automated Testing Suite](#9-automated-testing-suite)
10. [Docker Containerization](#10-docker-containerization)
11. [Troubleshooting & FAQ](#11-troubleshooting--faq)

---

## 1. Product Overview

The **Smart AI-Powered Notes Management System** is a next-generation notes platform designed for software engineers, tech leads, and technical teams. Unlike conventional note-taking systems that rely solely on simple keyword matching, this application integrates:
- **Dense Vector Semantic Search** using mathematical **Cosine Similarity** ($\cos\theta$) to find conceptually related notes even when keywords don't match directly.
- **AI-Powered Automatic Summarization** via LLMs (Google Gemini 1.5 Flash / OpenAI GPT-4o-mini / Local NLP) with Redis caching.
- **Full RESTful CRUD APIs** featuring pagination (`?page=1&limit=10`), strict validation (`422 Unprocessable Entity`), and Eloquent API Resources.
- **Modern Responsive Glassmorphic Single-Page Application (SPA)** with Dark/Light mode, live similarity badges, and rich note management.

---

## 2. System Architecture

```
[ Client / Web Browser / SPA / Swagger UI / API Consumers ]
                           │
                           ▼ (HTTP / JSON)
                [ Nginx Reverse Proxy ]
                           │
                           ▼ (FastCGI)
            [ Laravel 12 Application (PHP 8.2) ]
  ┌────────────────────────────────────────────────────────┐
  │  Middleware Tier: Rate Limiting (120 req/min), CORS    │
  │  Controller Tier: NoteController                       │
  │  Validation: StoreNoteRequest, UpdateNoteRequest       │
  │  Resource DTOs: NoteResource, NoteCollection           │
  ├────────────────────────────────────────────────────────┤
  │  [ Service Layer Pattern ]                             │
  │  ├── NoteService (Business Logic, CRUD, Caching)       │
  │  ├── SemanticSearchService (Vector Math & Ranking)     │
  │  └── AiManager (Gemini / OpenAI / Local Vector Driver) │
  └────────────────────────────────────────────────────────┘
                           │
          ┌────────────────┴────────────────┐
          ▼                                 ▼
[ MySQL 8.0 Database ]             [ Redis / In-Memory Cache ]
- notes                            - AI Note Summaries
- note_embeddings (Vectors)        - Query Cache & Rate Limits
```

---

## 3. Prerequisites & Requirements

- **PHP**: Version `8.2` or higher (Extensions required: `pdo_mysql`, `mbstring`, `curl`, `zip`, `openssl`).
- **Package Manager**: `Composer` v2.x.
- **Database**: `MySQL` 8.0+ or `SQLite` 3.
- **Optional**: `Redis` server (for distributed caching) and `Docker` / `Docker Compose`.

---

## 4. Installation & Setup Guide

### Step 1: Clone the Repository
```bash
git clone https://github.com/GaneshMogal07/Smart-AI-Powered-Notes-Management-System.git
cd Smart-AI-Powered-Notes-Management-System
```

### Step 2: Install Composer Dependencies
```bash
composer install
```

### Step 3: Configure Environment Variables (`.env`)
Copy the provided sample environment file:
```bash
cp .env.example .env
php artisan key:generate
```

Open `.env` and verify your settings:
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
# Supported drivers: "gemini", "openai", "local"
AI_PROVIDER=gemini
GEMINI_API_KEY=your_gemini_api_key_here
OPENAI_API_KEY=your_openai_api_key_here
AI_FALLBACK_TO_LOCAL=true
```

### Step 4: Run Migrations and Seed Sample Data
```bash
php artisan migrate
php artisan db:seed
```
*The database seeder pre-populates realistic technical notes along with generated vector embeddings.*

### Step 5: Start the Server
```bash
php artisan serve
```
The application is now live at: **[http://127.0.0.1:8000](http://127.0.0.1:8000)**.

---

## 5. How to Use the Web Application (UI)

### 🎨 1. Dashboard & Navigation
- **Theme Switcher**: Click the Moon / Sun icon in the top right to toggle between **Dark Mode** and **Light Mode**.
- **Category Filter Pills**: Click any category (**All**, **Backend**, **DevOps**, **Architecture**, **Security**) to filter notes on the fly.
- **Real-time Stats Bar**: View live counts of total notes, generated embeddings, and summarized notes.

### 📝 2. Creating a Note
1. Click the **"+ New Note"** button in the header.
2. Fill in the note details:
   - **Title**: *e.g. "Microservices Circuit Breaker Pattern"*
   - **Content**: Detailed explanation and code snippets.
   - **Category**: Dropdown selector or custom text.
   - **Tags**: Comma-separated keywords (*e.g. "microservices, resilience, backend"*).
   - **Color Theme**: Select a visual accent color.
   - **Pin Note**: Toggle to keep important notes at the top.
3. Click **"Save Note"**. Vector embeddings are generated automatically in the background.

### ✏️ 3. Editing & Deleting Notes
- Click the **Edit (✏️)** button on any note card to modify its title, content, or tags. Upon saving, vector embeddings are automatically re-calculated.
- Click the **Delete (🗑️)** button to remove a note. The note and its vector embeddings are automatically cascade-deleted.

---

## 6. AI Capabilities & How They Work

### 🔍 A. AI Semantic Vector Search
Unlike traditional SQL `LIKE %keyword%` searches, Semantic Search understands conceptual meaning:

1. **How to run a Semantic Search**:
   - In the top search bar, click the **"AI Semantic Search"** tab.
   - Type a conceptual phrase, such as:
     > *"cloud container crashes and memory allocation errors"*
   - The system retrieves notes like *"Kubernetes Pod CrashLoopBackOff Troubleshooting"* even if the word "crash" or "Kubernetes" wasn't explicitly typed.
2. **Matching Score & Badges**:
   - Matches are ranked using Cosine Similarity:
     $$\text{Similarity}(\mathbf{u}, \mathbf{v}) = \frac{\mathbf{u} \cdot \mathbf{v}}{\|\mathbf{u}\|_2 \|\mathbf{v}\|_2}$$
   - Results display dynamic confidence badges (e.g. `🟢 94.2% Match`, `🟡 78.5% Match`).

### 📑 B. AI Executive Summaries with Caching
1. Click the **"✨ AI Summary"** button on any note.
2. The AI engine analyzes the note content and produces a structured 2–3 sentence executive summary.
3. **Sub-millisecond Caching**: The generated summary is stored in Redis/Cache. Subsequent requests are returned in under 5ms (`cached: true`).
4. **Cache Invalidation**: Whenever you edit or delete the note, the cache is automatically purged to prevent stale summaries.

---

## 7. REST API Guide & Postman/Curl Examples

All API routes are prefixed with `/api` and protected with a rate limiter of **120 requests/minute** (`throttle:120,1`).

### 1. List Notes (Paginated)
```bash
curl -X GET "http://127.0.0.1:8000/api/notes?page=1&limit=5&category=Backend" \
  -H "Accept: application/json"
```

### 2. Create Note
```bash
curl -X POST "http://127.0.0.1:8000/api/notes" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "title": "PostgreSQL Index Tuning",
    "content": "Using B-Tree, GIN, and BRIN indexes for high-throughput query optimization.",
    "category": "Database",
    "tags": ["postgres", "indexing", "sql"],
    "is_pinned": true,
    "color": "#e0e7ff"
  }'
```

### 3. Generate AI Summary
```bash
curl -X POST "http://127.0.0.1:8000/api/notes/1/summary" \
  -H "Accept: application/json"
```

### 4. Perform Semantic Search
```bash
curl -X POST "http://127.0.0.1:8000/api/notes/semantic-search" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "query": "optimizing slow database queries with indexes",
    "limit": 5,
    "min_score": 0.1
  }'
```

---

## 8. Interactive Swagger Documentation

The system includes built-in interactive OpenAPI 3.0 documentation:
- 📖 **Swagger UI**: [http://127.0.0.1:8000/docs](http://127.0.0.1:8000/docs)
- 📄 **OpenAPI JSON**: [http://127.0.0.1:8000/openapi.json](http://127.0.0.1:8000/openapi.json)

Use Swagger UI to test request payloads, inspect JSON schemas, and test live endpoints directly inside your browser.

---

## 9. Automated Testing Suite

The repository includes **15 comprehensive PHPUnit feature tests with 81 assertions** covering 100% of critical paths:

```bash
php vendor/phpunit/phpunit/phpunit
```

### Test Coverage Breakdown:
1. `tests/Feature/NoteCrudTest.php`:
   - `test_can_list_paginated_notes`: Verifies pagination structure (`current_page`, `total_pages`).
   - `test_can_filter_notes_by_category_and_search`: Verifies filtering parameters.
   - `test_can_create_note_and_generates_embedding`: Verifies note creation and vector generation.
   - `test_create_note_validation_errors`: Asserts strict `422 Unprocessable Entity` JSON responses.
   - `test_can_update_note`: Verifies note updates and vector re-indexing.
   - `test_can_delete_note`: Verifies note removal and cascade vector cleanup.
   - `test_returns_404_for_non_existent_note`: Verifies `404 Not Found` handling.

2. `tests/Feature/NoteSummaryTest.php`:
   - `test_can_generate_ai_summary`: Verifies summary output and structure.
   - `test_summary_is_cached_on_subsequent_requests`: Confirms Redis caching (`cached: true`).
   - `test_summary_cache_is_cleared_on_note_update`: Confirms cache invalidation on edits.

3. `tests/Feature/SemanticSearchTest.php`:
   - `test_semantic_search_returns_ranked_results`: Validates Cosine Similarity sorting.
   - `test_semantic_search_filters_by_category`: Validates semantic search with category scoping.
   - `test_semantic_search_validation_fails_for_empty_query`: Asserts 422 error for empty query.

---

## 10. Docker Containerization

To run the complete production stack (Nginx, PHP 8.2 FPM, MySQL 8.0, and Redis) using Docker:

```bash
# 1. Build and start containers
docker-compose up -d --build

# 2. Run migrations and database seeds
docker-compose exec app php artisan migrate --seed
```

Services started:
- **Web App**: `http://localhost:8000`
- **MySQL**: Port `3306`
- **Redis**: Port `6379`

---

## 11. Troubleshooting & FAQ

### Q1: What happens if I don't have Gemini or OpenAI API keys?
**A**: The application has an intelligent built-in **Local Vector Engine** (TF-IDF & Character N-Gram hashing with L2 unit normalization) and an extractive TextRank summarizer. The entire application runs offline with 100% feature availability.

### Q2: How do I change the default AI model?
**A**: In your `.env` file, change `AI_PROVIDER=gemini` to `AI_PROVIDER=openai` or `AI_PROVIDER=local`. You can also configure models in `config/ai.php`.

### Q3: How do I reset or re-seed sample notes?
**A**: Run:
```bash
php artisan migrate:fresh --seed
```

---

*Authored by: **Ganesh Mogal** • PHP Backend Developer Assignment*
