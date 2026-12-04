<?php

class Controller
{
    public function view($view, $data = [])
    {
        extract($data);
        require_once "../app/views/$view.php";
    }

protected function json(array $data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
}