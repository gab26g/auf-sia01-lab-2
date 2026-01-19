<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
    <style>
        :root {
            --primary: #2563eb; 
            --bg: #f8f9fa;
            --text: #1a1a1a;
            --error-bg: #fff5f5;
            --error-text: #e03131;
            --success-bg: #f4fce3;
            --success-text: #2f9e44;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Inter", sans-serif;
            background-color: var(--bg);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            -webkit-font-smoothing: antialiased;
        }

        .card {
            background: #ffffff;
            width: 100%;
            max-width: 360px;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        h2 {
            margin: 0 0 8px 0;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -0.5px;
            text-align: center;
        }

        p.subtitle {
            color: #666;
            font-size: 14px;
            text-align: center;
            margin-bottom: 32px;
        }

        #message-box {
            display: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 500;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
            color: #444;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.2s ease;
            box-sizing: border-box;
            background: #fafafa;
        }

        input:focus {
            outline: none;
            border-color: var(--primary);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(0,0,0,0.05);
        }

        button {
            width: 100%;
            padding: 14px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            transition: opacity 0.2s;
        }

        button:hover {
            opacity: 0.9;
        }

        button:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        .footer {
            margin-top: 24px;
            text-align: center;
            font-size: 14px;
            color: #666;
        }

        .footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Create Account</h2>
    
    <div id="message-box"></div>

    <form id="regForm">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="fullname" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" id="submitBtn">Sign Up</button>
    </form>

    <div class="footer">
        Already have an account? <a href="login-form.php">Log in</a>
    </div>
</div>

<script>
document.getElementById('regForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const msgBox = document.getElementById('message-box');
    const btn = document.getElementById('submitBtn');
    const formData = new FormData(this);

    btn.disabled = true;
    btn.innerText = "Creating account...";

    fetch('register.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        msgBox.style.display = 'block';
        msgBox.innerText = data.message;

        if (data.success) {
            msgBox.style.backgroundColor = 'var(--success-bg)';
            msgBox.style.color = 'var(--success-text)';
            setTimeout(() => { window.location.href = 'login-form.php'; }, 1500);
        } else {
            msgBox.style.backgroundColor = 'var(--error-bg)';
            msgBox.style.color = 'var(--error-text)';
            btn.disabled = false;
            btn.innerText = "Sign Up";
        }
    })
    .catch(error => {
        msgBox.style.display = 'block';
        msgBox.innerText = "An error occurred. Please try again.";
        btn.disabled = false;
        btn.innerText = "Sign Up";
    });
});
</script>

</body>
</html>