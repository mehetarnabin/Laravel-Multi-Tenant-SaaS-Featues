<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $project->name }} | Multi-Tenant Project Manager SaaS</title>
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
            text-decoration: none;
        }

        .back-link {
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 2rem;
        }

        .back-link:hover {
            color: #f8fafc;
        }

        .project-card {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            padding: 3rem;
            border-radius: 2rem;
            backdrop-filter: blur(20px);
            margin-bottom: 2rem;
        }

        .project-card h1 {
            font-size: 3rem;
            margin: 0 0 1rem 0;
            background: linear-gradient(135deg, #fff 0%, #94a3b8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .badge {
            display: inline-block;
            background: rgba(99, 102, 241, 0.2);
            color: #818cf8;
            padding: 0.25rem 0.75rem;
            border-radius: 99px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 2rem;
        }

        .task-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .task-item {
            background: rgba(15, 23, 42, 0.4);
            border: 1px solid var(--glass-border);
            padding: 1.5rem;
            border-radius: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }

        .task-item:hover {
            border-color: rgba(99, 102, 241, 0.3);
            background: rgba(15, 23, 42, 0.6);
        }

        .task-name {
            font-weight: 600;
            font-size: 1.1rem;
        }

        .task-status {
            font-size: 0.8rem;
            color: #64748b;
        }

        .empty-tasks {
            text-align: center;
            padding: 3rem;
            color: #64748b;
            font-style: italic;
        }
    </style>
</head>

<body>
    <div class="container">
        <a href="{{ url('/projects') }}" class="back-link">&larr; Back to Projects</a>

        <header>
            <a href="{{ url('/projects') }}" class="logo">Multi-Tenant Project Manager SaaS</a>
        </header>

        @if(session('success'))
        <div style="background: rgba(34, 197, 94, 0.2); border: 1px solid rgba(34, 197, 94, 0.3); color: #4ade80; padding: 1rem; border-radius: 1rem; margin-bottom: 2rem; font-weight: 600;">
            {{ session('success') }}
        </div>
        @endif

        <div class="project-card">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem;">
                <div>
                    @php
                    $statusColors = [
                    'active' => ['bg' => 'rgba(99, 102, 241, 0.2)', 'text' => '#818cf8'],
                    'on_hold' => ['bg' => 'rgba(245, 158, 11, 0.2)', 'text' => '#fbbf24'],
                    'completed' => ['bg' => 'rgba(34, 197, 94, 0.2)', 'text' => '#4ade80'],
                    ];
                    $currentColor = $statusColors[$project->status] ?? $statusColors['active'];
                    @endphp
                    <span class="badge" style="background: {{ $currentColor['bg'] }}; color: {{ $currentColor['text'] }}; margin-bottom: 0;">
                        {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                    </span>
                    <h1>{{ $project->name }}</h1>
                </div>

                <form action="{{ route('projects.updateStatus', $project->id) }}" method="POST" style="background: rgba(255, 255, 255, 0.03); padding: 1rem; border-radius: 1rem; border: 1px solid rgba(255, 255, 255, 0.05);">
                    @csrf
                    @method('PATCH')
                    <label style="display: block; font-size: 0.75rem; color: #94a3b8; margin-bottom: 0.5rem; font-weight: 600; text-transform: uppercase;">Update Status</label>
                    <div style="display: flex; gap: 0.5rem;">
                        <select name="status" style="background: #0f172a; border: 1px solid rgba(255, 255, 255, 0.1); color: #fff; padding: 0.4rem 0.8rem; border-radius: 0.5rem; font-size: 0.875rem; outline: none;">
                            @foreach(\App\Models\Project::getStatuses() as $value => $label)
                            <option value="{{ $value }}" {{ $project->status == $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        <button type="submit" style="background: rgba(255, 255, 255, 0.1); color: #fff; border: none; padding: 0.4rem 0.8rem; border-radius: 0.5rem; font-size: 0.875rem; cursor: pointer; transition: all 0.2s;">
                            Update
                        </button>
                    </div>
                </form>
            </div>
            <p style="color: #94a3b8; line-height: 1.6;">This project is strictly isolated to <strong>{{ auth()->user()->company->name }}</strong>. All tasks listed below are protected by row-level database scoping.</p>
        </div>

        <section style="margin-bottom: 4rem;">
            <h2 style="margin-bottom: 1.5rem;">Create New Task</h2>
            <div class="project-card" style="padding: 2rem;">
                <form action="{{ route('tasks.store', $project->id) }}" method="POST">
                    @csrf
                    <div style="display: flex; gap: 1rem;">
                        <input type="text" name="name" placeholder="Task name..." required
                            style="background: rgba(15, 23, 42, 0.4); border: 1px solid var(--glass-border); color: #fff; padding: 0.75rem 1rem; border-radius: 0.75rem; flex: 1; font-family: inherit;">
                        <button type="submit"
                            style="background: var(--primary); color: #fff; border: none; padding: 0.75rem 1rem; border-radius: 0.75rem; font-weight: 600; cursor: pointer; transition: all 0.3s ease;">
                            Add Task
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <section>
            <h2 style="margin-bottom: 1.5rem;">Project Tasks</h2>
            <div class="task-list">
                @forelse($project->tasks as $task)
                <div class="task-item">
                    <div class="task-name">{{ $task->name }}</div>
                    <div class="task-status">Component Ready</div>
                </div>
                @empty
                <div class="empty-tasks">No tasks assigned to this project yet.</div>
                @endforelse
            </div>
        </section>
    </div>
</body>

</html>