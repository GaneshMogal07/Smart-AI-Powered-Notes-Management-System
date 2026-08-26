<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NoteMind AI - AI-Powered Notes & Semantic Search</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        :root {
            --bg-primary: #0b0f19;
            --bg-secondary: #111827;
            --bg-card: #1f2937;
            --bg-input: #1e293b;
            --text-main: #f3f4f6;
            --text-muted: #9ca3af;
            --border-color: #374151;
            --accent-primary: #6366f1;
            --accent-primary-hover: #4f46e5;
            --accent-ai: #a855f7;
            --accent-ai-glow: rgba(168, 85, 247, 0.25);
            --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.5), 0 8px 10px -6px rgba(0, 0, 0, 0.5);
            --badge-bg: rgba(99, 102, 241, 0.15);
            --badge-text: #818cf8;
        }

        html.light {
            --bg-primary: #f8fafc;
            --bg-secondary: #ffffff;
            --bg-card: #ffffff;
            --bg-input: #f1f5f9;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --accent-primary: #4f46e5;
            --accent-primary-hover: #4338ca;
            --accent-ai: #9333ea;
            --accent-ai-glow: rgba(147, 51, 234, 0.15);
            --card-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.06), 0 4px 6px -4px rgba(0, 0, 0, 0.05);
            --badge-bg: #e0e7ff;
            --badge-text: #4338ca;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-main);
            min-height: 100vh;
            line-height: 1.5;
        }

        /* Glassmorphism Header */
        header {
            position: sticky;
            top: 0;
            z-index: 40;
            background: rgba(17, 24, 39, 0.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-color);
            padding: 0.85rem 1.5rem;
        }
        html.light header {
            background: rgba(255, 255, 255, 0.85);
        }

        .header-container {
            max-width: 1300px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: var(--text-main);
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, #6366f1, #a855f7);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 1.25rem;
            box-shadow: 0 4px 12px var(--accent-ai-glow);
        }

        .brand-title {
            font-family: 'Outfit', sans-serif;
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            background: linear-gradient(90deg, #6366f1, #a855f7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            font-weight: 600;
            padding: 0.55rem 1.15rem;
            border-radius: 8px;
            border: 1px solid transparent;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.15s ease-in-out;
        }

        .btn-primary {
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }
        .btn-primary:hover {
            opacity: 0.95;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: var(--bg-card);
            color: var(--text-main);
            border-color: var(--border-color);
        }
        .btn-secondary:hover {
            border-color: var(--accent-primary);
        }

        .btn-ai {
            background: linear-gradient(135deg, #9333ea, #6366f1);
            color: #ffffff;
            box-shadow: 0 4px 12px var(--accent-ai-glow);
        }
        .btn-ai:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px var(--accent-ai-glow);
        }

        .btn-icon {
            width: 38px;
            height: 38px;
            padding: 0;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--bg-card);
            color: var(--text-main);
            border: 1px solid var(--border-color);
            cursor: pointer;
        }
        .btn-icon:hover {
            border-color: var(--accent-primary);
            color: var(--accent-primary);
        }

        /* Hero & Search Section */
        .main-container {
            max-width: 1300px;
            margin: 0 auto;
            padding: 1.5rem 1.5rem 4rem;
        }

        .stats-bar {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .stat-card {
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            box-shadow: var(--card-shadow);
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: var(--badge-bg);
            color: var(--badge-text);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .stat-val {
            font-family: 'Outfit', sans-serif;
            font-size: 1.35rem;
            font-weight: 700;
        }

        .stat-lbl {
            font-size: 0.75rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* Search Box */
        .search-container {
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 1.25rem;
            margin-bottom: 1.75rem;
            box-shadow: var(--card-shadow);
        }

        .search-mode-tabs {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .mode-tab {
            padding: 0.4rem 0.9rem;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            border: 1px solid transparent;
            background: transparent;
            color: var(--text-muted);
        }
        .mode-tab.active {
            background: var(--accent-ai-glow);
            color: var(--accent-ai);
            border-color: rgba(168, 85, 247, 0.4);
        }

        .search-input-wrapper {
            position: relative;
            display: flex;
            gap: 0.75rem;
        }

        .search-input-box {
            position: relative;
            flex: 1;
        }

        .search-input-box i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
        }

        .search-input {
            width: 100%;
            padding: 0.85rem 1rem 0.85rem 2.75rem;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            background: var(--bg-input);
            color: var(--text-main);
            font-size: 0.95rem;
            outline: none;
            transition: all 0.2s ease;
        }
        .search-input:focus {
            border-color: var(--accent-ai);
            box-shadow: 0 0 0 3px var(--accent-ai-glow);
        }

        /* Category Filter Pills */
        .category-filters {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            overflow-x: auto;
            padding-bottom: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .cat-pill {
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            border: 1px solid var(--border-color);
            background: var(--bg-secondary);
            color: var(--text-muted);
            cursor: pointer;
            white-space: nowrap;
        }
        .cat-pill:hover, .cat-pill.active {
            background: var(--badge-bg);
            color: var(--badge-text);
            border-color: var(--badge-text);
        }

        /* Note Cards Grid */
        .notes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 1.25rem;
        }

        .note-card {
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: var(--card-shadow);
            position: relative;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .note-card:hover {
            transform: translateY(-3px);
            border-color: rgba(99, 102, 241, 0.4);
            box-shadow: 0 15px 30px -10px rgba(0, 0, 0, 0.4);
        }

        .note-card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
        }

        .note-category-badge {
            font-size: 0.7rem;
            font-weight: 700;
            padding: 0.25rem 0.6rem;
            border-radius: 6px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            background: var(--badge-bg);
            color: var(--badge-text);
        }

        .similarity-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 0.25rem 0.6rem;
            border-radius: 6px;
            background: rgba(16, 185, 129, 0.15);
            color: #10b981;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .note-title {
            font-family: 'Outfit', sans-serif;
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 0.5rem;
            line-height: 1.35;
        }

        .note-content {
            font-size: 0.9rem;
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 1rem;
            display: -webkit-box;
            -webkit-line-clamp: 4;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .note-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.35rem;
            margin-bottom: 1rem;
        }

        .tag-chip {
            font-size: 0.75rem;
            color: var(--text-muted);
            background: var(--bg-primary);
            padding: 0.15rem 0.5rem;
            border-radius: 4px;
            border: 1px solid var(--border-color);
        }

        /* AI Summary Box inside Card */
        .summary-box {
            background: linear-gradient(135deg, rgba(147, 51, 234, 0.08), rgba(99, 102, 241, 0.08));
            border: 1px solid rgba(168, 85, 247, 0.25);
            border-radius: 10px;
            padding: 0.85rem;
            margin-bottom: 1rem;
            font-size: 0.825rem;
            position: relative;
        }

        .summary-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.4rem;
            color: var(--accent-ai);
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .summary-text {
            color: var(--text-main);
            line-height: 1.5;
        }

        .note-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-top: 1px solid var(--border-color);
            padding-top: 0.85rem;
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .card-actions {
            display: flex;
            gap: 0.35rem;
        }

        .action-btn {
            background: transparent;
            border: none;
            color: var(--text-muted);
            width: 32px;
            height: 32px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s;
        }
        .action-btn:hover {
            background: var(--bg-input);
            color: var(--text-main);
        }
        .action-btn.delete:hover {
            color: #ef4444;
            background: rgba(239, 68, 68, 0.1);
        }

        /* Pagination Bar */
        .pagination-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 2rem;
            padding: 1rem 0;
            border-top: 1px solid var(--border-color);
            flex-wrap: wrap;
            gap: 1rem;
        }

        .page-btn {
            padding: 0.4rem 0.8rem;
            border-radius: 6px;
            border: 1px solid var(--border-color);
            background: var(--bg-secondary);
            color: var(--text-main);
            font-size: 0.85rem;
            cursor: pointer;
        }
        .page-btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }
        .page-btn.active {
            background: var(--accent-primary);
            color: #ffffff;
            border-color: var(--accent-primary);
        }

        /* Modal */
        .modal-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(6px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 50;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s ease;
        }
        .modal-backdrop.show {
            opacity: 1;
            pointer-events: auto;
        }

        .modal-content {
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            padding: 1.75rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6);
            transform: scale(0.95);
            transition: transform 0.2s ease;
        }
        .modal-backdrop.show .modal-content {
            transform: scale(1);
        }

        .form-group {
            margin-bottom: 1.25rem;
        }
        .form-label {
            display: block;
            font-size: 0.825rem;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 0.4rem;
        }
        .form-input, .form-textarea, .form-select {
            width: 100%;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            background: var(--bg-input);
            color: var(--text-main);
            font-size: 0.9rem;
            outline: none;
        }
        .form-input:focus, .form-textarea:focus, .form-select:focus {
            border-color: var(--accent-primary);
        }

        /* Toast notifications */
        .toast-container {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            z-index: 100;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .toast {
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            color: var(--text-main);
            padding: 0.85rem 1.25rem;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.875rem;
            font-weight: 500;
            animation: slideIn 0.3s ease forwards;
        }
        .toast.success { border-left: 4px solid #10b981; }
        .toast.error { border-left: 4px solid #ef4444; }
        .toast.info { border-left: 4px solid #6366f1; }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }

        /* Spinning AI Icon */
        .spin {
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

    <!-- Header -->
    <header>
        <div class="header-container">
            <a href="/" class="brand">
                <div class="brand-icon">
                    <i class="fa-solid fa-brain"></i>
                </div>
                <div>
                    <div class="brand-title">NoteMind AI</div>
                </div>
            </a>

            <div class="header-actions">
                <a href="/docs" target="_blank" class="btn btn-secondary">
                    <i class="fa-solid fa-book"></i> API Docs (Swagger)
                </a>
                <button class="btn btn-primary" onclick="openCreateModal()">
                    <i class="fa-solid fa-plus"></i> New Note
                </button>
                <button class="btn-icon" onclick="toggleTheme()" title="Toggle Dark/Light Mode">
                    <i class="fa-solid fa-moon" id="theme-icon"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <div class="main-container">

        <!-- Stats Strip -->
        <div class="stats-bar">
            <div class="stat-card">
                <div class="stat-icon"><i class="fa-solid fa-note-sticky"></i></div>
                <div>
                    <div class="stat-val" id="stat-total-notes">0</div>
                    <div class="stat-lbl">Total Notes</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(168, 85, 247, 0.15); color: #a855f7;"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
                <div>
                    <div class="stat-val" id="stat-summaries">0</div>
                    <div class="stat-lbl">AI Summaries</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(16, 185, 129, 0.15); color: #10b981;"><i class="fa-solid fa-microchip"></i></div>
                <div>
                    <div class="stat-val" id="stat-ai-model" style="font-size: 1rem; word-break: break-all;">Active</div>
                    <div class="stat-lbl">AI Engine / Vectors</div>
                </div>
            </div>
        </div>

        <!-- Search Box -->
        <div class="search-container">
            <div class="search-mode-tabs">
                <button class="mode-tab active" id="tab-semantic" onclick="setSearchMode('semantic')">
                    <i class="fa-solid fa-sparkles"></i> AI Semantic Vector Search
                </button>
                <button class="mode-tab" id="tab-standard" onclick="setSearchMode('standard')">
                    <i class="fa-solid fa-magnifying-glass"></i> Standard Keyword Filter
                </button>
            </div>

            <div class="search-input-wrapper">
                <div class="search-input-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="search-input" class="search-input" 
                        placeholder="Ask or search semantically (e.g. 'how to fix container crash' or 'vector math')..."
                        onkeydown="if(event.key==='Enter') triggerSearch()"
                    >
                </div>
                <button class="btn btn-ai" onclick="triggerSearch()">
                    <i class="fa-solid fa-brain"></i> <span id="search-btn-text">AI Search</span>
                </button>
                <button class="btn btn-secondary" onclick="clearSearch()" title="Clear">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div id="search-feedback" style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.5rem; display: none;"></div>
        </div>

        <!-- Category Filters -->
        <div class="category-filters" id="category-filters">
            <button class="cat-pill active" onclick="selectCategory('all')">All Categories</button>
            <button class="cat-pill" onclick="selectCategory('DevOps')">DevOps</button>
            <button class="cat-pill" onclick="selectCategory('Backend')">Backend</button>
            <button class="cat-pill" onclick="selectCategory('AI & ML')">AI & ML</button>
            <button class="cat-pill" onclick="selectCategory('Architecture')">Architecture</button>
            <button class="cat-pill" onclick="selectCategory('Productivity')">Productivity</button>
            <button class="cat-pill" onclick="selectCategory('General')">General</button>
        </div>

        <!-- Notes Grid -->
        <div class="notes-grid" id="notes-grid">
            <!-- Rendered dynamically -->
        </div>

        <!-- Loading State -->
        <div id="loading-spinner" style="text-align: center; padding: 3rem; display: none;">
            <i class="fa-solid fa-circle-notch fa-spin" style="font-size: 2rem; color: var(--accent-primary);"></i>
            <p style="margin-top: 0.75rem; color: var(--text-muted);">Loading notes and embeddings...</p>
        </div>

        <!-- Empty State -->
        <div id="empty-state" style="text-align: center; padding: 4rem 1rem; display: none;">
            <i class="fa-regular fa-folder-open" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem;"></i>
            <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 0.5rem;">No notes found</h3>
            <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Create a note or adjust your search criteria.</p>
            <button class="btn btn-primary" onclick="openCreateModal()"><i class="fa-solid fa-plus"></i> Create Note</button>
        </div>

        <!-- Pagination Bar -->
        <div class="pagination-container" id="pagination-bar" style="display: none;">
            <div style="font-size: 0.85rem; color: var(--text-muted);" id="pagination-info">
                Showing notes
            </div>
            <div style="display: flex; gap: 0.5rem;" id="pagination-buttons">
                <!-- Page buttons -->
            </div>
        </div>

    </div>

    <!-- Note Modal (Create / Edit) -->
    <div class="modal-backdrop" id="note-modal">
        <div class="modal-content">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
                <h2 style="font-family: 'Outfit', sans-serif; font-size: 1.35rem;" id="modal-title">Create New Note</h2>
                <button class="btn-icon" onclick="closeNoteModal()"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form id="note-form" onsubmit="saveNote(event)">
                <input type="hidden" id="note-id">
                <div class="form-group">
                    <label class="form-label">Note Title *</label>
                    <input type="text" id="form-title" class="form-input" placeholder="Enter concise note title" required>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">Category</label>
                        <select id="form-category" class="form-select">
                            <option value="General">General</option>
                            <option value="DevOps">DevOps</option>
                            <option value="Backend">Backend</option>
                            <option value="AI & ML">AI & ML</option>
                            <option value="Architecture">Architecture</option>
                            <option value="Productivity">Productivity</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tags (comma separated)</label>
                        <input type="text" id="form-tags" class="form-input" placeholder="php, laravel, ai">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Content *</label>
                    <textarea id="form-content" class="form-textarea" rows="6" placeholder="Write note content in detail..." required></textarea>
                </div>
                <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem;">
                    <input type="checkbox" id="form-pinned" style="width: 18px; height: 18px; accent-color: var(--accent-primary);">
                    <label for="form-pinned" style="font-size: 0.875rem; font-weight: 500; cursor: pointer;">Pin this note to the top</label>
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.5rem;">
                    <button type="button" class="btn btn-secondary" onclick="closeNoteModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="save-note-btn">
                        <i class="fa-solid fa-check"></i> Save Note
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- AI Summary Modal -->
    <div class="modal-backdrop" id="summary-modal">
        <div class="modal-content" style="max-width: 650px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <span style="color: var(--accent-ai); font-size: 1.25rem;"><i class="fa-solid fa-wand-magic-sparkles"></i></span>
                    <h2 style="font-family: 'Outfit', sans-serif; font-size: 1.25rem;" id="summary-modal-title">AI Summary</h2>
                </div>
                <button class="btn-icon" onclick="closeSummaryModal()"><i class="fa-solid fa-xmark"></i></button>
            </div>
            
            <div id="summary-modal-body" style="line-height: 1.6; font-size: 0.95rem; color: var(--text-main); margin-bottom: 1.5rem; background: var(--bg-input); padding: 1.25rem; border-radius: 10px; border: 1px solid var(--border-color);">
                Loading summary...
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span id="summary-meta" style="font-size: 0.75rem; color: var(--text-muted);"></span>
                <div style="display: flex; gap: 0.5rem;">
                    <button class="btn btn-secondary" onclick="copySummaryText()"><i class="fa-regular fa-copy"></i> Copy</button>
                    <button class="btn btn-ai" id="regenerate-summary-btn" onclick="forceRegenerateSummary()"><i class="fa-solid fa-rotate-right"></i> Regenerate</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notifications Container -->
    <div class="toast-container" id="toast-container"></div>

    <!-- Application Script -->
    <script>
        // State
        let currentPage = 1;
        let currentLimit = 9;
        let currentCategory = 'all';
        let searchMode = 'semantic'; // 'semantic' or 'standard'
        let currentQuery = '';
        let activeSummaryNoteId = null;

        // Init
        document.addEventListener('DOMContentLoaded', () => {
            initTheme();
            fetchStats();
            fetchNotes();
        });

        // Theme Toggle
        function initTheme() {
            const savedTheme = localStorage.getItem('theme') || 'dark';
            document.documentElement.className = savedTheme;
            updateThemeIcon(savedTheme);
        }

        function toggleTheme() {
            const isDark = document.documentElement.classList.contains('dark');
            const newTheme = isDark ? 'light' : 'dark';
            document.documentElement.className = newTheme;
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        }

        function updateThemeIcon(theme) {
            const icon = document.getElementById('theme-icon');
            if (theme === 'dark') {
                icon.className = 'fa-solid fa-sun';
            } else {
                icon.className = 'fa-solid fa-moon';
            }
        }

        // Search Mode
        function setSearchMode(mode) {
            searchMode = mode;
            document.getElementById('tab-semantic').className = mode === 'semantic' ? 'mode-tab active' : 'mode-tab';
            document.getElementById('tab-standard').className = mode === 'standard' ? 'mode-tab active' : 'mode-tab';
            document.getElementById('search-btn-text').innerText = mode === 'semantic' ? 'AI Search' : 'Filter';
            
            const input = document.getElementById('search-input');
            input.placeholder = mode === 'semantic' 
                ? "Ask or search semantically (e.g. 'how to fix container crash' or 'vector math')..."
                : "Type keywords to filter notes...";
        }

        // Fetch Stats
        async function fetchStats() {
            try {
                const res = await fetch('/api/notes/stats/overview');
                const data = await res.json();
                if (data.success) {
                    document.getElementById('stat-total-notes').innerText = data.data.total_notes;
                    document.getElementById('stat-summaries').innerText = data.data.notes_with_summary;
                    document.getElementById('stat-ai-model').innerText = data.data.active_model;
                }
            } catch (err) {
                console.error('Failed to load stats:', err);
            }
        }

        // Fetch Notes
        async function fetchNotes(page = 1) {
            currentPage = page;
            const grid = document.getElementById('notes-grid');
            const spinner = document.getElementById('loading-spinner');
            const emptyState = document.getElementById('empty-state');
            const paginationBar = document.getElementById('pagination-bar');

            grid.innerHTML = '';
            spinner.style.display = 'block';
            emptyState.style.display = 'none';
            paginationBar.style.display = 'none';

            try {
                let url = `/api/notes?page=${currentPage}&limit=${currentLimit}`;
                if (currentCategory && currentCategory !== 'all') {
                    url += `&category=${encodeURIComponent(currentCategory)}`;
                }
                if (searchMode === 'standard' && currentQuery) {
                    url += `&search=${encodeURIComponent(currentQuery)}`;
                }

                const res = await fetch(url);
                const data = await res.json();
                spinner.style.display = 'none';

                if (data.success && data.data.length > 0) {
                    renderNotes(data.data);
                    renderPagination(data.pagination);
                } else {
                    emptyState.style.display = 'block';
                }
            } catch (err) {
                spinner.style.display = 'none';
                showToast('Failed to load notes.', 'error');
            }
        }

        // Search Trigger
        async function triggerSearch() {
            const query = document.getElementById('search-input').value.trim();
            currentQuery = query;

            if (!query) {
                document.getElementById('search-feedback').style.display = 'none';
                return fetchNotes(1);
            }

            if (searchMode === 'standard') {
                return fetchNotes(1);
            }

            // Semantic AI Search
            const grid = document.getElementById('notes-grid');
            const spinner = document.getElementById('loading-spinner');
            const emptyState = document.getElementById('empty-state');
            const paginationBar = document.getElementById('pagination-bar');
            const feedback = document.getElementById('search-feedback');

            grid.innerHTML = '';
            spinner.style.display = 'block';
            emptyState.style.display = 'none';
            paginationBar.style.display = 'none';
            feedback.style.display = 'block';
            feedback.innerHTML = `<i class="fa-solid fa-circle-notch fa-spin"></i> Embedding query and computing vector cosine similarity...`;

            try {
                const res = await fetch('/api/notes/semantic-search', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        query: query,
                        limit: 12,
                        category: currentCategory !== 'all' ? currentCategory : null
                    })
                });

                const data = await res.json();
                spinner.style.display = 'none';

                if (data.success && data.data.length > 0) {
                    feedback.innerHTML = `✨ Found <strong>${data.results_count}</strong> semantic matches ranked by vector cosine similarity (Model: ${data.model_used})`;
                    renderSemanticNotes(data.data);
                } else {
                    feedback.innerHTML = `No matching notes found for "${query}".`;
                    emptyState.style.display = 'block';
                }
            } catch (err) {
                spinner.style.display = 'none';
                showToast('Semantic search failed: ' + err.message, 'error');
            }
        }

        function clearSearch() {
            document.getElementById('search-input').value = '';
            currentQuery = '';
            document.getElementById('search-feedback').style.display = 'none';
            fetchNotes(1);
        }

        // Category Filter Selection
        function selectCategory(cat) {
            currentCategory = cat;
            const pills = document.querySelectorAll('.cat-pill');
            pills.forEach(p => {
                if (p.innerText.toLowerCase() === cat.toLowerCase() || (cat === 'all' && p.innerText.includes('All'))) {
                    p.className = 'cat-pill active';
                } else {
                    p.className = 'cat-pill';
                }
            });

            if (currentQuery && searchMode === 'semantic') {
                triggerSearch();
            } else {
                fetchNotes(1);
            }
        }

        // Render Standard Notes
        function renderNotes(notes) {
            const grid = document.getElementById('notes-grid');
            grid.innerHTML = notes.map(note => createNoteCardHtml(note)).join('');
        }

        // Render Semantic Search Ranked Notes
        function renderSemanticNotes(results) {
            const grid = document.getElementById('notes-grid');
            grid.innerHTML = results.map(item => createNoteCardHtml(item.note, item.similarity_percentage, item.similarity_score)).join('');
        }

        // Generate Card HTML
        function createNoteCardHtml(note, similarityPercentage = null, similarityScore = null) {
            const tagsHtml = (note.tags && Array.isArray(note.tags))
                ? note.tags.map(t => `<span class="tag-chip">#${escapeHtml(t)}</span>`).join('')
                : '';

            const summarySection = note.summary ? `
                <div class="summary-box">
                    <div class="summary-header">
                        <span><i class="fa-solid fa-wand-magic-sparkles"></i> AI Summary</span>
                        <button class="action-btn" style="width:20px;height:20px;" onclick="showFullSummary(${note.id})" title="Expand"><i class="fa-solid fa-up-right-and-down-left-from-center" style="font-size:0.7rem;"></i></button>
                    </div>
                    <div class="summary-text">${escapeHtml(note.summary)}</div>
                </div>
            ` : '';

            const similarityBadge = similarityPercentage ? `
                <span class="similarity-badge" title="Raw Cosine Score: ${similarityScore}">
                    <i class="fa-solid fa-circle-check"></i> ${similarityPercentage} Match
                </span>
            ` : '';

            const pinBadge = note.is_pinned ? `<i class="fa-solid fa-thumbtack" style="color: #eab308; font-size: 0.85rem;" title="Pinned"></i>` : '';

            return `
                <div class="note-card" id="note-card-${note.id}">
                    <div>
                        <div class="note-card-header">
                            <div style="display:flex; align-items:center; gap: 0.5rem;">
                                <span class="note-category-badge">${escapeHtml(note.category || 'General')}</span>
                                ${pinBadge}
                            </div>
                            ${similarityBadge}
                        </div>
                        <h3 class="note-title">${escapeHtml(note.title)}</h3>
                        <p class="note-content">${escapeHtml(note.content)}</p>
                        ${summarySection}
                        ${tagsHtml ? `<div class="note-tags">${tagsHtml}</div>` : ''}
                    </div>

                    <div class="note-card-footer">
                        <span>${formatDate(note.created_at)}</span>
                        <div class="card-actions">
                            <button class="btn btn-secondary" style="padding: 0.35rem 0.65rem; font-size: 0.75rem;" onclick="generateAiSummary(${note.id}, event)" title="Generate AI Summary">
                                <i class="fa-solid fa-wand-magic-sparkles"></i> Summarize
                            </button>
                            <button class="action-btn" onclick="openEditModal(${note.id})" title="Edit Note"><i class="fa-solid fa-pen-to-square"></i></button>
                            <button class="action-btn delete" onclick="deleteNote(${note.id})" title="Delete Note"><i class="fa-solid fa-trash"></i></button>
                        </div>
                    </div>
                </div>
            `;
        }

        // Render Pagination
        function renderPagination(meta) {
            const paginationBar = document.getElementById('pagination-bar');
            const info = document.getElementById('pagination-info');
            const buttons = document.getElementById('pagination-buttons');

            if (!meta || meta.total_pages <= 1) {
                paginationBar.style.display = 'none';
                return;
            }

            paginationBar.style.display = 'flex';
            info.innerText = `Showing page ${meta.current_page} of ${meta.total_pages} (${meta.total} total notes)`;

            let btnHtml = `
                <button class="page-btn" ${meta.current_page === 1 ? 'disabled' : ''} onclick="fetchNotes(${meta.current_page - 1})">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
            `;

            for (let i = 1; i <= meta.total_pages; i++) {
                btnHtml += `
                    <button class="page-btn ${meta.current_page === i ? 'active' : ''}" onclick="fetchNotes(${i})">${i}</button>
                `;
            }

            btnHtml += `
                <button class="page-btn" ${!meta.has_more_pages ? 'disabled' : ''} onclick="fetchNotes(${meta.current_page + 1})">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            `;

            buttons.innerHTML = btnHtml;
        }

        // AI Summary Trigger
        async function generateAiSummary(noteId, event) {
            const btn = event.currentTarget;
            const originalHtml = btn.innerHTML;
            btn.innerHTML = `<i class="fa-solid fa-circle-notch spin"></i> AI Thinking...`;
            btn.disabled = true;

            try {
                const res = await fetch(`/api/notes/${noteId}/summary`, { method: 'POST' });
                const data = await res.json();
                btn.innerHTML = originalHtml;
                btn.disabled = false;

                if (data.success) {
                    showToast('AI Summary generated successfully!', 'success');
                    fetchStats();
                    fetchNotes(currentPage);
                    showFullSummaryModal(data.data);
                } else {
                    showToast(data.message || 'Failed to generate summary', 'error');
                }
            } catch (err) {
                btn.innerHTML = originalHtml;
                btn.disabled = false;
                showToast('AI Summarization failed: ' + err.message, 'error');
            }
        }

        // Show Full Summary Modal
        async function showFullSummary(noteId) {
            activeSummaryNoteId = noteId;
            const modal = document.getElementById('summary-modal');
            const body = document.getElementById('summary-modal-body');
            const title = document.getElementById('summary-modal-title');
            const meta = document.getElementById('summary-meta');

            modal.classList.add('show');
            body.innerHTML = `<i class="fa-solid fa-circle-notch fa-spin"></i> Loading summary...`;

            try {
                const res = await fetch(`/api/notes/${noteId}`);
                const data = await res.json();
                if (data.success) {
                    title.innerText = `Summary: ${data.data.title}`;
                    body.innerText = data.data.summary || 'No summary generated yet.';
                    meta.innerText = `Model: ${data.data.embedding_model || 'AI Engine'} • Generated: ${formatDate(data.data.summary_generated_at)}`;
                }
            } catch (err) {
                body.innerText = 'Failed to load summary.';
            }
        }

        function showFullSummaryModal(summaryData) {
            activeSummaryNoteId = summaryData.note_id;
            const modal = document.getElementById('summary-modal');
            const body = document.getElementById('summary-modal-body');
            const title = document.getElementById('summary-modal-title');
            const meta = document.getElementById('summary-meta');

            title.innerText = `Summary: ${summaryData.title}`;
            body.innerText = summaryData.summary;
            meta.innerText = `Model: ${summaryData.model} • ${summaryData.cached ? '⚡ Cached from Redis' : '✨ Freshly Generated'}`;
            modal.classList.add('show');
        }

        function closeSummaryModal() {
            document.getElementById('summary-modal').classList.remove('show');
        }

        function copySummaryText() {
            const text = document.getElementById('summary-modal-body').innerText;
            navigator.clipboard.writeText(text);
            showToast('Summary copied to clipboard!', 'info');
        }

        async function forceRegenerateSummary() {
            if (!activeSummaryNoteId) return;
            const btn = document.getElementById('regenerate-summary-btn');
            btn.innerHTML = `<i class="fa-solid fa-circle-notch spin"></i> Regenerating...`;
            btn.disabled = true;

            try {
                const res = await fetch(`/api/notes/${activeSummaryNoteId}/summary`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ force: true })
                });
                const data = await res.json();
                btn.innerHTML = `<i class="fa-solid fa-rotate-right"></i> Regenerate`;
                btn.disabled = false;

                if (data.success) {
                    showToast('Fresh AI Summary generated!', 'success');
                    showFullSummaryModal(data.data);
                    fetchNotes(currentPage);
                }
            } catch (err) {
                btn.innerHTML = `<i class="fa-solid fa-rotate-right"></i> Regenerate`;
                btn.disabled = false;
                showToast('Failed to regenerate summary', 'error');
            }
        }

        // Create / Edit Modal
        function openCreateModal() {
            document.getElementById('modal-title').innerText = 'Create New Note';
            document.getElementById('note-id').value = '';
            document.getElementById('form-title').value = '';
            document.getElementById('form-category').value = 'General';
            document.getElementById('form-tags').value = '';
            document.getElementById('form-content').value = '';
            document.getElementById('form-pinned').checked = false;
            document.getElementById('note-modal').classList.add('show');
        }

        async function openEditModal(noteId) {
            try {
                const res = await fetch(`/api/notes/${noteId}`);
                const data = await res.json();
                if (data.success) {
                    const note = data.data;
                    document.getElementById('modal-title').innerText = 'Edit Note';
                    document.getElementById('note-id').value = note.id;
                    document.getElementById('form-title').value = note.title;
                    document.getElementById('form-category').value = note.category || 'General';
                    document.getElementById('form-tags').value = (note.tags || []).join(', ');
                    document.getElementById('form-content').value = note.content;
                    document.getElementById('form-pinned').checked = note.is_pinned;
                    document.getElementById('note-modal').classList.add('show');
                }
            } catch (err) {
                showToast('Could not fetch note details', 'error');
            }
        }

        function closeNoteModal() {
            document.getElementById('note-modal').classList.remove('show');
        }

        // Save Note
        async function saveNote(event) {
            event.preventDefault();
            const id = document.getElementById('note-id').value;
            const title = document.getElementById('form-title').value.trim();
            const category = document.getElementById('form-category').value;
            const tagsStr = document.getElementById('form-tags').value.trim();
            const content = document.getElementById('form-content').value.trim();
            const isPinned = document.getElementById('form-pinned').checked;

            const tags = tagsStr ? tagsStr.split(',').map(t => t.trim()).filter(t => t.length > 0) : [];

            const payload = {
                title: title,
                category: category,
                tags: tags,
                content: content,
                is_pinned: isPinned
            };

            const btn = document.getElementById('save-note-btn');
            btn.disabled = true;
            btn.innerHTML = `<i class="fa-solid fa-circle-notch spin"></i> Saving & Indexing...`;

            try {
                const url = id ? `/api/notes/${id}` : '/api/notes';
                const method = id ? 'PUT' : 'POST';

                const res = await fetch(url, {
                    method: method,
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });

                const data = await res.json();
                btn.disabled = false;
                btn.innerHTML = `<i class="fa-solid fa-check"></i> Save Note`;

                if (data.success) {
                    closeNoteModal();
                    showToast(id ? 'Note updated & vector re-indexed!' : 'Note created & indexed for AI search!', 'success');
                    fetchStats();
                    fetchNotes(currentPage);
                } else {
                    const errMsg = data.errors ? Object.values(data.errors).flat().join(' ') : data.message;
                    showToast(errMsg || 'Failed to save note', 'error');
                }
            } catch (err) {
                btn.disabled = false;
                btn.innerHTML = `<i class="fa-solid fa-check"></i> Save Note`;
                showToast('An error occurred: ' + err.message, 'error');
            }
        }

        // Delete Note
        async function deleteNote(noteId) {
            if (!confirm('Are you sure you want to delete this note?')) return;

            try {
                const res = await fetch(`/api/notes/${noteId}`, { method: 'DELETE' });
                const data = await res.json();
                if (data.success) {
                    showToast('Note deleted successfully', 'success');
                    fetchStats();
                    fetchNotes(currentPage);
                } else {
                    showToast(data.message || 'Failed to delete note', 'error');
                }
            } catch (err) {
                showToast('Delete failed: ' + err.message, 'error');
            }
        }

        // Toast Helper
        function showToast(message, type = 'info') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            
            const icon = type === 'success' ? 'fa-check' : (type === 'error' ? 'fa-triangle-exclamation' : 'fa-info');
            toast.innerHTML = `<i class="fa-solid ${icon}"></i> <span>${escapeHtml(message)}</span>`;
            
            container.appendChild(toast);
            setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 300);
            }, 3500);
        }

        // Helpers
        function escapeHtml(text) {
            if (!text) return '';
            const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
            return text.toString().replace(/[&<>"']/g, m => map[m]);
        }

        function formatDate(dateStr) {
            if (!dateStr) return '';
            const d = new Date(dateStr);
            return d.toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' });
        }
    </script>
</body>
</html>
