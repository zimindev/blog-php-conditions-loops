# PHP Conditions and Loops: if, match, foreach 🔁

![PHP Conditions and Loops: if, match, foreach](cover.png)

> if and elseif, match instead of switch, foreach, for and while, break and continue, and the template syntax with endif.

📖 Read on the blog: [blog.zimin.dev/php-conditions-and-loops-match-foreach](https://blog.zimin.dev/php-conditions-and-loops-match-foreach/)

▶️ Live demo: [zimindev.github.io/blog-php-conditions-loops](https://zimindev.github.io/blog-php-conditions-loops/)

Hi, friends! `if` and `foreach` are ninety percent of the logic on any site. And `match` makes the rest shorter. Change the numbers and press **Run**.

```php
<?php
$cart = [
    ['name' => 'Coffee', 'price' => 120, 'count' => 2],
    ['name' => 'Tea', 'price' => 80, 'count' => 0],
    ['name' => 'Cocoa', 'price' => 95, 'count' => 3],
];

$total = 0;
foreach ($cart as $i => $item) {
    if ($item['count'] === 0) {
        continue; // skip
    }
    $sum = $item['price'] * $item['count'];
    $total += $sum;
    echo $i + 1, ". {$item['name']}: $sum\n";
}

$discount = match (true) {
    $total >= 1000 => 15,
    $total >= 500 => 10,
    default => 0,
};
echo "Total: $total, discount: $discount%\n";
```

## if, elseif, else

```php
if ($age >= 18) {
    echo 'Welcome';
} elseif ($age >= 14) {
    echo 'Only with parents';
} else {
    echo 'Come back later';
}

$label = $isOpen ? 'Open' : 'Closed';
```

## match instead of switch

```php
$text = match ($status) {
    'new', 'waiting' => 'We are working on it',
    'done' => 'Ready!',
    default => 'Unknown status',
};
```

How `match` differs from `switch`:

- it returns a value;
- it compares with `===`;
- it does not need `break`;
- without a suitable branch and `default` it throws `UnhandledMatchError` and does not stay silent.

## foreach

```php
foreach ($tags as $tag) { }             // values
foreach ($prices as $name => $price) { } // keys and values
foreach ($points as [$x, $y]) { }       // unpack nested arrays
```

## Careful with references

```php
foreach ($prices as &$price) {
    $price *= 1.1;
}
unset($price); // required!
```

Without `unset` the variable stays tied to the last element, and the next loop with `$price` will spoil it. It is safer to use `array_map`.

## for and while

```php
for ($i = 1; $i <= 5; $i++) {
    echo $i, ' ';
}

while (($line = fgets($file)) !== false) {
    echo $line;
}

do {
    $code = random_int(1000, 9999);
} while (isset($used[$code]));
```

`break` leaves the loop, `continue` goes to the next step. `break 2` leaves two nested loops at once.

## The syntax for templates

In HTML it is hard to see which bracket closes what. There is another form for this:

```php
<?php if ($posts): ?>
  <?php foreach ($posts as $post): ?>
    <h2><?= htmlspecialchars($post['title']) ?></h2>
  <?php endforeach; ?>
<?php else: ?>
  <p>Nothing here yet.</p>
<?php endif; ?>
```

## Typical mistakes

- `if ($a = 5)` assigns and does not compare.
- `count()` in the condition of a `for` is not slow for arrays, but `foreach` is still clearer.
- A database query inside a loop: a hundred products turn into a hundred queries.

Read more: [Control structures in the PHP manual](https://www.php.net/manual/en/language.control-structures.php).

## Code examples

The demo is in `index.html`, `style.css` and `script.js`. It runs real PHP in the browser with [php-wasm](https://github.com/seanmorris/php-wasm). All snippets from the article as separate files:

- [01-intro.php](examples/01-intro.php)
- [02-if-elseif-else.php](examples/02-if-elseif-else.php)
- [03-match-instead-of-switch.php](examples/03-match-instead-of-switch.php)
- [04-foreach.php](examples/04-foreach.php)
- [05-careful-with-references.php](examples/05-careful-with-references.php)
- [06-for-and-while.php](examples/06-for-and-while.php)
- [07-the-syntax-for-templates.php](examples/07-the-syntax-for-templates.php)

---

Author: [Sasha Zimin](https://zimin.dev) · Blog: [blog.zimin.dev](https://blog.zimin.dev)
