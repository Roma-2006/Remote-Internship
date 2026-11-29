<?php
include __DIR__ . '/../layouts/header.php';

$fullName = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
$email    = $user['email'] ?? '';
$phone    = $user['phone'] ?? 'Not provided';
$role     = ucfirst($user['role'] ?? '');
$initial  = $fullName !== '' ? strtoupper(substr($fullName, 0, 1)) : '?';
?>

<div class="max-w-3xl mx-auto mt-10 mb-10">

    <div class="bg-white border border-gray-200 shadow-sm rounded-xl p-8">

        <h1 class="text-2xl font-bold text-gray-800 mb-8">
            My Profile
        </h1>

        <div class="flex items-center gap-5 mb-8">

            <div class="w-20 h-20 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 text-3xl font-bold">
                <?= htmlspecialchars($initial) ?>
            </div>

            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    <?= htmlspecialchars($fullName) ?>
                </h2>

                <p class="text-gray-500">
                    <?= htmlspecialchars($role) ?>
                </p>
            </div>

        </div>

        <div class="space-y-5">

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">
                    Full Name
                </label>

                <div class="bg-gray-50 border rounded-lg p-3">
                    <?= htmlspecialchars($fullName) ?>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">
                    Email Address
                </label>

                <div class="bg-gray-50 border rounded-lg p-3">
                    <?= htmlspecialchars($email) ?>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">
                    Phone
                </label>

                <div class="bg-gray-50 border rounded-lg p-3">
                    <?= htmlspecialchars($phone) ?>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">
                    Account Role
                </label>

                <div class="bg-gray-50 border rounded-lg p-3">
                    <?= htmlspecialchars($role) ?>
                </div>
            </div>

        </div>

    </div>

</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>