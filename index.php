<?php

$dataSourceName = "mysql:host=localhost;dbname=e-commerce";
$userName       = "root";
$Password       = "";

// Connecting Database
try {
    $DB = new PDO($dataSourceName, $userName, $Password);
} catch (PDOException $e) {
    echo "Failed " . $e->getMessage();
}

// Basic
echo "The Top 5 most expensive products";
$stmt = $DB->query("SELECT * FROM products
                    ORDER BY price DESC
                    LIMIT 5
                    ");
echo "<pre>";
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
echo "</pre>";

echo "The products that have a discount greater than 20%";
$stmt = $DB->query("SELECT * FROM products
                    WHERE discount > 20
                    ");
echo "<pre>";
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
echo "</pre>";

echo "The customers whose balance is zero";
$stmt = $DB->query("SELECT * FROM customers
                    WHERE balance = 0
                    ");
echo "<pre>";
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
echo "</pre>";

echo "The customers who are banned and currently online";
$stmt = $DB->query("SELECT * FROM customers
                    WHERE online = 1 && ban = 1
                    ");
echo "<pre>";
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
echo "</pre>";

echo "Sort the products by price ascending, and exclude the ones where allowed = false";
$stmt = $DB->query("SELECT * FROM products
                    WHERE allowed = 1
                    ORDER BY price
                    ");
echo "<pre>";
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
echo "</pre>";


// Intermediate
echo "Show the number of products in each category";
$stmt = $DB->query("SELECT category_id, COUNT(*) AS number_of_products FROM products
                    GROUP BY category_id
                    ");
echo "<pre>";
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
echo "</pre>";

echo "The categories where the average product price is above 500";
$stmt = $DB->query("SELECT category_id, AVG(price) AS average_product_price FROM products
                    GROUP BY category_id
                    HAVING AVG(price) > 500
                    ");
echo "<pre>";
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
echo "</pre>";

echo "Show the number of orders For each customer";
$stmt = $DB->query("SELECT customers.id, customers.name, COUNT(orders.id) AS number_of_orders FROM customers
                    LEFT JOIN orders
                    ON customers.id = orders.customer_id
                    GROUP BY customers.id
                    ");
echo "<pre>";
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
echo "</pre>";

echo "The categories that have more than 10 products";
$stmt = $DB->query("SELECT category_id, COUNT(*) AS number_of_products FROM products
                    GROUP BY category_id
                    HAVING COUNT(*) > 10
                    ");
echo "<pre>";
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
echo "</pre>";

echo "The max, min, and average price in each category";
$stmt = $DB->query("SELECT category_id, MAX(price) AS max_price, MIN(price) AS min_price, AVG(price) AS average_price FROM products
                    GROUP BY category_id
                    ");
echo "<pre>";
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
echo "</pre>";


// JOIN
echo "The customer name, product name, and quantity for each order item";
$stmt = $DB->query("SELECT customers.name AS customer_name, products.name AS product_name, order_items.quantity FROM orders
                    JOIN customers
                    ON orders.customer_id = customers.id
                    JOIN order_items
                    ON orders.id = order_items.order_id
                    JOIN products
                    ON order_items.product_id = products.id
                    ");
echo "<pre>";
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
echo "</pre>";

echo "The products that have never been ordered at all";
$stmt = $DB->query("SELECT * FROM products
                    LEFT JOIN order_items
                    ON products.id = order_items.product_id
                    WHERE order_items.id IS NULL
                    ");
echo "<pre>";
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
echo "</pre>";

echo "The category that sold the highest total quantity";
$stmt = $DB->query("SELECT products.category_id, categories.name,SUM(quantity) AS total_quantity FROM order_items
                    JOIN products
                    ON order_items.product_id = products.id
                    JOIN categories
                    ON products.category_id = categories.id
                    GROUP BY categories.id
                    ORDER BY SUM(quantity) DESC
                    LIMIT 1
                    ");
echo "<pre>";
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
echo "</pre>";

echo "Calculate the total amount each customer paid, taking the discount into account";
$stmt = $DB->query("SELECT customers.name, SUM((products.price*(1-products.discount/100))*order_items.quantity) AS total_price FROM orders
                    JOIN customers
                    ON orders.customer_id = customers.id
                    JOIN order_items
                    ON orders.id = order_items.order_id
                    JOIN products
                    ON order_items.product_id = products.id
                    GROUP BY customers.name
                    ");
echo "<pre>";
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
echo "</pre>";


// Advanced
echo "The most expensive product in each category";
$stmt = $DB->query("SELECT categories.name AS category_name, p.name AS most_expensive_product FROM products p
                    JOIN categories
                    ON p.category_id = categories.id
                    WHERE p.price = (SELECT MAX(price) FROM products
                                    WHERE products.category_id = p.category_id)
                    ");
echo "<pre>";
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
echo "</pre>";

echo "The customers whose total purchase are above the average total purchase of all customers";
$stmt = $DB->query("SELECT customers.name, SUM((products.price*(1-products.discount/100))*order_items.quantity) AS total_price FROM orders
                    JOIN customers
                    ON orders.customer_id = customers.id
                    JOIN order_items
                    ON orders.id = order_items.order_id
                    JOIN products
                    ON order_items.product_id = products.id
                    GROUP BY customers.id, customers.name
                    HAVING total_price > (SELECT AVG(total_price) FROM (
                                            SELECT customers.id, SUM((products.price*(1-products.discount/100))*order_items.quantity) AS total_price FROM orders
                                            JOIN customers
                                            ON orders.customer_id = customers.id
                                            JOIN order_items
                                            ON orders.id = order_items.order_id
                                            JOIN products
                                            ON order_items.product_id = products.id
                                            GROUP BY customers.id
                                        ) AS t )
                    ");
echo "<pre>";
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
echo "</pre>";

echo "The top 3 customers by number of orders";
$stmt = $DB->query("SELECT customers.id, customers.name, COUNT(orders.id) AS number_of_orders FROM customers
                    LEFT JOIN orders
                    ON customers.id = orders.customer_id
                    GROUP BY customers.id
                    ORDER BY number_of_orders DESC
                    LIMIT 3
                    ");
echo "<pre>";
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
echo "</pre>";

echo "The products whose price is above the average price of their own category";
$stmt = $DB->query("SELECT p.name, p.price FROM products p
                    JOIN categories
                    ON p.category_id = categories.id
                    WHERE p.price > (SELECT AVG(price) FROM products
                                    WHERE category_id = p.category_id)
                    ");
echo "<pre>";
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
echo "</pre>";

echo "The product each customer bought in the highest quantity";
$stmt = $DB->query("SELECT c.name AS customer_name, p.name AS product_name, oi.quantity FROM customers c
                    JOIN orders o
                    ON c.id = o.customer_id
                    JOIN order_items oi
                    ON o.id = oi.order_id
                    JOIN products p
                    ON oi.product_id = p.id
                    WHERE oi.quantity = (SELECT MAX(order_items.quantity)
                                        FROM orders
                                        JOIN order_items order_items
                                        ON orders.id = order_items.order_id
                                        WHERE orders.customer_id = c.id);
                    ");
echo "<pre>";
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
echo "</pre>";