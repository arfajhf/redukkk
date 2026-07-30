<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="/images/chils-logo.svg" type="image/svg+xml">
    <title>Login</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #f4f4f5;
            background: #09090b;
        }
        main {
            display: grid;
            min-height: 100vh;
            place-items: center;
            padding: 40px 16px;
        }
        section {
            width: 100%;
            max-width: 420px;
            border: 1px solid #27272a;
            border-radius: 8px;
            background: #18181b;
            padding: 24px;
            box-shadow: 0 24px 80px rgba(0, 0, 0, .35);
        }
        .brand-logo {
            width: 146px;
            height: auto;
            display: block;
            margin: 0 auto 16px;
        }
        h1 { margin: 0; font-size: 28px; line-height: 1.2; }
        .subtitle { margin: 10px 0 0; color: #a1a1aa; font-size: 14px; }
        form { margin-top: 24px; display: grid; gap: 16px; }
        label { display: block; margin-bottom: 8px; font-size: 14px; font-weight: 600; }
        input {
            width: 100%;
            border: 1px solid #3f3f46;
            border-radius: 6px;
            background: #09090b;
            color: #f4f4f5;
            padding: 11px 12px;
            font-size: 14px;
            outline: none;
        }
        input:focus { border-color: #2dd4bf; box-shadow: 0 0 0 3px rgba(45, 212, 191, .18); }
        button {
            width: 100%;
            border: 0;
            border-radius: 6px;
            background: #2dd4bf;
            color: #09090b;
            cursor: pointer;
            font-weight: 800;
            padding: 11px 16px;
        }
        button:hover { background: #5eead4; }
        #message {
            display: none;
            margin: 0;
            border-radius: 6px;
            padding: 10px 12px;
            font-size: 14px;
        }
        #message.show { display: block; }
        #message.error { border: 1px solid rgba(248, 113, 113, .45); background: rgba(248, 113, 113, .12); color: #fecaca; }
        #message.success { border: 1px solid rgba(45, 212, 191, .45); background: rgba(45, 212, 191, .12); color: #ccfbf1; }
    </style>
</head>
<body>
    <main>
        <section>
            <img class="brand-logo" src="/images/chils-logo.svg" alt="Chils">
            <h1>Masuk ke akun</h1>
            <p class="subtitle">Gunakan akun admin atau pengguna untuk masuk.</p>

            <form id="loginForm">
                <div>
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" autocomplete="email" required>
                </div>

                <div>
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required>
                </div>

                <p id="message"></p>

                <button type="submit">Masuk</button>
            </form>
        </section>
    </main>

    <script>
        const form = document.querySelector('#loginForm');
        const message = document.querySelector('#message');

        function showMessage(text, type = 'error') {
            message.textContent = text;
            message.className = `show ${type}`;
        }

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            showMessage('Memproses login...', 'success');

            try {
                const response = await fetch('/api/login', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        email: form.email.value,
                        password: form.password.value,
                    }),
                });

                const data = await response.json();

                if (! response.ok) {
                    const error = data.message || Object.values(data.errors || {})[0]?.[0] || 'Login gagal.';
                    showMessage(error);
                    return;
                }

                localStorage.setItem('auth_token', data.access_token);
                localStorage.setItem('auth_user', JSON.stringify(data.user));
                window.location.href = data.user.role === 'admin' ? '/admin' : '/pengguna';
            } catch (error) {
                showMessage('Tidak dapat menghubungi server.');
            }
        });
    </script>
</body>
</html>
