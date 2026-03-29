<?php
require_once __DIR__ . '/../config/auth.php';
redirectIfLoggedIn();

$error = '';
$nama = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if (empty($nama) || empty($email) || empty($password)) {
        $error = 'Semua field wajib diisi.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $password_confirm) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        $stmtCheck = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmtCheck->execute([$email]);
        if ($stmtCheck->fetch()) {
            $error = 'Email sudah terdaftar.';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$nama, $email, $hashedPassword]);
            header('Location: login.php?registered=1');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KasKu - Daftar</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --bg: #0a0a0a;
            --card: #141414;
            --card-border: #1e1e1e;
            --input-bg: #1a1a1a;
            --input-border: #2a2a2a;
            --text: #ffffff;
            --text-secondary: #888;
            --text-muted: #555;
            --green: #00c853;
            --green-dark: #00a844;
            --green-glow: rgba(0, 200, 83, 0.15);
            --red: #ff3d3d;
            --red-glow: rgba(255, 61, 61, 0.1);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* Animated Background */
        .bg-grid {
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
            background-size: 60px 60px;
            z-index: 0;
        }

        .bg-glow {
            position: fixed;
            border-radius: 50%;
            filter: blur(120px);
            z-index: 0;
            animation: float 8s ease-in-out infinite;
        }

        .glow-1 {
            width: 500px; height: 500px;
            background: rgba(0, 200, 83, 0.08);
            top: -150px; left: -150px;
            animation-delay: 0s;
        }

        .glow-2 {
            width: 400px; height: 400px;
            background: rgba(74, 158, 255, 0.06);
            bottom: -100px; right: -100px;
            animation-delay: -4s;
        }

        .glow-3 {
            width: 300px; height: 300px;
            background: rgba(255, 61, 61, 0.05);
            top: 40%; right: 20%;
            animation-delay: -2s;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -30px) scale(1.05); }
            66% { transform: translate(-20px, 20px) scale(0.95); }
        }

        /* Auth Container */
        .auth-wrapper {
            width: 100%;
            max-width: 420px;
            position: relative;
            z-index: 2;
        }

        /* Card */
        .auth-card {
            background: var(--card);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            padding: 40px 36px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
            opacity: 0;
            transform: translateY(20px);
            animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes slideUp {
            to { opacity: 1; transform: translateY(0); }
        }

        /* Brand */
        .brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .brand-logo {
            width: 56px; height: 56px;
            background: linear-gradient(135deg, var(--green), var(--green-dark));
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #fff;
            margin-bottom: 16px;
            box-shadow: 0 8px 24px rgba(0, 200, 83, 0.25);
            animation: pulse-glow 3s ease-in-out infinite;
        }

        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 8px 24px rgba(0, 200, 83, 0.25); }
            50% { box-shadow: 0 8px 40px rgba(0, 200, 83, 0.4); }
        }

        .brand h1 {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, #fff, #ccc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .brand p {
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        /* Headings */
        .auth-heading {
            text-align: center;
            margin-bottom: 24px;
        }

        .auth-heading h2 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .auth-heading p {
            font-size: 13px;
            color: var(--text-muted);
        }

        /* Alert */
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            animation: shake 0.4s ease;
        }

        .alert-error {
            background: var(--red-glow);
            color: var(--red);
            border: 1px solid rgba(255, 61, 61, 0.2);
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        /* Form */
        .auth-form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .form-field {
            display: flex;
            flex-direction: column;
            gap: 7px;
            opacity: 0;
            transform: translateY(10px);
            animation: fadeField 0.4s ease forwards;
        }

        .form-field:nth-child(1) { animation-delay: 0.1s; }
        .form-field:nth-child(2) { animation-delay: 0.18s; }
        .form-field:nth-child(3) { animation-delay: 0.26s; }
        .form-field:nth-child(4) { animation-delay: 0.34s; }

        @keyframes fadeField {
            to { opacity: 1; transform: translateY(0); }
        }

        .form-field label {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .form-field label i {
            font-size: 11px;
            color: var(--text-muted);
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap input {
            width: 100%;
            padding: 13px 16px;
            background: var(--input-bg);
            border: 1.5px solid var(--input-border);
            border-radius: 10px;
            color: var(--text);
            font-size: 14px;
            font-family: inherit;
            outline: none;
            transition: all 0.3s ease;
        }

        .input-wrap input:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px var(--green-glow);
        }

        .input-wrap input::placeholder {
            color: var(--text-muted);
        }

        .input-wrap .toggle-pw {
            position: absolute;
            right: 4px;
            top: 50%;
            transform: translateY(-50%);
            width: 40px; height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .input-wrap .toggle-pw:hover {
            color: var(--text);
            background: rgba(255,255,255,0.05);
        }

        /* Submit Button */
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--green), var(--green-dark));
            border: none;
            border-radius: 10px;
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s ease;
            margin-top: 4px;
            opacity: 0;
            animation: fadeField 0.4s ease 0.42s forwards;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 200, 83, 0.3);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        /* Footer */
        .auth-bottom {
            text-align: center;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid var(--card-border);
            opacity: 0;
            animation: fadeField 0.4s ease 0.55s forwards;
        }

        .auth-bottom p {
            font-size: 13px;
            color: var(--text-muted);
        }

        .auth-bottom a {
            color: var(--green);
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s;
        }

        .auth-bottom a:hover {
            text-decoration: underline;
            text-shadow: 0 0 12px rgba(0, 200, 83, 0.4);
        }

        /* Floating particles */
        .particle {
            position: fixed;
            width: 3px; height: 3px;
            background: var(--green);
            border-radius: 50%;
            opacity: 0;
            z-index: 1;
            animation: particleFloat linear infinite;
        }

        @keyframes particleFloat {
            0% { opacity: 0; transform: translateY(100vh) scale(0); }
            10% { opacity: 0.6; }
            90% { opacity: 0.6; }
            100% { opacity: 0; transform: translateY(-20vh) scale(1); }
        }

        /* Mobile */
        @media (max-width: 480px) {
            .auth-card { padding: 28px 22px; border-radius: 16px; }
            .brand-logo { width: 48px; height: 48px; font-size: 20px; }
            .brand h1 { font-size: 24px; }
            .auth-heading h2 { font-size: 18px; }
        }
    </style>
</head>
<body>
    <!-- Background Effects -->
    <div class="bg-grid"></div>
    <div class="bg-glow glow-1"></div>
    <div class="bg-glow glow-2"></div>
    <div class="bg-glow glow-3"></div>
    <div id="particles"></div>

    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="brand">
                <div class="brand-logo"><i class="fas fa-wallet"></i></div>
                <h1>KasKu</h1>
                <p>Manajemen Kas UMKM</p>
            </div>

            <div class="auth-heading">
                <h2>Buat Akun Baru</h2>
                <p>Daftar untuk mulai mengelola keuangan usaha</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="auth-form">
                <div class="form-field">
                    <label><i class="fas fa-user"></i> Nama Lengkap</label>
                    <div class="input-wrap">
                        <input type="text" name="nama" placeholder="Masukkan nama lengkap" value="<?php echo htmlspecialchars($nama); ?>" required autofocus>
                    </div>
                </div>

                <div class="form-field">
                    <label><i class="fas fa-envelope"></i> Email</label>
                    <div class="input-wrap">
                        <input type="email" name="email" placeholder="contoh@email.com" value="<?php echo htmlspecialchars($email); ?>" required>
                    </div>
                </div>

                <div class="form-field">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <div class="input-wrap">
                        <input type="password" name="password" id="pw1" placeholder="Minimal 6 karakter" required minlength="6">
                        <button type="button" class="toggle-pw" onclick="togglePw('pw1', this)"><i class="fas fa-eye"></i></button>
                    </div>
                </div>

                <div class="form-field">
                    <label><i class="fas fa-shield-alt"></i> Konfirmasi Password</label>
                    <div class="input-wrap">
                        <input type="password" name="password_confirm" id="pw2" placeholder="Ulangi password" required minlength="6">
                        <button type="button" class="toggle-pw" onclick="togglePw('pw2', this)"><i class="fas fa-eye"></i></button>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-user-plus"></i> Daftar
                </button>
            </form>

            <div class="auth-bottom">
                <p>Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
            </div>
        </div>
    </div>

    <script>
    function togglePw(id, btn) {
        const input = document.getElementById(id);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'fas fa-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'fas fa-eye';
        }
    }

    const container = document.getElementById('particles');
    for (let i = 0; i < 20; i++) {
        const p = document.createElement('div');
        p.className = 'particle';
        p.style.left = Math.random() * 100 + 'vw';
        p.style.animationDuration = (6 + Math.random() * 8) + 's';
        p.style.animationDelay = Math.random() * 6 + 's';
        p.style.width = p.style.height = (2 + Math.random() * 3) + 'px';
        container.appendChild(p);
    }
    </script>
</body>
</html>

