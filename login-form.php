<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        :root {
            --primary: #2563eb;
            --bg: #ffffff;
            --input-bg: #f9fafb;
            --text-main: #111827;
            --text-muted: #6b7280;
            --error: #ef4444;
            --success: #10b981;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f3f4f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .auth-card {
            background: var(--bg);
            padding: 40px;
            border-radius: 24px;
            width: 100%;
            max-width: 380px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        h2 {
            margin: 0 0 8px;
            font-size: 26px;
            font-weight: 700;
            color: var(--text-main);
            text-align: center;
            letter-spacing: -0.5px;
        }

        .desc {
            color: var(--text-muted);
            text-align: center;
            font-size: 15px;
            margin-bottom: 32px;
        }

        #status-msg {
            display: none;
            padding: 12px;
            border-radius: 12px;
            font-size: 14px;
            text-align: center;
            margin-bottom: 24px;
            font-weight: 500;
        }

        .form-group { margin-bottom: 20px; }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-main);
        }

        input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            background: var(--input-bg);
            font-size: 15px;
            box-sizing: border-box;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        input:focus {
            outline: none;
            border-color: var(--primary);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        button {
            width: 100%;
            padding: 14px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 8px;
        }

        button:hover {
            background: #1d4ed8;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
        }

        button:active { transform: scale(0.98); }

        button:disabled { opacity: 0.6; cursor: not-allowed; }

        .link {
            text-align: center;
            margin-top: 28px;
            font-size: 14px;
            color: var(--text-muted);
        }

        .link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        .link a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="auth-card">
    <h2>Log In</h2>

    
    <div id="status-msg"></div>

    <form id="loginForm">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="Enter username" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" id="submitBtn">Sign In</button>
    </form>

    <div class="link">
        Don't have an account? <a href="registration-form.php">Create one</a>
    </div>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const msg = document.getElementById('status-msg');
    const btn = document.getElementById('submitBtn');
    const formData = new FormData(this);

    btn.disabled = true;
    btn.innerText = "Authenticating...";

    fetch('login.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        msg.style.display = 'block';
        msg.innerText = data.message;

        if (data.success) {
            msg.style.background = '#ecfdf5'; 
            msg.style.color = '#065f46';
            btn.innerText = "Login Successful";

            setTimeout(() => { window.location.href = 'welcome.php'; }, 1000);
        } else {
            msg.style.background = '#fef2f2'; 
            msg.style.color = '#991b1b';
            btn.disabled = false;
            btn.innerText = "Sign In";
        }
    })
    .catch(error => {
        msg.style.display = 'block';
        msg.innerText = "A connection error occurred.";
        msg.style.background = '#fffbeb'; 
        msg.style.color = '#92400e';
        btn.disabled = false;
        btn.innerText = "Sign In";
    });
});
</script>

</body>
</html>