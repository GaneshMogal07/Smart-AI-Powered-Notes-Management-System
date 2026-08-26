# 🤖 AI Usage Explanation & Assisted Development Report

## 1. Overview of AI Integration
In this assignment, Artificial Intelligence was utilized both **within the application's runtime features** and **during the engineering lifecycle**:

| AI Area | Purpose | Technology / Engine Used |
| :--- | :--- | :--- |
| **Semantic Search** | Conceptual Vector Search & Cosine Similarity | Gemini `text-embedding-004` / OpenAI `text-embedding-3-small` / Local Normalized TF-IDF Vectorizer |
| **Note Summarization** | Executive AI Summary Generation & Redis Caching | Gemini `gemini-1.5-flash` / OpenAI `gpt-4o-mini` / Extractive TextRank NLP |
| **Code Scaffolding** | Architecture, DTOs, FormRequests, Migrations | Antigravity AI & LLM Assisted Development |
| **UI Design** | Responsive, Glassmorphic Single-Page Application | AI-Assisted CSS & UI Component Generation |

---

## 2. Prompts Log & Iteration Process

### Prompt 1: Multi-Provider Vector Search Architecture
- **Prompt Given**:
  > *"Create a decoupled AI service architecture in Laravel 12 that implements an interface `AiServiceInterface` with methods `generateEmbedding` and `generateSummary`. Implement Google Gemini and OpenAI drivers, along with a deterministic zero-dependency local vector engine using L2 normalization so that the system works reliably even without external API credentials."*
- **Outcome**: Created [`AiManager.php`](file:///c:/Users/GaneshMogal/OneDrive%20-%20TH%20SYSTEMS%20PVT.%20LTD/Desktop/PHP%20Backend%20+%20AI%20Usage%20Assignment/app/Services/Ai/AiManager.php), [`GeminiAiService.php`](file:///c:/Users/GaneshMogal/OneDrive%20-%20TH%20SYSTEMS%20PVT.%20LTD/Desktop/PHP%20Backend%20+%20AI%20Usage%20Assignment/app/Services/Ai/GeminiAiService.php), [`OpenAiService.php`](file:///c:/Users/GaneshMogal/OneDrive%20-%20TH%20SYSTEMS%20PVT.%20LTD/Desktop/PHP%20Backend%20+%20AI%20Usage%20Assignment/app/Services/Ai/OpenAiService.php), and [`LocalEmbeddingService.php`](file:///c:/Users/GaneshMogal/OneDrive%20-%20TH%20SYSTEMS%20PVT.%20LTD/Desktop/PHP%20Backend%20+%20AI%20Usage%20Assignment/app/Services/Ai/LocalEmbeddingService.php).

### Prompt 2: Cosine Similarity Scoring Engine
- **Prompt Given**:
  > *"Write a high-performance PHP cosine similarity calculator that handles differing vector dimensions gracefully, clamps results between [-1.0, 1.0], and integrates query vector comparison across all stored database embeddings with rank sorting."*
- **Outcome**: Implemented in [`SemanticSearchService.php`](file:///c:/Users/GaneshMogal/OneDrive%20-%20TH%20SYSTEMS%20PVT.%20LTD/Desktop/PHP%20Backend%20+%20AI%20Usage%20Assignment/app/Services/SemanticSearchService.php).

### Prompt 3: AI-Generated Frontend UI
- **Prompt Given**:
  > *"Generate a modern, responsive Single Page Application UI in Blade with Dark/Light theme switching, an instant AI Semantic Search bar with match percentage badges, inline AI summarization with modal previews, and full CRUD modal controls."*
- **Outcome**: Created [`app.blade.php`](file:///c:/Users/GaneshMogal/OneDrive%20-%20TH%20SYSTEMS%20PVT.%20LTD/Desktop/PHP%20Backend%20+%20AI%20Usage%20Assignment/resources/views/app.blade.php).

---

## 3. How AI-Generated Code Was Validated
1. **Automated Unit & Feature Testing**:
   - 15 PHPUnit tests were written and executed to verify that every route, model, and service behaves as expected.
   - Tested HTTP status codes: `200 OK`, `201 Created`, `404 Not Found`, `422 Unprocessable Entity`.
2. **Mathematical Verification**:
   - Verified that Cosine Similarity calculations strictly adhere to the mathematical formula:
     $$\cos(\theta) = \frac{\mathbf{A} \cdot \mathbf{B}}{\|\mathbf{A}\| \|\mathbf{B}\|}$$
   - Tested with identical vectors (yields score $1.0$) and orthogonal vectors (yields score $0.0$).
3. **Manual Live Verification**:
   - Tested note creation, AI summarization, semantic search queries (e.g. *"container crash"* -> *"Kubernetes CrashLoopBackOff"*), and Swagger UI documentation.
