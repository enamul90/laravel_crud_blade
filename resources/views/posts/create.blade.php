<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Post</title>
    
    <!-- Fonts: Instrument Sans -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

    <style>
        :root {
            --bg-color: #FDFDFC;
            --text-main: #1b1b18;
            --text-muted: #706f6c;
            --accent: #f53003;
            --accent-hover: #d12a00;
            --input-bg: #F4F4F2;
            --input-border: #E3E3E0;
            --white: #ffffff;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        }

        body {
            font-family: 'Instrument Sans', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 500px;
        }

        /* Header Area */
        .page-header {
            display: flex;
            align-items: center;
            margin-bottom: 24px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            transition: color 0.2s;
            margin-right: auto;
        }

        .back-link:hover {
            color: var(--accent);
        }

        .back-link svg {
            width: 18px;
            height: 18px;
            margin-right: 6px;
        }

        .page-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin: 0;
            margin-right: auto; /* Keeps back link on left, title center/left */
            margin-left: 10px;
        }

        /* Form Card */
        .card {
            background: var(--white);
            border-radius: 16px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.01);
            padding: 32px;
            border: 1px solid rgba(0,0,0,0.03);
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 8px;
        }

        input[type="text"],
        input[type="date"],
        select,
        textarea {
            width: 100%;
            padding: 12px 16px;
            font-family: inherit;
            font-size: 0.95rem;
            background-color: var(--input-bg);
            border: 1px solid transparent;
            border-radius: 8px;
            color: var(--text-main);
            transition: all 0.2s ease;
            appearance: none; /* Removes default browser styling for cleaner look */
        }

        textarea {
            resize: vertical;
            min-height: 120px;
            line-height: 1.5;
        }

        /* Custom Arrow for Select */
        .select-wrapper {
            position: relative;
        }
        .select-wrapper::after {
            content: '';
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            width: 8px;
            height: 8px;
            border-right: 2px solid var(--text-muted);
            border-bottom: 2px solid var(--text-muted);
            transform: translateY(-70%) rotate(45deg);
            pointer-events: none;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            background-color: var(--white);
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(245, 48, 3, 0.1);
        }

        /* Actions */
        .form-actions {
            margin-top: 32px;
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }

        .btn {
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-secondary {
            background-color: transparent;
            color: var(--text-muted);
        }
        
        .btn-secondary:hover {
            background-color: #f0f0ef;
            color: var(--text-main);
        }

        .btn-primary {
            background-color: var(--text-main);
            color: var(--white);
        }

        .btn-primary:hover {
            background-color: var(--accent);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(245, 48, 3, 0.2);
        }

        /* Mobile specific */
        @media (max-width: 480px) {
            .card {
                padding: 24px 20px;
            }
            .page-title {
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <!-- Header with Back Button -->
        <div class="page-header">
            <a href="{{ route('posts.index') }}" class="back-link">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back
            </a>
            <h2 class="page-title">Create New Post</h2>
        </div>

        <!-- Form Card -->
        <div class="card">
            <form method="POST" action="{{ route('posts.store') }}">
                @csrf

                <!-- Title -->
                <div class="form-group">
                    <label for="title">Title</label>
                    <input type="text" 
                           name="title" 
                           id="title" 
                           placeholder="Enter post title" 
                           required
                           value="{{ old('title') }}">
                    @error('title')
                        <p style="color: var(--accent); font-size: 0.8rem; margin-top: 4px;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea name="description" 
                              id="description" 
                              placeholder="Write something amazing..."
                              required>{{ old('description') }}</textarea>
                    @error('description')
                        <p style="color: var(--accent); font-size: 0.8rem; margin-top: 4px;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status (New Field) -->
                <div class="form-group">
                    <label for="status">Status</label>
                    <div class="select-wrapper">
                        <select name="status" id="status">
                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published</option>
                            <option value="archived" {{ old('status') == 'archived' ? 'selected' : '' }}>Archived</option>
                        </select>
                    </div>
                </div>


                <!-- Action Buttons -->
                <div class="form-actions">
                    <button type="button" onclick="history.back()" class="btn btn-secondary">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Save Post
                    </button>
                </div>

            </form>
        </div>
    </div>

</body>
</html>
