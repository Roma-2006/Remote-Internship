<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-5xl mx-auto mt-10 px-4">

    <h1 class="text-2xl font-bold mb-6">Applicants</h1>

    <?php if (empty($applicants)): ?>

        <div class="text-center py-12 bg-white border rounded-xl">
            <p class="text-gray-500">No applicants yet.</p>
        </div>

    <?php else: ?>

        <div class="grid gap-4">

            <?php foreach ($applicants as $applicant): ?>

                <div class="bg-white border rounded-xl p-5 shadow-sm">

                    <h2 class="font-bold text-lg">
                        <?= htmlspecialchars($applicant['first_name'] . ' ' . $applicant['last_name']) ?>
                    </h2>

                    <p class="text-sm text-gray-500">
                        <?= htmlspecialchars($applicant['email']) ?>
                    </p>

                    <p class="mt-3 font-medium">
                        Post: <?= htmlspecialchars($applicant['title']) ?>
                    </p>

                    <p class="mt-3 text-gray-700">
                        <?= nl2br(htmlspecialchars($applicant['message'])) ?>
                    </p>

                    <p class="mt-3 text-sm">
                        Status:
                        <strong><?= htmlspecialchars($applicant['status']) ?></strong>
                    </p>

                    <?php if ($applicant['status'] === 'pending'): ?>

                        <div class="flex gap-3 mt-4">

                            <form method="POST"
                                  action="<?= BASE_URL ?>company/updateApplicationStatus/<?= (int) $applicant['proposal_id'] ?>">

                                <input type="hidden" name="status" value="accepted">

                                <button type="submit"
                                        class="bg-green-600 text-white px-4 py-2 rounded-lg">
                                    Accept
                                </button>

                            </form>

                            <form method="POST"
                                  action="<?= BASE_URL ?>company/updateApplicationStatus/<?= (int) $applicant['proposal_id'] ?>">

                                <input type="hidden" name="status" value="refused">

                                <button type="submit"
                                        class="bg-red-600 text-white px-4 py-2 rounded-lg">
                                    Refuse
                                </button>

                            </form>

                        </div>

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>