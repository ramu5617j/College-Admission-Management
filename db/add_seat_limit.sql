-- Add SeatLimit column to tblcourse table
-- This migration adds a seat limit feature for each course

ALTER TABLE `tblcourse` 
ADD COLUMN `SeatLimit` INT(11) DEFAULT NULL AFTER `CourseDescription`;

-- Update existing courses with a default seat limit (optional - adjust as needed)
-- UPDATE `tblcourse` SET `SeatLimit` = 50 WHERE `SeatLimit` IS NULL;

