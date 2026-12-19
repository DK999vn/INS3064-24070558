<?php

require_once __DIR__ . '/BaseView.php';

class ErrorView extends BaseView
{
    public function render(array $data): string
    {
        $code = (int) ($data['code'] ?? 404);
        $message = $this->escape($data['message'] ?? 'Page not found.');

        $body = <<<HTML
        <div class="card">
            <h1 style="color:#dc2626; margin-top:0;">{$code} Error</h1>
            <p>{$message}</p>
            <a class="btn" href="index.php?action=list">&larr; Back to Product List</a>
        </div>
HTML;
        return $this->renderLayout("Error {$code}", $body);
    }
}
