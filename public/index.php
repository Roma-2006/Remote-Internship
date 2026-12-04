
<?php
session_start();

require_once '../core/App.php';
require_once '../core/Controller.php';
require_once '../core/Database.php';
require_once '../app/models/User.php';
require_once '../app/models/Post.php';

require_once '../app/models/SavedPost.php';
require_once '../app/models/Proposal.php';
define("BASE_URL", '/' . basename(dirname(__DIR__)) . '/public/');

$app = new App();
