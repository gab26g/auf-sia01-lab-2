<?php
session_start();
require 'db.php';

if (!isset($_SESSION['is_logged_in'])) {
    header("Location: login-form.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        :root {
            --primary: #2563eb;
            --bg: #f9fafb;
            --card-bg: #ffffff;
            --text-main: #111827;
            --text-muted: #6b7280;
            --border: #e5e7eb;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg);
            color: var(--text-main);
            margin: 0;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .container {
            width: 100%;
            max-width: 900px;
        }


        .profile-card {
            background: var(--card-bg);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid var(--border);
        }

        .user-info h2 {
            margin: 0 0 5px 0;
            font-size: 22px;
            letter-spacing: -0.5px;
        }

        .user-info p {
            margin: 0;
            color: var(--text-muted);
            font-size: 14px;
        }

        .meta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        .meta-item label {
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            font-weight: 700;
            color: var(--text-muted);
            margin-bottom: 4px;
        }

        .meta-item span {
            font-size: 14px;
            font-weight: 500;
        }

        /* Table Styling */
        .table-container {
            background: var(--card-bg);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border);
        }

        .table-header {
            padding: 20px 25px;
            border-bottom: 1px solid var(--border);
        }

        .table-header h3 {
            margin: 0;
            font-size: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background: #f8fafc;
            padding: 15px 25px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            color: var(--text-muted);
            letter-spacing: 0.05em;
        }

        td {
            padding: 15px 25px;
            font-size: 14px;
            border-bottom: 1px solid var(--border);
        }

        tr:last-child td { border-bottom: none; }

        tr:hover td { background-color: #f1f5f9; }

        .logout-btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #fee2e2;
            color: #b91c1c;
            text-decoration: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .logout-btn:hover {
            background-color: #fecaca;
            transform: translateY(-1px);
        }

    </style>
</head>
<body>

<div class="container">
    
    <div class="profile-card">
        <div class="user-info" style="width: 100%;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <p>Welcome back,</p>
                    <h2><?php echo htmlspecialchars($_SESSION['fullname']); ?></h2>
                </div>
                <a href="logout.php" class="logout-btn">Log Out</a>
            </div>

            <div class="meta-grid">
                <div class="meta-item">
                    <label>Username</label>
                    <span>@<?php echo htmlspecialchars($_SESSION['username']); ?></span>
                </div>
                <div class="meta-item">
                    <label>Email Address</label>
                    <span><?php echo htmlspecialchars($_SESSION['email']); ?></span>
                </div>
                <div class="meta-item">
                    <label>Last Login</label>
                    <span><?php echo $_SESSION['login_time']; ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="table-container">
        <div class="table-header">
            <h3>User Directory</h3>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Full Name</th>
                    <th>Username</th>
                    <th>Email Address</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT fullname, username, email FROM users");
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td style='font-weight: 500;'>".htmlspecialchars($row['fullname'])."</td>
                            <td style='color: var(--text-muted);'>@".htmlspecialchars($row['username'])."</td>
                            <td>".htmlspecialchars($row['email'])."</td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>

