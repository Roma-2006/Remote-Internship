<?php
include __DIR__ . '/../layouts/header.php';

$loginUrl = BASE_URL . 'auth/login';
$role = $_SESSION['role'] ?? ($_SESSION['user']['role'] ?? null);
?>

<h1 class="text-2xl font-bold mb-4">Remote internships & gigs</h1>

<!-- Search -->
<form method="GET" class="flex flex-wrap gap-3 mb-6">
    <input type="text" name="q" value="<?= htmlspecialchars($q) ?>"
           placeholder="Search by title or company"
           class="flex-1 min-w-52 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
    <input type="date" name="date" value="<?= htmlspecialchars($date) ?>"
           class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
    <button type="submit"
            class="py-2 px-4 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700">
        Search
    </button>
    <?php if ($q !== '' || $date !== ''): ?>
        <a href="?" class="py-2 px-4 text-sm font-medium rounded-lg border border-gray-300 hover:bg-gray-100">Clear</a>
    <?php endif; ?>
</form>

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

            <!-- Company + date -->
            <div class="flex justify-between text-sm text-gray-500">
                <span><?= htmlspecialchars((string) ($post['company'] ?? '')) ?></span>
                <time datetime="<?= htmlspecialchars((string) ($post['created_at'] ?? '')) ?>">
                    <?= htmlspecialchars((string) ($post['created_at'] ?? '')) ?>
                </time>
            </div>

            <!-- Title -->
            <h3 class="post-title mt-2 font-semibold text-gray-900">
                <?= htmlspecialchars($post['title']) ?>
            </h3>

            <!-- Gig type + budget -->
            <div class="mt-2 flex items-center gap-2 text-sm">
                <span class="post-gig px-2 py-0.5 rounded-full text-xs font-medium
                    <?= $post['gig_type'] === 'hourly' ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-green-800' ?>">
                    <?= $post['gig_type'] === 'hourly' ? 'Hourly' : 'Fixed' ?>
                </span>
                <span class="post-budget font-medium">
                    $<?= htmlspecialchars((string) $post['budget']) ?><?= $post['gig_type'] === 'hourly' ? '/hr' : '' ?>
                </span>
            </div>

            <!-- Description -->
            <p class="post-desc mt-2 text-gray-600 text-sm">
                <?= htmlspecialchars(mb_strimwidth($post['description'], 0, 120, '...')) ?>
            </p>

            <p class="mt-3 text-xs text-gray-500">
                <?= (int) ($post['proposals'] ?? 0) ?> proposals
            </p>

            <!-- Actions -->
            <div class="mt-auto pt-4 flex gap-3">

                <?php if ($role === 'candidate'):
                    $isSaved   = in_array((int) $post['id'], $savedIds ?? [], true);
                    $isApplied = in_array((int) $post['id'], $applied ?? [], true);
                ?>
                    <button type="button" data-id="<?= (int) $post['id'] ?>"
                            class="save-btn py-2 px-3 text-sm font-medium rounded-lg border <?= $isSaved ? 'bg-blue-600 text-white border-blue-600' : 'border-gray-300 hover:bg-gray-100' ?>">
                        <?= $isSaved ? 'Saved ✓' : 'Save' ?>
                    </button>
                    <button type="button" data-id="<?= (int) $post['id'] ?>"
                            class="apply-btn py-2 px-3 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50"
                            <?= $isApplied ? 'disabled' : '' ?>>
                        <?= $isApplied ? 'Applied ✓' : 'Apply' ?>
                    </button>

                <?php elseif ($role === null): ?>
                    <a href="<?= BASE_URL ?>auth/login"
                       class="py-2 px-3 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                        Login
                    </a>

                <?php elseif ($role === 'admin'): ?>
                    <button type="button"
                            class="admin-edit-btn py-2 px-3 text-sm font-medium rounded-lg border border-gray-300 hover:bg-gray-100">
                        Edit
                    </button>
                    <button type="button"
                            class="admin-delete-btn py-2 px-3 text-sm font-medium rounded-lg bg-red-600 text-white hover:bg-red-700">
                        Delete
                    </button>
                <?php endif; ?>

            </div>
        </div>
    </article>
<?php endforeach; ?>
</div>

<?php endif; ?>

<?php if ($role === 'candidate'): ?>
<div id="apply-modal" class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
    <div class="w-full max-w-lg bg-white rounded-2xl shadow-lg p-6">
        <h2 class="text-xl font-bold mb-4">Apply for this post</h2>
        <p id="apply-error" class="hidden mb-3 p-3 rounded-lg bg-red-50 border border-red-200 text-sm text-red-700"></p>
        <form id="apply-form">
            <textarea name="message" rows="5" required
                      class="w-full border border-gray-300 rounded-lg p-3"
                      placeholder="Write why you are suitable for this opportunity..."></textarea>
            <div class="flex justify-end gap-3 mt-4">
                <button type="button" id="apply-cancel" class="py-2 px-4 text-sm rounded-lg border border-gray-300 hover:bg-gray-100">Cancel</button>
                <button type="submit" class="py-2 px-4 text-sm rounded-lg bg-blue-600 text-white hover:bg-blue-700">Submit</button>
            </div>
        </form>
    </div>
</div>

<script>const APP_URL = "<?= rtrim(BASE_URL, '/') ?>/";</script>
<script src="<?= rtrim(BASE_URL, '/') ?>/js/candidate.js"></script>
<?php endif; ?>

<?php if ($role === 'admin'): ?>
<div id="admin-modal" class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
    <div class="w-full max-w-lg bg-white rounded-2xl shadow-lg p-6">
        <h2 class="text-xl font-bold mb-4">Edit Post</h2>
        <div id="admin-errors" class="hidden mb-3 p-3 rounded-lg bg-red-50 border border-red-200 text-sm text-red-700"></div>

        <form id="admin-form" class="space-y-4">
            <input type="hidden" id="admin-id">
            <input type="text" name="title" id="admin-title" required placeholder="Title"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            <div class="grid grid-cols-2 gap-3">
                <select name="gig_type" id="admin-gig" class="px-3 py-2 border border-gray-300 rounded-lg">
                    <option value="hourly">Hourly</option>
                    <option value="fixed">Fixed</option>
                </select>
                <input type="number" name="budget" id="admin-budget" min="0" step="0.01" required
                       class="px-3 py-2 border border-gray-300 rounded-lg">
            </div>
            <textarea name="description" id="admin-desc" rows="5" required
                      class="w-full px-3 py-2 border border-gray-300 rounded-lg"></textarea>
            <div class="flex justify-end gap-3">
                <button type="button" id="admin-cancel" class="py-2 px-4 text-sm rounded-lg border border-gray-300 hover:bg-gray-100">Cancel</button>
                <button type="submit" class="py-2 px-4 text-sm rounded-lg bg-blue-600 text-white hover:bg-blue-700">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>const APP_URL = "<?= rtrim(BASE_URL, '/') ?>/";</script>
<script src="<?= rtrim(BASE_URL, '/') ?>/js/admin.js"></script>
<?php endif; ?>

<?php include __DIR__ . '/../layouts/footer.php'; ?>