select * from products
JOIN product_details on products.product_details_id = product_details.id
JOIN categories on product_details.category_id = categories.id
WHERE categories.id = 5;