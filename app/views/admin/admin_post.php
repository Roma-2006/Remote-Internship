<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-5xl mx-auto mt-10 mb-10 px-4">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Pending Posts</h1>
        <a href="<?= rtrim(BASE_URL, '/') ?>/admin/dashboard"
           class="px-4 py-2 rounded-lg border border-gray-300 text-sm text-gray-700 hover:bg-gray-50">
            Back to Dashboard
        </a>
    </div>

    <?php if (!empty($posts)): ?>
        <div class="space-y-4">
            <?php foreach ($posts as $post): ?>
                <?php
                $gigType  = strtolower((string) ($post['gig_type'] ?? 'fixed'));
                $isHourly = $gigType === 'hourly';
                ?>
                <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div class="space-y-2">
                        <div class="flex items-center gap-3 text-sm text-gray-500">
                            <span class="font-medium text-gray-700"><?= htmlspecialchars((string) ($post['company'] ?? '')) ?></span>
                            <span>•</span>
                            <span><?= htmlspecialchars((string) ($post['created_at'] ?? '')) ?></span>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                                <?= htmlspecialchars(ucfirst($gigType)) ?>
                            </span>
                            <span class="text-sm font-semibold text-gray-800">
                                $<?= htmlspecialchars((string) ($post['budget'] ?? 0)) ?><?= $isHourly ? '/hr' : '' ?>
                            </span>
                        </div>

                        <h2 class="text-lg font-bold text-gray-900">
                            <?= htmlspecialchars((string) ($post['title'] ?? '')) ?>
                        </h2>

                        <p class="text-sm text-gray-600">
                            <?= htmlspecialchars((string) ($post['description'] ?? '')) ?>
                        </p>
                    </div>

                    <div class="flex items-center gap-3 shrink-0">
                        <a href="<?= rtrim(BASE_URL, '/') ?>/admin/approvePost/<?= (int) $post['id'] ?>"
                           class="px-4 py-2 rounded-lg bg-green-600 text-white text-sm font-medium hover:bg-green-700">
                            Approve
                        </a>
                        <a href="<?= rtrim(BASE_URL, '/') ?>/admin/refusePost/<?= (int) $post['id'] ?>"
                           onclick="return confirm('Refuse this post?')"
                           class="px-4 py-2 rounded-lg bg-red-600 text-white text-sm font-medium hover:bg-red-700">
                            Refuse
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="bg-white border border-dashed border-gray-300 rounded-xl p-12 text-center text-gray-500">
            No pending posts to review.
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>