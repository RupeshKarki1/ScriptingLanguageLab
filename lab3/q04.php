<?php
require_once __DIR__ . '/common.php';

class Product
{
    private $description;
    private $quantity;
    private $price;

    public function __construct($description, $quantity, $price)
    {
        if (!is_string($description)) {
            echo "Error: description must be a string.<br>";
            $description = '';
        }
        if (!is_numeric($quantity)) {
            echo "Error: quantity must be a number.<br>";
            $quantity = 0;
        }
        if (!is_numeric($price)) {
            echo "Error: price must be a number.<br>";
            $price = 0;
        }
        $this->setDescription($description);
        $this->setQuantity($quantity);
        $this->setPrice($price);
    }

    public function getDescription() { return $this->description; }
    public function setDescription($description): void
    {
        if (is_string($description)) {
            $this->description = $description;
        }
    }

    public function getQuantity() { return $this->quantity; }
    public function setQuantity($quantity): void
    {
        if (is_numeric($quantity)) {
            $this->quantity = $quantity;
        }
    }

    public function getPrice() { return $this->price; }
    public function setPrice($price): void
    {
        if (is_numeric($price)) {
            $this->price = $price;
        }
    }

    public function calculatePrice(): float
    {
        return (float)$this->quantity * (float)$this->price;
    }
}

$product = new Product('Laptop', 2, 55000);

// Capture the error message from a constructor call with invalid types
ob_start();
$invalidProduct = new Product('Laptop', 'two', 55000);
$invalidMessage = trim(strip_tags(ob_get_clean()));

page_start(4, 'Product Class with Constructor Validation', <<<'HTML'
Create class <strong>Product</strong> with properties <span class="mono">$description, $quantity, $price</span> and a constructor accepting 3 arguments. In the constructor check that description is a string and quantity and price are numbers; if not, print an error message.<br>
Create setter and getter methods for all properties. Create <span class="mono">calculatePrice()</span> returning <span class="mono">$quantity * $price</span>. Create an object, print all properties in newlines and print the result from <span class="mono">calculatePrice()</span>.
HTML);
demo_start();
?>
<div class="two-col even">
  <div class="mini-card">
    <h3>Valid Product Object</h3>
    <table class="data compact-table">
      <tbody>
        <tr><th style="width:40%">Description</th><td><?= e($product->getDescription()) ?></td></tr>
        <tr><th>Quantity</th><td class="mono"><?= e($product->getQuantity()) ?></td></tr>
        <tr><th>Price</th><td class="mono">Rs. <?= e(number_format((float)$product->getPrice(), 2)) ?></td></tr>
        <tr><th>calculatePrice()</th><td class="mono" style="font-weight:800;color:var(--brand)">Rs. <?= e(number_format($product->calculatePrice(), 2)) ?></td></tr>
      </tbody>
    </table>
  </div>
  <div class="mini-card">
    <h3>Constructor Type Checking</h3>
    <div class="stack small-muted">
      <div><strong>Rule 1:</strong> <span class="mono">is_string($description)</span> must be true.</div>
      <div><strong>Rule 2:</strong> <span class="mono">is_numeric($quantity)</span> must be true.</div>
      <div><strong>Rule 3:</strong> <span class="mono">is_numeric($price)</span> must be true.</div>
      <div><strong>Invalid test:</strong> <span class="mono">new Product("Laptop", "two", 55000)</span> → <?= e($invalidMessage) ?></div>
    </div>
  </div>
</div>
<div class="output">
  <h3>Program Output</h3>
  <pre class="result-pre"><?= e(
    "Description: " . $product->getDescription() . "\n" .
    "Quantity: " . $product->getQuantity() . "\n" .
    "Price: Rs. " . number_format((float)$product->getPrice(), 2) . "\n" .
    "Total Price (calculatePrice): Rs. " . number_format($product->calculatePrice(), 2)
  ) ?></pre>
</div>
<?php
demo_end();
page_end(4, 'Product Class with Constructor Validation');
