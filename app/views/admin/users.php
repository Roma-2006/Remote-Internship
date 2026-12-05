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

                    <tr 
                    id="user-<?= (int) $user['id'] ?>"
    data-id="<?= (int) $user['id'] ?>"
    data-fname="<?= htmlspecialchars($user['first_name'], ENT_QUOTES) ?>"
    data-lname="<?= htmlspecialchars($user['last_name'], ENT_QUOTES) ?>"
    data-username="<?= htmlspecialchars($user['username'], ENT_QUOTES) ?>"
    data-email="<?= htmlspecialchars($user['email'], ENT_QUOTES) ?>"
    data-phone="<?= htmlspecialchars((string) $user['phone'], ENT_QUOTES) ?>"
    data-role="<?= htmlspecialchars($user['role'], ENT_QUOTES) ?>"
                    class="border-b border-gray-100 hover:bg-gray-50">

                        <td class="u-name px-4 py-4 font-medium text-gray-800">
                            <?= htmlspecialchars(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) ?>
                        </td>

                        <td class="u-username px-4 py-4 text-gray-600">
                            <?= htmlspecialchars($user['username'] ?? '') ?>
                        </td>

                        <td class="u-email px-4 py-4 text-gray-600">
                            <?= htmlspecialchars($user['email'] ?? '') ?>
                        </td>

                        <td class="u-phone px-4 py-4 text-gray-600">
                            <?= htmlspecialchars($user['phone'] ?? '') ?>
                        </td>

                        <td class=" px-4 py-4">
                            <?php if ($role === 'candidate'): ?>
                                <span class="px-3 py-1 rounded-full text-xs bg-blue-100 text-blue-600">
                                    Candidate
                                </span>
                            <?php elseif ($role === 'company'): ?>
                                <span class="px-3 py-1 rounded-full text-xs bg-green-100 text-green-600">
                                    Company
                                </span>
                            <?php else: ?>
                                <span class="u-role px-3 py-1 rounded-full text-xs bg-purple-100 text-purple-600">
                                    <?= htmlspecialchars($user['role'] ?? 'Admin') ?>
                                </span>
                            <?php endif; ?>
                        </td>

                        <td class="px-4 py-4 flex gap-3">
                               <button type="button" data-id="<?= (int) $user['id'] ?>"
            class="view-user-btn text-blue-600 hover:underline font-medium">
        View
    </button>
    <button type="button" class="edit-user-btn text-amber-600 hover:underline font-medium">Edit</button>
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
    <!-- VIEW USER -->
<div id="user-modal" class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-6">

        <div class="flex flex-col items-center text-center">
            <img id="um-img" src="" alt="Profile"
                 class="w-28 h-28 rounded-full object-cover border border-gray-200">
            <h2 id="um-name" class="mt-3 text-xl font-bold text-gray-900"></h2>
            <span id="um-role" class="mt-1 px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-600"></span>
        </div>

        <dl class="mt-5 space-y-3 text-sm">
            <div class="flex justify-between border-b pb-2">
                <dt class="text-gray-500">Username</dt><dd id="um-username" class="font-medium"></dd>
            </div>
            <div class="flex justify-between border-b pb-2">
                <dt class="text-gray-500">Email</dt><dd id="um-email" class="font-medium"></dd>
            </div>
            <div class="flex justify-between border-b pb-2">
                <dt class="text-gray-500">Phone</dt><dd id="um-phone" class="font-medium"></dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-500">Joined</dt><dd id="um-created" class="font-medium"></dd>
            </div>
        </dl>

        <button type="button" id="um-close"
                class="mt-6 w-full py-2 text-sm font-medium rounded-lg border border-gray-300 hover:bg-gray-100">
            Close
        </button>
    </div>
</div>

    <!-- MODEL EDIT -->
<div id="edit-user-modal" class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
    <div class="w-full max-w-lg bg-white rounded-2xl shadow-lg p-6 max-h-[90vh] overflow-y-auto">
        <h2 class="text-xl font-bold mb-4">Edit User</h2>

        <form id="edit-user-form" class="space-y-3" enctype="multipart/form-data">
            <input type="hidden" id="eu-id">

            <?php
            $inp = "w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500";
            $err = "err text-red-600 text-xs mt-1";
            ?>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <input id="eu-fname" name="fname" placeholder="First name" required class="<?= $inp ?>">
                    <p class="<?= $err ?>" data-for="fname"></p>
                </div>
                <div>
                    <input id="eu-lname" name="lname" placeholder="Last name" required class="<?= $inp ?>">
                    <p class="<?= $err ?>" data-for="lname"></p>
                </div>
            </div>

            <div>
                <input id="eu-username" name="username" placeholder="Username" required class="<?= $inp ?>">
                <p class="<?= $err ?>" data-for="username"></p>
            </div>
            <div>
                <input id="eu-email" name="email" type="email" placeholder="Email" required class="<?= $inp ?>">
                <p class="<?= $err ?>" data-for="email"></p>
            </div>
            <div>
                <input id="eu-phone" name="phone" placeholder="Phone" class="<?= $inp ?>">
            </div>
            <div>
                <select id="eu-role" name="role" class="<?= $inp ?>">
                    <option value="admin">Admin</option>
                    <option value="company">Company</option>
                    <option value="candidate">Candidate</option>
                </select>
                <p class="<?= $err ?>" data-for="role"></p>
            </div>
            <div>
                <input id="eu-password" name="password" type="password" autocomplete="new-password"
                       placeholder="New password (leave empty to keep)" class="<?= $inp ?>">
                <p class="<?= $err ?>" data-for="password"></p>
            </div>
            <div>
                <label class="block text-xs text-gray-500 mb-1">New photo (optional)</label>
                <input name="profile_pic" type="file" accept="image/png,image/jpeg" class="<?= $inp ?>">
                <p class="<?= $err ?>" data-for="profile_pic"></p>
            </div>

            <p id="eu-general" class="err text-red-600 text-sm"></p>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" id="eu-cancel" class="py-2 px-4 text-sm rounded-lg border border-gray-300 hover:bg-gray-100">Cancel</button>
                <button type="submit" class="py-2 px-4 text-sm rounded-lg bg-blue-600 text-white hover:bg-blue-700">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>const APP_URL = "<?= rtrim(BASE_URL, '/') ?>/";</script>
<script src="<?= rtrim(BASE_URL, '/') ?>/js/edit_view.js"></script>
<?php include __DIR__ . '/../layouts/footer.php'; ?>