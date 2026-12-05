<?php include __DIR__ . '/../layouts/header.php'; 

?>

<div class="max-w-2xl mx-auto bg-white border border-gray-200 rounded-2xl shadow-sm p-8">
    <h1 class="text-2xl font-bold mb-6">Edit Post</h1>

    <?php if (!empty($errors)): ?>
        <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-sm text-red-700">
            <ul class="list-disc ps-5">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

<form method="POST" action="<?= rtrim(BASE_URL, '/') ?>/admin/updatePost/<?= (int) $post['id'] ?>">

        <!-- Title -->
        <div class="mb-5">
            <label class="block text-sm font-medium text-gray-700 mb-1">Job / Internship Title</label>
            <input type="text" name="title" required
                   value="<?= htmlspecialchars($post['title']) ?>"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Gig type + Budget -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Gig Type</label>
                <select name="gig_type"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="hourly" <?= $post['gig_type'] === 'hourly' ? 'selected' : '' ?>>Hourly</option>
                    <option value="fixed"  <?= $post['gig_type'] === 'fixed'  ? 'selected' : '' ?>>Fixed</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Budget ($)</label>
                <input type="number" name="budget" min="0" step="0.01" required
                       value="<?= htmlspecialchars((string) $post['budget']) ?>"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <!-- Description -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea name="description" rows="5" required
                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"><?= htmlspecialchars($post['description']) ?></textarea>
        </div>

        <!-- Actions -->
        <div class="flex justify-end gap-3">
            <a href="<?= rtrim(BASE_URL, '/') ?>/"
               class="py-2 px-4 text-sm font-medium rounded-lg border border-gray-300 hover:bg-gray-100">
                Cancel
            </a>
            <button type="submit"
                    class="py-2 px-4 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                Save Changes
            </button>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>