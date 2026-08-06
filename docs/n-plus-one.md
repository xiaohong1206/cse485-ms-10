# N+1 Query - Phiếu 10

## 1. Lazy Loading

Code:

```php
\DB::enableQueryLog();

$products = Product::all();

foreach ($products as $product) {
    $product->category->name;
}

dd(count(\DB::getQueryLog()));
```

Kết quả:

- Product::all() chạy 1 query.
- Mỗi Product gọi category phát sinh thêm 1 query.

Nếu có 28 products:

Tổng ≈ 29 queries.

=> Đây là hiện tượng N+1 Query.

---

## 2. Eager Loading

Code:

```php
\DB::enableQueryLog();

$products = Product::with('category')->get();

foreach ($products as $product) {
    $product->category->name;
}

dd(count(\DB::getQueryLog()));
```

Kết quả:

- Query 1:
  SELECT * FROM products

- Query 2:
  SELECT * FROM categories WHERE id IN (...)

Tổng ≈ 2 queries.

---

## 3. Kết luận

Không dùng with()

↓

N+1 Query

↓

Database chạy rất nhiều lần.

Có dùng with()

↓

Chỉ khoảng 2 queries.

↓

Nhanh hơn rất nhiều.