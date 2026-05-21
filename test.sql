SELECT * FROM products;

SELECT name, COUNT(*)
FROM products
GROUP BY name
HAVING COUNT(*) > 1;

DELETE FROM products
WHERE id NOT IN (
  SELECT MIN(id)
  FROM products
  GROUP BY name
);

.exit