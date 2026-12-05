<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
  
}


$role = $_SESSION['role'] ?? null;
$name = $_SESSION['first_name'] ?? '';
/* remove login link in header*/
$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$isLoginPage = str_ends_with(rtrim($currentPath, '/'), '/auth/login');


$linkClass = "text-sm text-gray-600 hover:text-blue-600 focus:outline-none focus:text-blue-700";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- <meta name="htmx-config" content='{"defaultSwapStyle":"innerHTML","scrollIntoViewOnBoost":true}'> -->
    <title>Remote Internship</title>
    <!-- <script src="https://cdn.jsdelivr.net/npm/htmx.org@2.0.4/dist/htmx.min.js"></script> -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<!-- <body class="bg-gray-50 text-gray-900" hx-boost="true"> -->
<body class="bg-gray-50 text-gray-900">

<header class="sticky top-0 z-40 w-full py-3 bg-white/70 backdrop-blur-md border-b border-gray-200/60 shadow-sm">
  <nav class="max-w-7xl w-full mx-auto px-4 flex flex-wrap items-center justify-between">
    <!-- Brand -->
    <a href="<?= BASE_URL ?>" class="text-xl font-semibold text-gray-900">WorkNest</a>

    <!-- Right side-->
    <div class="sm:order-3 flex items-center gap-x-3">
      <?php if ($role): ?>
        <span class="hidden sm:inline text-sm text-gray-700">Hello, <?= htmlspecialchars($name) ?></span>
        <a href="<?= BASE_URL ?>auth/logout"
           class="py-2 px-3 text-sm font-medium rounded-lg border border-gray-300 hover:bg-gray-100">
           Logout
        </a>
      <?php elseif (!$isLoginPage): ?>
        <a href="<?= BASE_URL ?>auth/login"
           class="py-2 px-3 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700">
           Login
        </a>
      <?php endif; ?>

      <!--(mobile only) -->
      <button type="button" id="menu-toggle" aria-label="Toggle navigation"
              class="sm:hidden size-9 flex justify-center items-center rounded-lg border border-gray-300 hover:bg-gray-100">
        <svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <line x1="3" x2="21" y1="6" y2="6"/><line x1="3" x2="21" y1="12" y2="12"/><line x1="3" x2="21" y1="18" y2="18"/>
        </svg>
      </button>
    </div>

    <!-- Links -->
    <div id="menu" class="hidden basis-full sm:order-2 sm:flex sm:basis-auto sm:grow-0">
      <div class="flex flex-col gap-5 mt-5 sm:flex-row sm:items-center sm:mt-0 sm:ps-5">

    
       <a href="<?= BASE_URL ?>" class=" font-semibold text-blue-600">Home</a>
        <?php if ($role === 'admin'): ?>
            <a href="<?= BASE_URL ?>admin/dashboard" class="<?= $linkClass ?>">Dashboard</a>
            <a href="<?= BASE_URL ?>admin/users" class="<?= $linkClass ?>">Users</a>

            

<?php elseif ($role === 'company'): ?>

    <a href="<?= BASE_URL ?>company/my_posts" class="<?= $linkClass ?>">
        My Posts
    </a>

    <a href="<?= BASE_URL ?>company/create_post" class="<?= $linkClass ?>">
        Create Post
    </a>

    <a href="<?= BASE_URL ?>company/applicants" class="<?= $linkClass ?>">
        Applicants
    </a>

    <a href="<?= BASE_URL ?>company/profile" class="<?= $linkClass ?>">
        Profile
    </a>




        <?php elseif ($role === 'candidate'): ?>
            <a href="<?= BASE_URL ?>candidate/saved_posts" class="<?= $linkClass ?>">Saved Posts</a>
            <a href="<?= BASE_URL ?>candidate/profile" class="<?= $linkClass ?>">Profile</a>
        <?php endif; ?>

      </div>
    </div>

  </nav>
</header>

<script>
  document.getElementById('menu-toggle').addEventListener('click', function () {
    document.getElementById('menu').classList.toggle('hidden');
  });
</script>

<main class="max-w-7xl mx-auto px-4 py-6">
<?php ?>