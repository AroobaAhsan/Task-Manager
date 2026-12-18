<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager</title>
    <style>
        :root {
            --bg: #f4f6fb;
            --card: #ffffff;
            --text: #1e293b;
            --muted: #64748b;
            --line: #e2e8f0;
            --brand: #4f46e5;
            --brand-dark: #4338ca;
            --danger: #dc2626;
            --danger-bg: #fef2f2;
            --ok: #16a34a;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
            min-height: 100vh;
        }
        .hero {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: #fff;
            padding: 44px 20px 84px;
        }
        .wrap { max-width: 760px; margin: 0 auto; }
        .hero h1 { font-size: 30px; font-weight: 700; letter-spacing: -0.5px; }
        .hero p { opacity: .85; margin-top: 4px; }
        .badge {
            display: inline-block;
            margin-top: 14px;
            padding: 4px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .18);
            font-size: 13px;
            font-weight: 500;
        }
        main { margin-top: -56px; padding: 0 20px 40px; }
        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 14px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, .07);
            padding: 22px;
            margin-bottom: 20px;
        }
        .add-form { display: flex; gap: 10px; }
        .add-form input {
            flex: 1;
            padding: 12px 14px;
            font-size: 16px;
            border: 1px solid var(--line);
            border-radius: 10px;
            outline: none;
        }
        .add-form input:focus { border-color: var(--brand); box-shadow: 0 0 0 3px rgba(79, 70, 229, .15); }
        .btn {
            padding: 12px 20px;
            font-size: 15px;
            font-weight: 600;
            border: 0;
            border-radius: 10px;
            cursor: pointer;
            background: var(--brand);
            color: #fff;
        }
        .btn:hover { background: var(--brand-dark); }
        .error {
            margin-top: 12px;
            padding: 10px 14px;
            border-radius: 10px;
            background: var(--danger-bg);
            color: var(--danger);
            font-size: 14px;
        }
        .list-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }
        .list-head h2 { font-size: 18px; }
        .count { font-size: 13px; color: var(--muted); }
        .task {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 4px;
            border-top: 1px solid var(--line);
        }
        .num {
            flex: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #eef2ff;
            color: var(--brand);
            font-weight: 600;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .info { flex: 1; min-width: 0; }
        .title { font-weight: 500; word-wrap: break-word; }
        .when { font-size: 12px; color: var(--muted); }
        .del {
            padding: 7px 14px;
            font-size: 13px;
            font-weight: 500;
            border: 1px solid #fecaca;
            border-radius: 8px;
            background: #fff;
            color: var(--danger);
            cursor: pointer;
        }
        .del:hover { background: var(--danger-bg); }
        .empty { text-align: center; padding: 30px 10px; color: var(--muted); }
        .empty svg { width: 54px; height: 54px; margin-bottom: 10px; color: #c7d2fe; }
        .empty strong { display: block; color: var(--text); font-size: 16px; }
        .infra h3 { font-size: 14px; text-transform: uppercase; letter-spacing: .06em; color: var(--muted); margin-bottom: 14px; }
        .flow { display: flex; align-items: stretch; gap: 8px; flex-wrap: wrap; }
        .tier {
            flex: 1;
            min-width: 150px;
            padding: 12px 14px;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: #f8fafc;
        }
        .tier b { display: block; font-size: 14px; }
        .tier span { font-size: 12px; color: var(--muted); }
        .arrow { align-self: center; color: var(--muted); font-weight: 700; }
        .meta { margin-top: 14px; font-size: 12px; color: var(--muted); }
        .meta .dot { color: var(--ok); }
        footer { text-align: center; font-size: 13px; color: var(--muted); padding-bottom: 30px; }
        @media (max-width: 520px) {
            .add-form { flex-direction: column; }
            .arrow { display: none; }
        }
    </style>
</head>
<body>
    @php
        try {
            $driver = \Illuminate\Support\Facades\DB::connection()->getDriverName();
            $dbName = $driver === 'mysql' ? 'MySQL' : ucfirst($driver);
            $versionSql = $driver === 'sqlite' ? 'select sqlite_version() as v' : 'select version() as v';
            $dbVersion = \Illuminate\Support\Facades\DB::selectOne($versionSql)->v;
        } catch (\Throwable $e) {
            $dbName = 'Database';
            $dbVersion = 'unavailable';
        }
    @endphp

    <header class="hero">
        <div class="wrap">
            <h1>Task Manager</h1>
            <p>Plan your work, keep it simple.</p>
            <span class="badge">{{ $tasks->count() }} {{ \Illuminate\Support\Str::plural('task', $tasks->count()) }}</span>
        </div>
    </header>

    <main>
        <div class="wrap">
            <section class="card">
                <form class="add-form" action="/tasks" method="POST">
                    @csrf
                    <input type="text" name="title" placeholder="What needs to be done?" maxlength="255" required autofocus>
                    <button class="btn" type="submit">Add Task</button>
                </form>

                @if ($errors->any())
                    <div class="error">{{ $errors->first() }}</div>
                @endif
            </section>

            <section class="card">
                <div class="list-head">
                    <h2>My Tasks</h2>
                    <span class="count">Newest first</span>
                </div>

                @forelse ($tasks as $task)
                    <div class="task">
                        <div class="num">{{ $loop->remaining + 1 }}</div>
                        <div class="info">
                            <div class="title">{{ $task->title }}</div>
                            <div class="when">Added {{ $task->created_at->diffForHumans() }}</div>
                        </div>
                        <form action="/tasks/{{ $task->id }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="del" type="submit">Delete</button>
                        </form>
                    </div>
                @empty
                    <div class="empty">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="4" y="3" width="16" height="18" rx="2"></rect>
                            <path d="M8 8h8M8 12h8M8 16h5"></path>
                        </svg>
                        <strong>No tasks yet</strong>
                        Add your first task above to get started.
                    </div>
                @endforelse
            </section>

            <section class="card infra">
                <h3>Deployment architecture</h3>
                <div class="flow">
                    <div class="tier"><b>Nginx</b><span>Presentation tier</span></div>
                    <div class="arrow">&rarr;</div>
                    <div class="tier"><b>Laravel {{ app()->version() }}</b><span>Application tier &middot; PHP {{ PHP_VERSION }}</span></div>
                    <div class="arrow">&rarr;</div>
                    <div class="tier"><b>{{ $dbName }}</b><span>Database tier &middot; {{ $dbVersion }}</span></div>
                </div>
                <p class="meta">
                    <span class="dot">&#9679;</span>
                    Provisioned with Terraform on AWS EC2 &middot; Docker Compose &middot; Container {{ gethostname() }}
                </p>
            </section>
        </div>
    </main>

    <footer>
        DevOps Lab (CSC-323) &middot; Arooba Ahsan &middot; SP23-BSE-042 &middot; COMSATS University Islamabad, Wah Campus
    </footer>
</body>
</html>
