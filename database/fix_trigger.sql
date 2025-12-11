-- Fix the alumni trigger to avoid "table already in use" error
-- Run this script to update the trigger

-- Drop the old trigger
DROP TRIGGER IF EXISTS `assign_alumni_no_on_approval`;

DELIMITER $

-- Create new trigger that sets NEW.alumni_no directly instead of calling UPDATE
CREATE TRIGGER `assign_alumni_no_on_approval` 
BEFORE UPDATE ON `uap_alumni` 
FOR EACH ROW 
BEGIN
    DECLARE grad_year INT;
    DECLARE degree_prog_id INT;
    DECLARE sequence_num INT;
    DECLARE generated_alumni_no VARCHAR(20);
    DECLARE counter_exists INT;
    
    -- Check if status is being changed to 'approved' and alumni_no is not set
    IF NEW.status = 'approved' 
       AND OLD.status != 'approved' 
       AND NEW.alumni_no IS NULL THEN
        
        -- Get academic info
        SELECT year_graduated, degree_program_id 
        INTO grad_year, degree_prog_id
        FROM uap_academic_info
        WHERE alumni_id = NEW.id
        LIMIT 1;
        
        -- Generate alumni number if academic info exists
        IF grad_year IS NOT NULL AND degree_prog_id IS NOT NULL THEN
            -- Check if counter exists for this year and degree
            SELECT COUNT(*) INTO counter_exists 
            FROM uap_alumni_no_counter 
            WHERE year_graduated = grad_year AND degree_program_id = degree_prog_id;
            
            -- Create counter if it doesn't exist
            IF counter_exists = 0 THEN
                INSERT INTO uap_alumni_no_counter (year_graduated, degree_program_id, counter)
                VALUES (grad_year, degree_prog_id, 0);
            END IF;
            
            -- Increment counter
            UPDATE uap_alumni_no_counter 
            SET counter = counter + 1 
            WHERE year_graduated = grad_year AND degree_program_id = degree_prog_id;
            
            -- Get new counter value
            SELECT counter INTO sequence_num 
            FROM uap_alumni_no_counter 
            WHERE year_graduated = grad_year AND degree_program_id = degree_prog_id;
            
            -- Generate alumni number: YEAR + DEGREE_ID + INCREMENT
            -- Format: YYYYDDIIII (Year:4 + DegreeID:2 + Counter:4)
            SET generated_alumni_no = CONCAT(
                grad_year,
                LPAD(degree_prog_id, 2, '0'),
                LPAD(sequence_num, 4, '0')
            );
            
            -- Set the alumni_no directly in the NEW row (no UPDATE needed)
            SET NEW.alumni_no = generated_alumni_no;
        END IF;
    END IF;
END$

DELIMITER ;

-- Test: Now you should be able to update status without errors
-- UPDATE uap_alumni SET status = 'approved' WHERE id = 5;
