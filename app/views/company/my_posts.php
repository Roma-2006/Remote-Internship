
<?php
include __DIR__ . '/../layouts/header.php';

$loginUrl = BASE_URL . 'auth/login';
$role = $_SESSION['role'] ?? ($_SESSION['user']['role'] ?? null);
?>

<h1 class="text-2xl font-bold mb-4">Remote internships & gigs</h1>

<?php if (empty($posts)): ?>

    <!-- Empty state -->
    <div class="text-center py-16 border border-dashed border-gray-300 rounded-xl bg-white">
        <p class="font-medium">No posts match your search.</p>
        <p class="text-sm text-gray-500 mt-1">Try a different keyword or clear the filters.</p>
    </div>

<?php else: ?>

    <!-- Cards -->
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">

        <?php foreach ($posts as $post): ?>

            <article id="post-<?= (int) $post['id'] ?>"
                     class="flex flex-col bg-white border border-gray-200 shadow-sm rounded-xl"
                     data-id="<?= (int) $post['id'] ?>"
                     data-title="<?= htmlspecialchars($post['title'], ENT_QUOTES) ?>"
                     data-gig="<?= htmlspecialchars($post['gig_type'], ENT_QUOTES) ?>"
                     data-budget="<?= htmlspecialchars((string) $post['budget'], ENT_QUOTES) ?>"
                     data-description="<?= htmlspecialchars($post['description'], ENT_QUOTES) ?>">

                <div class="p-4 flex flex-col grow">

                    <h3 class="post-title font-semibold text-gray-900">
                        <?= htmlspecialchars($post['title']) ?>
                    </h3>

                    <!-- Proposals Counter -->
                    <p class="text-sm text-gray-500 mt-2">
                        Proposals:
                        <strong><?= (int)($post['proposals_count'] ?? 0) ?></strong>
                    </p>

                    <div class="mt-2 flex items-center gap-2 text-sm">
                        <span class="post-gig px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                            <?= $post['gig_type'] === 'hourly' ? 'Hourly' : 'Fixed' ?>
                        </span>

                        <span class="post-budget font-medium">
                            $<?= htmlspecialchars((string) $post['budget']) ?>
                        </span>
                    </div>

                    <p class="post-desc mt-2 text-gray-600 text-sm">
                        <?= htmlspecialchars($post['description']) ?>
                    </p>

                    <div class="mt-auto pt-4 flex gap-3">

                        <button type="button"
                                class="edit-btn py-2 px-3 text-sm font-medium rounded-lg border border-gray-300 hover:bg-gray-100">
                            Edit
                        </button>

                        <button type="button"
                                class="delete-btn py-2 px-3 text-sm font-medium rounded-lg bg-red-600 text-white hover:bg-red-700">
                            Delete
                        </button>

                    </div>

                </div>
            </article>

        <?php endforeach; ?>

    </div>

    <div id="edit-modal" class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">

        <div class="w-full max-w-lg bg-white rounded-2xl shadow-lg p-6">

            <h2 class="text-xl font-bold mb-4">Edit Post</h2>

            <div id="edit-errors"
                 class="hidden mb-3 p-3 rounded-lg bg-red-50 border border-red-200 text-sm text-red-700">
            </div>

            <form id="edit-form" class="space-y-4">

                <input type="hidden" name="id" id="edit-id">

                <input type="text" name="title" id="edit-title"
                       required placeholder="Title"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg">

                <div class="grid grid-cols-2 gap-3">

                    <select name="gig_type" id="edit-gig"
                            class="px-3 py-2 border border-gray-300 rounded-lg">
                        <option value="hourly">Hourly</option>
                        <option value="fixed">Fixed</option>
                    </select>

                    <input type="number" name="budget" id="edit-budget"
                           min="0" step="0.01" required
                           class="px-3 py-2 border border-gray-300 rounded-lg">

                </div>

                <textarea name="description" id="edit-desc"
                          rows="5" required
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg"></textarea>

                <div class="flex justify-end gap-3">

                    <button type="button" id="edit-cancel"
                            class="py-2 px-4 text-sm rounded-lg border border-gray-300 hover:bg-gray-100">
                        Cancel
                    </button>

                    <button type="submit"
                            class="py-2 px-4 text-sm rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                        Save Changes
                    </button>

                </div>

            </form>

        </div>

    </div>

<?php endif; ?>

<script>
    const API = "<?= rtrim(BASE_URL, '/') ?>/company/";
</script>

<script src="<?= rtrim(BASE_URL, '/') ?>/js/main.js"></script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
