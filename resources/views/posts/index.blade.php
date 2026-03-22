<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Posts</title>
    
    <!-- Fonts: Instrument Sans -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

    <style>
        :root {
            --bg-color: #FDFDFC;
            --text-main: #1b1b18;
            --text-muted: #706f6c;
            --accent: #f53003;
            --white: #ffffff;
            --success: #10b981;
            --border: #E3E3E0;
            --bg-tab: #f3f4f6;
        }

        body {
            font-family: 'Instrument Sans', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            margin: 0;
            padding: 40px 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .page-title {
            font-size: 1.75rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.02em;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }

        .btn-primary {
            background-color: var(--text-main);
            color: var(--white);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .btn-primary:hover {
            background-color: var(--accent);
            transform: translateY(-1px);
        }

        /* --- Tab Navigation --- */
        .tabs-container {
            margin-bottom: 32px;
            display: flex;
            gap: 8px;
            overflow-x: auto;
            padding-bottom: 4px;
            -webkit-overflow-scrolling: touch;
        }

        .tab-link {
            display: inline-flex;
            align-items: center;
            padding: 8px 20px;
            border-radius: 99px;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-muted);
            text-decoration: none;
            background-color: transparent;
            border: 1px solid transparent;
            transition: all 0.2s ease;
            white-space: nowrap;
            cursor: pointer;
        }

        .tab-link:hover {
            background-color: var(--bg-tab);
            color: var(--text-main);
        }

        /* Active State for Tab */
        .tab-link.active {
            background-color: var(--text-main);
            color: var(--white);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        /* Count Badge inside Tab */
        .tab-count {
            background-color: rgba(255,255,255,0.2);
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 0.75rem;
            margin-left: 8px;
        }
        .tab-link:not(.active) .tab-count {
            background-color: #e5e7eb;
            color: #4b5563;
        }

        /* Post List Grid */
        .post-list {
            display: grid;
            gap: 20px;
        }

        /* Individual Card */
        .post-card {
            background: var(--white);
            border-radius: 12px;
            padding: 24px;
            border: 1px solid var(--border);
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            display: flex;
            flex-direction: column;
        }

        .post-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
            border-color: #d1d1cd;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
        }

        .post-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin: 0;
            color: var(--text-main);
            line-height: 1.3;
        }

        .status-badge {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 4px 8px;
            border-radius: 99px;
            white-space: nowrap;
            margin-left: 12px;
        }

        .status-published { background-color: #ecfdf5; color: var(--success); }
        .status-draft { background-color: #f3f4f6; color: var(--text-muted); }
        .status-archived { background-color: #fff1f2; color: #be123c; }

        .post-description {
            color: var(--text-muted);
            line-height: 1.6;
            margin: 0 0 20px 0;
            flex-grow: 1;
        }

        .post-meta {
            font-size: 0.8rem;
            color: #9ca3af;
            margin-bottom: 20px;
            padding-top: 15px;
            border-top: 1px solid var(--border);
        }

        .card-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: auto;
        }

        .btn-sm {
            padding: 8px 16px;
            font-size: 0.875rem;
            border-radius: 6px;
        }

        .btn-edit {
            background-color: white;
            border: 1px solid var(--border);
            color: var(--text-main);
            text-decoration: none;
        }

        .btn-edit:hover {
            border-color: var(--text-main);
            background-color: #f9f9f9;
        }

        .btn-delete {
            background-color: #fee2e2;
            color: #ef4444;
        }

        .btn-delete:hover {
            background-color: #fecaca;
        }

        form { display: inline; }

        /* Empty State styling */
        .empty-state {
            text-align: center; 
            padding: 60px; 
            color: var(--text-muted); 
            background: white; 
            border-radius: 12px;
            display: none; /* Hidden by default for JS toggle */
        }

        @media (max-width: 600px) {
            .page-header { flex-direction: column; align-items: flex-start; gap: 15px; }
            .card-header { flex-direction: column; gap: 8px; }
            .status-badge { margin-left: 0; align-self: flex-start; }
        }
    </style>
</head>


<body>

    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <h1 class="page-title">Posts</h1>
            <a href="{{ route('posts.create') }}" class="btn btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:8px;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                Create Post
            </a>
        </div>

        <!-- Tabs with Data Attributes for JS -->
        <div class="tabs-container">
            <a href="javascript:void(0)" 
               class="tab-link active" 
               data-filter="all">
                All Posts
            </a>

            <a href="javascript:void(0)" 
               class="tab-link" 
               data-filter="published">
                Published
            </a>

            <a href="javascript:void(0)" 
               class="tab-link" 
               data-filter="draft">
                Drafts
            </a>
            
            <a href="javascript:void(0)" 
               class="tab-link" 
               data-filter="archived">
                Archived
            </a>
        </div>


        <!-- Posts List -->
        <div class="post-list">
            @forelse ($posts as $post)
                <!-- Card with data-status attribute -->
                <div class="post-card" data-status="{{ $post->status ?? 'draft' }}">
                    
                    <div class="card-header">
                        <h3 class="post-title">{{ $post->title }}</h3>
                        
                        @if($post->status ?? false)
                            <span class="status-badge {{ $post->status === 'published' ? 'status-published' : ($post->status === 'archived' ? 'status-archived' : 'status-draft') }}">
                                {{ $post->status }} 
                            </span>
                        @endif
                    </div>

                    <p class="post-description">
                        {{ Str::limit($post->description, 150) }}
                    </p>

                    @if($post->created_at ?? false)
                        <div class="post-meta">
                            Created: {{ $post->created_at->format('M d, Y') }}
                        </div>
                    @endif

                    <div class="card-actions">
                        <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-sm btn-edit">
                            Edit
                        </a>

                        <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this post?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-delete">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <!-- This handles the case where the DATABASE is empty -->
                <div class="empty-state" style="display:block;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#d1d5db" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom:16px;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                    <p style="font-size: 1.1rem; margin: 0;">No posts found.</p>
                    <a href="{{ route('posts.create') }}" style="color:var(--accent); text-decoration:none; font-weight:600; margin-top:10px; display:inline-block;">Create your first post</a>
                </div>
            @endforelse
        </div>

        <!-- Dynamic Empty State for Filtering (Hidden by default) -->
        <div id="filter-empty-message" class="empty-state">
            <p style="font-size: 1.1rem; margin: 0;">No posts found in this category.</p>
        </div>

    </div>


    <!-- JavaScript for Tab Functionality -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tabs = document.querySelectorAll('.tab-link');
            const cards = document.querySelectorAll('.post-card');
            const filterEmptyMessage = document.getElementById('filter-empty-message');
            const originalEmptyState = document.querySelector('.empty-state:not(#filter-empty-message)');

            tabs.forEach(tab => {
                tab.addEventListener('click', (e) => {
                    e.preventDefault();

                    // 1. Remove active class from all tabs
                    tabs.forEach(t => t.classList.remove('active'));
                    
                    // 2. Add active class to clicked tab
                    tab.classList.add('active');

                    // 3. Get the filter value
                    const filter = tab.getAttribute('data-filter');
                    let visibleCount = 0;

                    // 4. Loop through cards and toggle visibility
                    cards.forEach(card => {
                        const status = card.getAttribute('data-status');
                        
                        // Show if 'all' or if status matches
                        if (filter === 'all' || status === filter) {
                            card.style.display = 'flex';
                            visibleCount++;
                        } else {
                            card.style.display = 'none';
                        }
                    });


                    // If there are cards hidden via JS, hide the original "No posts in DB" message
                    if (originalEmptyState) {
                        originalEmptyState.style.display = 'none';
                    }


                    // Show the "Filter empty" message only if we filtered and found 0 results
                    if (visibleCount === 0) {
                        filterEmptyMessage.style.display = 'block';
                    } else {
                        filterEmptyMessage.style.display = 'none';
                    }
                });
            });
        });
    </script>
</body>
</html>