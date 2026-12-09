<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In - SecureVault</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 text-gray-900 font-sans antialiased">
  <div class="min-h-screen flex flex-col justify-center items-center px-4 py-8">
    <div class="w-full max-w-md flex flex-col gap-6">
      <header class="flex flex-col items-center gap-2 text-center">
        <a href="../dashboard/Dashboard.html" class="inline-flex items-center gap-3 rounded focus:outline-none focus:ring-2 focus:ring-blue-800 focus:ring-offset-2">
          <span class="inline-flex items-center justify-center w-10 h-10 rounded bg-blue-800 text-white shadow-sm">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 3 4.5 6v5.5c0 4.5 3.2 7.7 7.5 9.5 4.3-1.8 7.5-5 7.5-9.5V6L12 3Z" />
              <rect x="9" y="10" width="6" height="5" rx="1" />
              <path stroke-linecap="round" d="M10.5 10V8.5a1.5 1.5 0 0 1 3 0V10" />
            </svg>
          </span>
          <span class="text-xl font-semibold">SecureVault</span>
        </a>
        <p class="text-sm text-gray-600">Private, encrypted storage for your personal documents</p>
      </header>

      <main class="rounded-xl bg-white border border-gray-200 p-6 sm:p-8 shadow-md flex flex-col gap-6">
        <div class="flex flex-col gap-1">
          <h1 class="text-xl font-semibold">Welcome back</h1>
          <p class="text-sm text-gray-600">Sign in to access your private document locker.</p>
        </div>

        <!-- <div role="alert" class="flex items-start gap-2 rounded border border-red-300 bg-red-100 text-red-800 px-4 py-3">
          <svg class="w-5 h-5 flex-shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <circle cx="12" cy="12" r="9" />
            <path stroke-linecap="round" d="M12 8v5m0 3h.01" />
          </svg>
          <span class="text-xs">Invalid username or password</span>
        </div> -->

        <form method="POST" action="/login.php" class="flex flex-col gap-4">
          <input type="hidden" name="csrf_token" value="php_csrf_token_placeholder">

          <label class="flex flex-col gap-1.5 w-full">
            <span class="text-sm font-medium">Username</span>
            <input type="text" name="username" id="login-username" required autocomplete="username" placeholder="rara" class="w-full rounded border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 placeholder-gray-500 focus:border-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-800">
          </label>

          <label for="login-password" class="flex flex-col gap-1.5 w-full">
            <span class="text-sm font-medium">Password</span>
            <input type="password" name="password" id="login-password" required autocomplete="current-password" placeholder="Enter your password" class="w-full rounded border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 placeholder-gray-500 focus:border-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-800">
          </label>

          <button type="submit" class="w-full mt-1 inline-flex items-center justify-center rounded bg-blue-800 text-white px-6 py-2.5 text-sm font-semibold shadow-sm transition-opacity hover:opacity-95 focus:outline-none focus:ring-2 focus:ring-blue-800 focus:ring-offset-2">
            Log in
          </button>
        </form>

        <footer class="pt-4 border-t border-gray-200 text-center">
          <p class="text-sm text-gray-600">
            Don&#39;t have an account?
            <a href="../register/Register.html" class="font-semibold text-blue-800 hover:underline focus:outline-none focus:ring-2 focus:ring-blue-800 rounded px-1">Register</a>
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
