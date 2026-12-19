<?php

require_once __DIR__ . '/BaseView.php';

class ProductListView extends BaseView
{
    public function render(array $data): string
    {
        $products = $data['products'] ?? [];
        $cards = '';

        foreach ($products as $p) {
            $id = (int) $p['id'];
            $name = $this->escape($p['name']);
            $price = number_format((float) $p['price'], 2);
            $stock = (int) $p['stock'];
            $cards .= <<<HTML
            <article class="card">
                <h2 style="margin:0 0 8px;">{$name}</h2>
                <div class="price">\${$price}</div>
                <p style="color:#64748b; margin:6px 0;">Stock: {$stock}</p>
                <a class="btn" href="index.php?action=detail&amp;id={$id}">View Details</a>
            </article>
HTML;
        }

        $body = '<h1>Product Catalog</h1><div class="grid">' . $cards . '</div>';
        return $this->renderLayout('Products', $body);
    }
}
