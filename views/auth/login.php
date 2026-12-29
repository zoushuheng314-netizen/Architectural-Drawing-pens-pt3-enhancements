<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Architectural Drawing pens</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
  <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">
  <div class="card shadow-sm border-0" style="width: 100%; max-width: 420px;">
    <div class="card-body p-4 p-md-5">
      <div class="text-center mb-4">
        <i class="bi bi-pen-fill fs-1 text-dark"></i>
        <h4 class="fw-bold mt-2 mb-1">Architectural Drawing pens</h4>
        <p class="text-muted small mb-0">Sign in with your staff account</p>
      </div>

      <?php if (!empty($error)): ?>
        <div class="alert alert-danger py-2 small" role="alert">
          <i class="bi bi-exclamation-triangle-fill me-1"></i>
          <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="<?= BASE_URL ?>/authcontroller/login" novalidate>
        <div class="mb-3">
          <label for="identifier" class="form-label fw-semibold">Staff ID or Email</label>
          <input type="text" class="form-control" id="identifier" name="identifier"
                 placeholder="e.g. S001 or staff@email.com"
                 value="<?= htmlspecialchars($_POST['identifier'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label fw-semibold">Password</label>
          <input type="password" class="form-control" id="password" name="password"
                 placeholder="Enter your password" required>
        </div>

        <div class="mb-3 d-flex justify-content-center">
          <div class="cf-turnstile" data-sitekey="<?= htmlspecialchars($siteKey) ?>"></div>
        </div>

        <button type="submit" class="btn btn-dark w-100 py-2">
          <i class="bi bi-box-arrow-in-right me-1"></i> Login
        </button>
      </form>
    </div>
  </div>
</body>
</html>