-- Application Number Feature Implementation
-- This script adds automatic application number generation to the College Admission Management System

-- Step 1: Add ApplicationNumber column to tbladmapplications table
ALTER TABLE `tbladmapplications` 
ADD COLUMN `ApplicationNumber` VARCHAR(20) UNIQUE AFTER `ID`;

-- Step 2: Create an index on ApplicationNumber for better performance
ALTER TABLE `tbladmapplications` 
ADD INDEX `idx_application_number` (`ApplicationNumber`);

-- Step 3: Assign application numbers to existing applications
-- Format: VVIT-YYYY-XXXXX (e.g., VVIT-2024-00001)
-- This will assign numbers based on the application date and ID

UPDATE `tbladmapplications` 
SET `ApplicationNumber` = CONCAT(
    'VVIT-', 
    YEAR(`CourseApplieddate`), 
    '-', 
    LPAD(`ID`, 5, '0')
)
WHERE `ApplicationNumber` IS NULL OR `ApplicationNumber` = '';

-- Step 4: Create a function to generate new application numbers
-- This will be used in PHP code to generate numbers for new applications

DELIMITER $$

CREATE FUNCTION GenerateApplicationNumber() 
RETURNS VARCHAR(20)
READS SQL DATA
DETERMINISTIC
BEGIN
    DECLARE new_number VARCHAR(20);
    DECLARE year_part VARCHAR(4);
    DECLARE sequence_num INT;
    
    -- Get current year
    SET year_part = YEAR(NOW());
    
    -- Get the next sequence number for this year
    SELECT COALESCE(MAX(CAST(SUBSTRING(ApplicationNumber, 10) AS UNSIGNED)), 0) + 1
    INTO sequence_num
    FROM tbladmapplications 
    WHERE ApplicationNumber LIKE CONCAT('VVIT-', year_part, '-%');
    
    -- Format the application number
    SET new_number = CONCAT('VVIT-', year_part, '-', LPAD(sequence_num, 5, '0'));
    
    RETURN new_number;
END$$

DELIMITER ;

-- Step 5: Create a trigger to automatically assign application numbers for new applications
DELIMITER $$

CREATE TRIGGER tr_auto_application_number
BEFORE INSERT ON tbladmapplications
FOR EACH ROW
BEGIN
    IF NEW.ApplicationNumber IS NULL OR NEW.ApplicationNumber = '' THEN
        SET NEW.ApplicationNumber = GenerateApplicationNumber();
    END IF;
END$$

DELIMITER ;

-- Step 6: Verify the implementation
-- Check if all existing applications have been assigned numbers
SELECT 
    COUNT(*) as total_applications,
    COUNT(ApplicationNumber) as applications_with_numbers,
    MIN(ApplicationNumber) as first_application_number,
    MAX(ApplicationNumber) as last_application_number
FROM tbladmapplications;

-- Show sample of assigned application numbers
SELECT 
    ID,
    ApplicationNumber,
    CourseApplied,
    CourseApplieddate,
    AdminStatus
FROM tbladmapplications 
ORDER BY ID 
LIMIT 10;
