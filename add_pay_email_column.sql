USE maemyuk;

-- Check if pay_email column exists
SET @exists := (
    SELECT COUNT(*)
    FROM information_schema.columns 
    WHERE table_schema = 'maemyuk'
    AND table_name = 'orders'
    AND column_name = 'pay_email'
);

-- Add pay_email column if it doesn't exist
SET @query = IF(
    @exists = 0,
    'ALTER TABLE orders ADD COLUMN pay_email VARCHAR(100) AFTER user_id',
    'SELECT "Column pay_email already exists" AS message'
);

PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
