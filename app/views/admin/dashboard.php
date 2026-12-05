<?php
include __DIR__ . '/../layouts/header.php';
?>

<div class="max-w-5xl mx-auto mt-10 px-4">

    <h1 class="text-2xl font-bold text-blue-600 mb-6">
        Admin Dashboard
    </h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        <!-- Total Users -->
        <div class="bg-white border border-gray-200 shadow-sm rounded-xl p-6">
            <h2 class="text-sm font-medium text-gray-500">
                Total Users
            </h2>

            <p class="text-3xl font-bold text-blue-600 mt-2">
                <?= (int) $totalUsers ?>
            </p>
        </div>

        <!-- Total Companies -->
        <div class="bg-white border border-gray-200 shadow-sm rounded-xl p-6">
            <h2 class="text-sm font-medium text-gray-500">
                Total Companies
            </h2>

            <p class="text-3xl font-bold text-blue-600 mt-2">
                <?= (int) $totalCompanies ?>
            </p>
        </div>

        <!-- Total Internships -->
        <div class="bg-white border border-gray-200 shadow-sm rounded-xl p-6">
            <h2 class="text-sm font-medium text-gray-500">
                Total Internships
            </h2>

            <p class="text-3xl font-bold text-blue-600 mt-2">
                <?= (int) $totalInternships ?>
            </p>
        </div>

        <!-- Pending Posts -->
        <a href="<?= rtrim(BASE_URL, '/') ?>/admin/admin_post"
           class="block bg-white border border-gray-200 rounded-xl p-6 shadow-sm hover:border-blue-400 hover:shadow transition">

            <p class="text-sm font-medium text-gray-500">
                Pending Posts
            </p>

            <p class="text-3xl font-bold text-blue-600 mt-2">
                <?= (int) $pendingPosts ?>
            </p>

        </a>

    </div>
</div>

<?php
include __DIR__ . '/../layouts/footer.php';
?>