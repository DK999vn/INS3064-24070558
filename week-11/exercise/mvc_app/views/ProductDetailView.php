<?php

require_once __DIR__ . '/BaseView.php';

class ProductDetailView extends BaseView
{
    public function render(array $data): string
    {
        $product = $data['product'] ?? null;

        if (!$product) {
            $body = '<div class="card"><h1>Product Not Found</h1><p>No product exists with that ID.</p><a class="btn" href="index.php?action=list">&larr; Back to list</a></div>';
            return $this->renderLayout('Not Found', $body);
        }

        $name = $this->escape($product['name']);
        $price = number_format((float) $product['price'], 2);
        $stock = (int) $product['stock'];
        $desc = $this->escape($product['description'] ?? '');

        $body = <<<HTML
        <article class="card">
            <h1 style="margin-top:0;">{$name}</h1>
            <div class="price">\${$price}</div>
            <p><strong>Stock available:</strong> {$stock}</p>
            <p>{$desc}</p>
            <a class="btn" href="index.php?action=list">&larr; Back to list</a>
        </article>
HTML;
        return $this->renderLayout($product['name'], $body);
    }
}
