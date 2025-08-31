-- Create the user with a specific password (hashed) if hashed doesn't work the passwored is '123'
CREATE USER 'user_2330041'@'localhost' IDENTIFIED BY PASSWORD '*23AE809DDACAF96AF0FD78ED04B6A265E05AA257';

-- Grant USAGE privileges on all databases
GRANT USAGE ON *.* TO 'user_2330041'@'localhost';

-- Grant SELECT and SHOW VIEW on the orders_view
GRANT SELECT, SHOW VIEW ON `2330041`.`orders_view` TO 'user_2330041'@'localhost';

-- Grant EXECUTE privileges on the stored procedures for this user
GRANT EXECUTE ON PROCEDURE `2330041`.`order_select_one` TO 'user_2330041'@'localhost';
GRANT EXECUTE ON PROCEDURE `2330041`.`customer_insert` TO 'user_2330041'@'localhost';
GRANT EXECUTE ON PROCEDURE `2330041`.`product_insert` TO 'user_2330041'@'localhost';
GRANT EXECUTE ON PROCEDURE `2330041`.`order_delete` TO 'user_2330041'@'localhost';
GRANT EXECUTE ON PROCEDURE `2330041`.`order_insert` TO 'user_2330041'@'localhost';
GRANT EXECUTE ON PROCEDURE `2330041`.`customer_login` TO 'user_2330041'@'localhost';
GRANT EXECUTE ON PROCEDURE `2330041`.`customer_verify_password` TO 'user_2330041'@'localhost';
GRANT EXECUTE ON PROCEDURE `2330041`.`customer_test` TO 'user_2330041'@'localhost';
GRANT EXECUTE ON PROCEDURE `2330041`.`product_single_row` TO 'user_2330041'@'localhost';
GRANT EXECUTE ON PROCEDURE `2330041`.`customer_delete` TO 'user_2330041'@'localhost';
GRANT EXECUTE ON PROCEDURE `2330041`.`product_all_rows` TO 'user_2330041'@'localhost';
GRANT EXECUTE ON PROCEDURE `2330041`.`customers_update` TO 'user_2330041'@'localhost';
GRANT EXECUTE ON PROCEDURE `2330041`.`order_update` TO 'user_2330041'@'localhost';
GRANT EXECUTE ON PROCEDURE `2330041`.`customer_all_rows` TO 'user_2330041'@'localhost';
GRANT EXECUTE ON PROCEDURE `2330041`.`search_customer_orders` TO 'user_2330041'@'localhost';
GRANT EXECUTE ON PROCEDURE `2330041`.`customer_single_row` TO 'user_2330041'@'localhost';
GRANT EXECUTE ON PROCEDURE `2330041`.`order_all_rows` TO 'user_2330041'@'localhost';
GRANT EXECUTE ON PROCEDURE `2330041`.`product_delete` TO 'user_2330041'@'localhost';
GRANT EXECUTE ON PROCEDURE `2330041`.`product_update` TO 'user_2330041'@'localhost';

-- Ensure the permissions are applied immediately
FLUSH PRIVILEGES;
