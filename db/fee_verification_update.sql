-- Add verification status columns to tblfees table
ALTER TABLE `tblfees` 
ADD COLUMN `IsVerified` TINYINT(1) DEFAULT 0 COMMENT '0=Not Verified, 1=Verified, 2=Rejected',
ADD COLUMN `VerifiedBy` INT(11) DEFAULT NULL COMMENT 'Admin ID who verified',
ADD COLUMN `VerificationDate` TIMESTAMP NULL DEFAULT NULL,
ADD COLUMN `VerificationRemark` TEXT DEFAULT NULL COMMENT 'Admin remarks about verification',
ADD COLUMN `AdminRemark` TEXT DEFAULT NULL COMMENT 'Additional admin comments';

