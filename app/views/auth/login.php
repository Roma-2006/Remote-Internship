<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-md mx-auto bg-white border border-gray-200 rounded-2xl shadow-sm p-8 mt-20">
    <h1 class="text-2xl font-bold mb-6">Login</h1>

    <?php if (!empty($error)): ?>
        <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-sm text-red-700">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>auth/login">
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
            <input type="text" name="username" required
                   value="<?= htmlspecialchars($username ?? '') ?>"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input type="password" name="password" required
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <button type="submit"
                class="w-full py-3 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700">
            Login
        </button>
    </form>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>