<?php

/**
 * BaseViewModel menyediakan utilitas bersama untuk seluruh ViewModel:
 * - Mengikat data (binding) ke template HTML murni via placeholder `{{key}}`.
 * - Menyisipkan konten ke dalam `layout.html` beserta pesan error jika ada.
 * - Melakukan escaping HTML untuk mencegah XSS.
 */
abstract class BaseViewModel
{
    /**
     * Merender file view HTML murni lalu membungkusnya dengan `Views/layout.html`.
     */
    protected function renderView(string $viewPath, string $pageTitle, array $bindings, string $error = ''): string
    {
        $template = (string) file_get_contents($viewPath);
        $content = str_replace(array_keys($bindings), array_values($bindings), $template);

        $alertHtml = $error !== ''
            ? '<div class="alert alert-error">' . $this->escape($error) . '</div>'
            : '';

        $layoutPath = dirname($viewPath) . '/layout.html';

        return str_replace(
            ['{{page_title}}', '{{alert_message}}', '{{content}}'],
            [$this->escape($pageTitle), $alertHtml, $content],
            (string) file_get_contents($layoutPath)
        );
    }

    /**
     * Mengamankan string sebelum disisipkan ke HTML.
     */
    protected function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
