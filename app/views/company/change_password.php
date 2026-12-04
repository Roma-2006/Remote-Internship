<?php
include __DIR__ . '/../layouts/header.php';
$errors = $errors ?? [];
$inputClass = "w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500";
?>

<div class="max-w-md mx-auto mt-10 mb-10">
    <div class="bg-white border border-gray-200 shadow-sm rounded-xl p-6">

        <h1 class="text-2xl font-bold text-center text-blue-600 mb-5">Change Password</h1>

        <form method="POST" action="<?= rtrim(BASE_URL, '/') ?>/company/change_password" class="space-y-4">

            <div>
                <label for="current_password" class="block text-sm font-medium mb-1">Current Password</label>
                <input type="password" id="current_password" name="current_password" required
                       autocomplete="current-password" class="<?= $inputClass ?>">
                <?php if (!empty($errors['current_password'])): ?>
                    <p class="text-red-600 text-sm mt-1"><?= htmlspecialchars($errors['current_password']) ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="new_password" class="block text-sm font-medium mb-1">New Password</label>
                <input type="password" id="new_password" name="new_password" required minlength="6"
                       autocomplete="new-password" class="<?= $inputClass ?>">
                <?php if (!empty($errors['new_password'])): ?>
                    <p class="text-red-600 text-sm mt-1"><?= htmlspecialchars($errors['new_password']) ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="confirm_password" class="block text-sm font-medium mb-1">Confirm New Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required
                       autocomplete="new-password" class="<?= $inputClass ?>">
                <?php if (!empty($errors['confirm_password'])): ?>
                    <p class="text-red-600 text-sm mt-1"><?= htmlspecialchars($errors['confirm_password']) ?></p>
                <?php endif; ?>
            </div>

            <div class="flex gap-3">
                <a href="<?= rtrim(BASE_URL, '/') ?>/company/profile"
                   class="flex-1 text-center py-2 px-4 text-sm font-medium rounded-lg border border-gray-300 hover:bg-gray-100">
                    Cancel
                </a>
                <button type="submit"
                        class="flex-1 py-2 px-4 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                    Update Password
                </button>
            </div>
        </form>

    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>