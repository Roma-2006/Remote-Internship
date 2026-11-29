
<?php
include __DIR__ . '/../layouts/header.php';

class Dashboard {

    private $users;
    private $companies;
    private $internships;
    private $pendingPosts;

    public function __construct($users, $companies, $internships, $pendingPosts) {

        $this->users = $users;
        $this->companies = $companies;
        $this->internships = $internships;
        $this->pendingPosts = $pendingPosts;
    }

    public function displayDashboard() {
?>

<div class="max-w-5xl mx-auto mt-10 px-4">

    <h1 class="text-2xl font-bold text-blue-600 mb-6">
        Admin Dashboard
    </h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        <div class="bg-white border border-gray-200 shadow-sm rounded-xl p-6">
            <h2 class="text-sm font-medium text-gray-500">
                Total Users
            </h2>
            <p class="text-3xl font-bold text-blue-600 mt-2">
                <?= $this->users ?>
            </p>
        </div>

        <div class="bg-white border border-gray-200 shadow-sm rounded-xl p-6">
            <h2 class="text-sm font-medium text-gray-500">
                Total Companies
            </h2>
            <p class="text-3xl font-bold text-blue-600 mt-2">
                <?= $this->companies ?>
            </p>
        </div>

        <div class="bg-white border border-gray-200 shadow-sm rounded-xl p-6">
            <h2 class="text-sm font-medium text-gray-500">
                Total Internships
            </h2>
            <p class="text-3xl font-bold text-blue-600 mt-2">
                <?= $this->internships ?>
            </p>
        </div>

        <div class="bg-white border border-gray-200 shadow-sm rounded-xl p-6">
           <a href="<?= rtrim(BASE_URL, '/') ?>/admin/admin_post"
   class="block bg-white border border-gray-200 rounded-xl p-6 shadow-sm hover:border-blue-400 hover:shadow transition">
    <p class="text-sm text-gray-500">Pending Posts</p>
    <p class="text-2xl font-bold text-blue-600 mt-2">5</p>
</a>
        </div>

    </div>

</div>

<?php
    }
}

$dashboard = new Dashboard(120, 15, 30, 5);

$dashboard->displayDashboard();

include __DIR__ . '/../layouts/footer.php';
?>
