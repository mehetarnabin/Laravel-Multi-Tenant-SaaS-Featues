<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Multi-Tenant Project Manager SaaS</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --primary-glow: rgba(99, 102, 241, 0.4);
            --bg: #0f172a;
            --glass: rgba(30, 41, 59, 0.7);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg);
            background-image:
                radial-gradient(circle at 0% 0%, rgba(99, 102, 241, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 100% 100%, rgba(236, 72, 153, 0.1) 0%, transparent 50%);
            color: #f8fafc;
            min-height: 100vh;
            margin: 0;
            padding: 2rem;
            display: flex;
            justify-content: center;
        }

        .container {
            width: 100%;
            max-width: 1000px;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #818cf8 0%, #c084fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.02em;
        }

        .user-badge {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            padding: 0.5rem 1rem;
            border-radius: 99px;
            font-size: 0.875rem;
            backdrop-filter: blur(8px);
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .card {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            padding: 2rem;
            border-radius: 1.5rem;
            backdrop-filter: blur(12px);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #6366f1, #a855f7);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3), 0 0 20px var(--primary-glow);
            border-color: rgba(255, 255, 255, 0.2);
        }

        .card:hover::before {
            opacity: 1;
        }

        .card h3 {
            margin: 0 0 1rem 0;
            font-size: 1.25rem;
            font-weight: 600;
        }

        .card p {
            color: #94a3b8;
            font-size: 0.9375rem;
            line-height: 1.5;
            margin-bottom: 1.5rem;
        }

        .btn-view {
            display: inline-flex;
            align-items: center;
            color: #818cf8;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.875rem;
            gap: 0.5rem;
        }

        .btn-view:hover {
            color: #a5b4fc;
        }

        .empty-state {
            text-align: center;
            padding: 4rem;
            background: var(--glass);
            border: 1px dashed var(--glass-border);
            border-radius: 1.5rem;
            color: #94a3b8;
        }
    </style>
</head>

<body>
    <div class="container">
        <header>
            <div class="logo">Multi-Tenant Project Manager SaaS</div>
            <div class="user-badge">
                @if(auth()->check())
                {{ auth()->user()->company->name ?? 'No Company' }} | <strong>{{ auth()->user()->name }}</strong>
                @else
                Guest Mode
                @endif
            </div>
        </header>

        <main>
            <h1 style="font-size: 2.5rem; margin-bottom: 2rem;">Projects</h1>

            @if($projects->count() > 0)
            <!-- New Project Section -->
            <div style="margin-bottom: 3rem; background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 20px; padding: 2rem;">
                <h2 style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#60a5fa" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                    Launch New Project
                </h2>
                <form action="{{ route('projects.store') }}" method="POST" style="display: flex; gap: 1rem; align-items: flex-end;">
                    @csrf
                    <div style="flex: 1;">
                        <label style="display: block; color: #94a3b8; font-size: 0.875rem; margin-bottom: 0.5rem;">Project Name</label>
                        <input type="text" name="name" required placeholder="e.g. Q3 Marketing Blitz"
                            style="width: 100%; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 12px; padding: 0.75rem 1rem; color: white; outline: none;">
                    </div>
                    <button type="submit" class="btn-view" style="padding: 0.875rem 2rem;">Create Project</button>
                </form>
            </div>

            <div class="grid">
                @foreach($projects as $project)
                <div class="card">
                    <h3>{{ $project->name }}</h3>
                    <p>Everything you need for this project is managed here. Strict data isolation ensures Company A's data stays with Company A.</p>
                    <a href="{{ route('projects.show', $project->id) }}" class="btn-view">Manage Project &rarr;</a>
                </div>
                @endforeach
            </div>
            @else
            <div class="empty-state">
                <p>No projects found for your company.</p>
            </div>
            @endif
        </main>
    </div>
</body>

</html>