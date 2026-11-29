<?php
include __DIR__ . '/../layouts/header.php';
$baseUrl = rtrim(BASE_URL, '/');
$users = $users ?? [];

?>

<div class="max-w-6xl mx-auto mt-10 px-4">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-2xl font-bold text-blue-600">
            Manage Users
        </h1>

        <a href="<?= $baseUrl ?>/admin/add_user"
           class="py-2 px-4 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700">
            Add User
        </a>

    </div>

    <div class="bg-white border border-gray-200 shadow-sm rounded-xl p-6 overflow-x-auto">

        <table class="w-full text-sm text-left">

            <thead class="text-gray-600 border-b border-gray-200">
                <tr>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Username</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Phone</th>
                    <th class="px-4 py-3">Role</th>
                    <th class="px-4 py-3">Action</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($users as $user): ?>
                    <?php $role = strtolower($user['role'] ?? ''); ?>

                    <tr class="border-b border-gray-100 hover:bg-gray-50">

                        <td class="px-4 py-4 font-medium text-gray-800">
                            <?= htmlspecialchars(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) ?>
                        </td>

                        <td class="px-4 py-4 text-gray-600">
                            <?= htmlspecialchars($user['username'] ?? '') ?>
                        </td>

                        <td class="px-4 py-4 text-gray-600">
                            <?= htmlspecialchars($user['email'] ?? '') ?>
                        </td>

                        <td class="px-4 py-4 text-gray-600">
                            <?= htmlspecialchars($user['phone'] ?? '') ?>
                        </td>

                        <td class="px-4 py-4">
                            <?php if ($role === 'candidate'): ?>
                                <span class="px-3 py-1 rounded-full text-xs bg-blue-100 text-blue-600">
                                    Candidate
                                </span>
                            <?php elseif ($role === 'company'): ?>
                                <span class="px-3 py-1 rounded-full text-xs bg-green-100 text-green-600">
                                    Company
                                </span>
                            <?php else: ?>
                                <span class="px-3 py-1 rounded-full text-xs bg-purple-100 text-purple-600">
                                    <?= htmlspecialchars($user['role'] ?? 'Admin') ?>
                                </span>
                            <?php endif; ?>
                        </td>

                        <td class="px-4 py-4">
                            <form method="POST"
                                  action="<?= $baseUrl ?>/admin/deleteUser"
                                  onsubmit="return confirm('Are you sure you want to delete this user?');">

                                <input type="hidden"
                                       name="id"
                                       value="<?= (int) $user['id'] ?>">

                                <button type="submit"
                                        class="text-red-600 hover:text-red-800 font-medium">
                                    Delete
                                </button>
                            </form>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

        <?php if (empty($users)): ?>
            <p class="text-center text-gray-500 py-6">
                No users found.
            </p>
        <?php endif; ?>

    </div>

</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>