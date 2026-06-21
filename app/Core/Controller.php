<?php

declare(strict_types=1);

namespace App\Core;

class Controller
{
    public function render(string $view, array $data = [], string $layout = 'layouts/app'): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = ROOT_PATH . '/app/Views/' . $view . '.php';
        if (!is_file($viewFile)) {
            throw new \RuntimeException("View {$view} não encontrada.");
        }

        ob_start();
        require $viewFile;
        $content = (string) ob_get_clean();

        if ($layout === '') {
            echo $content;
            return;
        }

        require ROOT_PATH . '/app/Views/' . $layout . '.php';
    }

    protected function validateRequired(array $fields): array
    {
        $errors = [];
        foreach ($fields as $field => $label) {
            if (!isset($_POST[$field]) || trim((string) $_POST[$field]) === '') {
                $errors[$field] = "O campo {$label} é obrigatório.";
            }
        }
        return $errors;
    }

    protected function backWithErrors(array $errors, string $fallback): never
    {
        Flash::set('errors', $errors);
        Flash::set('old', $_POST);
        redirect($fallback);
    }
}
