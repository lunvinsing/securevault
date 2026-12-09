<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Account - SecureVault</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 text-gray-900 font-sans antialiased">
  <div class="min-h-screen flex flex-col justify-center items-center px-4 py-8">
    <div class="w-full max-w-md flex flex-col gap-6">
      <header class="flex flex-col items-center gap-2 text-center">
        <a href="../login/Login.html" class="inline-flex items-center gap-3 rounded focus:outline-none focus:ring-2 focus:ring-blue-800 focus:ring-offset-2">
          <span class="inline-flex items-center justify-center w-10 h-10 rounded bg-blue-800 text-white shadow-sm">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 3 4.5 6v5.5c0 4.5 3.2 7.7 7.5 9.5 4.3-1.8 7.5-5 7.5-9.5V6L12 3Z" />
              <rect x="9" y="10" width="6" height="5" rx="1" />
              <path stroke-linecap="round" d="M10.5 10V8.5a1.5 1.5 0 0 1 3 0V10" />
            </svg>
          </span>
          <span class="text-xl font-semibold">SecureVault</span>
        </a>
        <p class="text-sm text-gray-600">Create your personal document locker</p>
      </header>

      <main class="rounded-xl bg-white border border-gray-200 p-6 sm:p-8 shadow-md flex flex-col gap-6">
        <div class="flex flex-col gap-1">
          <h1 class="text-xl font-semibold">Create your account</h1>
          <p class="text-sm text-gray-600">Only you can access the files in your private locker.</p>
        </div>

        <form method="POST" action="/register.php" class="flex flex-col gap-4">
          <input type="hidden" name="csrf_token" value="php_csrf_token_placeholder">

          <label for="register-username" class="flex flex-col gap-1.5 w-full">
            <span class="text-sm font-medium">Username</span>
            <input type="text" name="username" id="register-username" required minlength="3" maxlength="50" autocomplete="username" placeholder="elena.vance" aria-describedby="register-username-hint" class="w-full rounded border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 placeholder-gray-500 focus:border-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-800">
            <span id="register-username-hint" class="text-xs text-gray-600">3-50 characters</span>
          </label>

          <label for="register-password" class="flex flex-col gap-1.5 w-full">
            <span class="text-sm font-medium">Password</span>
            <input type="password" name="password" id="register-password" required minlength="8" autocomplete="new-password" placeholder="Create a strong password" aria-describedby="register-password-hint" class="w-full rounded border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 placeholder-gray-500 focus:border-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-800">
            <span id="register-password-hint" class="text-xs text-gray-600">At least 8 characters</span>
          </label>

          <label for="register-password-confirm" class="flex flex-col gap-1.5 w-full">
            <span class="text-sm font-medium">Confirm password</span>
            <input type="password" name="password_confirm" id="register-password-confirm" required autocomplete="new-password" placeholder="Re-enter your password" class="w-full rounded border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 placeholder-gray-500 focus:border-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-800">
          </label>

          <button type="submit" class="w-full mt-1 inline-flex items-center justify-center rounded bg-blue-800 text-white px-6 py-2.5 text-sm font-semibold shadow-sm transition-opacity hover:opacity-95 focus:outline-none focus:ring-2 focus:ring-blue-800 focus:ring-offset-2">
            Create account
          </button>
        </form>

        <footer class="pt-4 border-t border-gray-200 text-center">
          <p class="text-sm text-gray-600">
            Already have an account?
            <a href="../login/Login.html" class="font-semibold text-blue-800 hover:underline focus:outline-none focus:ring-2 focus:ring-blue-800 rounded px-1">Log in</a>
          </p>
        </footer>
      </main>

      <p class="text-center text-xs text-gray-600 flex items-center justify-center gap-1.5">
        <svg class="w-4 h-4 text-teal-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <rect x="5" y="10" width="14" height="11" rx="2" />
          <path stroke-linecap="round" d="M8 10V7a4 4 0 0 1 8 0v3" />
        </svg>
        <span>Your files are private and encrypted in transit.</span>
      </p>
    </div>
  </div>
</body>
</html>
