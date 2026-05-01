<?php

namespace App\Framework;

class View
{
    public static function render(string $viewPath, array $data = []): void
    {
        extract($data);

        $basePath = __DIR__ . '/../Views/';
        $viewFile = $basePath . $viewPath . '.php';
        $layoutFile = $basePath . 'layout/main.php';

        if (!file_exists($viewFile)) {
            http_response_code(500);
            echo "View not found: " . htmlspecialchars($viewPath);
            return;
        }

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if (file_exists($layoutFile)) {
            require $layoutFile;
            return;
        }

        echo $content;
    }
}