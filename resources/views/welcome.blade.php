<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome | Multi-Tenant Project Manager SaaS</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --bg: #0f172a;
            --glass: rgba(30, 41, 59, 0.7);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg);
            background-image:
                radial-gradient(circle at 10% 10%, rgba(99, 102, 241, 0.1) 0%, transparent 40%),
                radial-gradient(circle at 90% 90%, rgba(139, 92, 246, 0.1) 0%, transparent 40%);
            color: #f8fafc;
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .login-card {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(20px);
            padding: 3rem;
            border-radius: 2.5rem;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 40px 80px rgba(0, 0, 0, 0.5);
            text-align: center;
            position: relative;
        }

        .login-card::after {
            content: '';
            position: absolute;
            inset: -1px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.2), transparent, rgba(255, 255, 255, 0.1));
            border-radius: 2.5rem;
            z-index: -1;
        }

        .logo {
            font-size: 2.5rem;
            font-weight: 800;
            color: #fff;
            margin-bottom: 0.5rem;
            letter-spacing: -0.04em;
        }

        .subtitle {
            color: #94a3b8;
            margin-bottom: 3rem;
            font-size: 1.1rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
            text-align: left;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
            color: #cbd5e1;
            padding-left: 0.5rem;
        }

        select,
        input {
            width: 100%;
            background: rgba(15, 23, 42, 0.5);
            border: 1px solid var(--glass-border);
            padding: 1rem;
            border-radius: 1rem;
            color: #fff;
            font-family: inherit;
            font-size: 1rem;
            outline: none;
            transition: all 0.3s ease;
        }

        select:focus,
        input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 15px rgba(99, 102, 241, 0.3);
        }

        .btn-primary {
            width: 100%;
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            color: #fff;
            border: none;
            padding: 1.1rem;
            border-radius: 1rem;
            font-weight: 700;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(99, 102, 241, 0.4);
        }

        .divider {
            margin: 2rem 0;
            display: flex;
            align-items: center;
            color: #475569;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #1e293b;
        }

        .divider span {
            padding: 0 1rem;
        }

        .tenant-info {
            font-size: 0.875rem;
            color: #64748b;
            margin-top: 2rem;
            line-height: 1.6;
        }

        .tenant-info strong {
            color: #818cf8;
        }
    </style>
</head>

<body>
    <div class="login-card">
        <div class="logo">Multi-Tenant Project Manager</div>
        <div class="subtitle">Multi-Tenant Project Manager</div>

        <form action="{{ url('/projects') }}" method="GET">
            <div class="form-group">
                <label>Access as Tenant</label>
                <select id="tenant-select" name="mock_user">
                    <option value="adminA@example.com">Company A (adminA@example.com)</option>
                    <option value="adminB@example.com">Company B (adminB@example.com)</option>
                </select>
            </div>
            <button type="submit" class="btn-primary">Enter Dashboard</button>
        </form>

        <div class="divider"><span>Security Detail</span></div>

        <div class="tenant-info">
            Strict <strong>Global Scoping</strong> ensures that Company A never sees Company B's data, even at the lowest DB level. house.
        </div>
    </div>
</body>

</html>