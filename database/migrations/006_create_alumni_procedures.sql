-- Migration: Create stored procedures for alumni number generation
-- Description: Procedures to generate and manage alumni numbers

-- Drop existing procedures if they exist
DROP PROCEDURE IF EXISTS `generate_alumni_no`;
DROP PROCEDURE IF EXISTS `manual_generate_alumni_numbers`;

DELIMITER $$

-- Procedure to generate alumni number for a single alumni
-- New Format: YEAR + DEGREE_ID + INCREMENT
-- Example: 202110001 (2021 + degree_id:1 + counter:0001)
CREATE PROCEDURE `generate_alumni_no` (
    IN `p_alumni_id` INT, 
    IN `p_degree_program_id` INT, 
    IN `p_year_graduated` INT
)
BEGIN
    DECLARE sequence_num INT;
    DECLARE generated_alumni_no VARCHAR(20);
    DECLARE counter_exists INT;
    
    -- Check if counter exists for this year and degree
    SELECT COUNT(*) INTO counter_exists 
    FROM uap_alumni_no_counter 
    WHERE year_graduated = p_year_graduated AND degree_program_id = p_degree_program_id;
    
    -- Create counter if it doesn't exist
    IF counter_exists = 0 THEN
        INSERT INTO uap_alumni_no_counter (year_graduated, degree_program_id, counter)
        VALUES (p_year_graduated, p_degree_program_id, 0);
    END IF;
    
    -- Increment counter
    UPDATE uap_alumni_no_counter 
    SET counter = counter + 1 
    WHERE year_graduated = p_year_graduated AND degree_program_id = p_degree_program_id;
    
    -- Get new counter value
    SELECT counter INTO sequence_num 
    FROM uap_alumni_no_counter 
    WHERE year_graduated = p_year_graduated AND degree_program_id = p_degree_program_id;
    
    -- Generate alumni number: YEAR + DEGREE_ID + INCREMENT
    -- Format: YYYYDDIIII (Year:4 + DegreeID:2 + Counter:4)
    SET generated_alumni_no = CONCAT(
        p_year_graduated,
        LPAD(p_degree_program_id, 2, '0'),
        LPAD(sequence_num, 4, '0')
    );
    
    -- Update alumni record
    UPDATE uap_alumni 
    SET alumni_no = generated_alumni_no 
    WHERE id = p_alumni_id;
END$$

-- Procedure to batch generate alumni numbers
CREATE PROCEDURE `manual_generate_alumni_numbers` ()
BEGIN
    DECLARE done INT DEFAULT FALSE;
    DECLARE alumni_id INT;
    DECLARE grad_year YEAR;
    DECLARE degree_prog_id INT;
    
    -- Cursor for all approved alumni without alumni numbers
    DECLARE cur CURSOR FOR 
        SELECT a.id, ai.year_graduated, ai.degree_program_id 
        FROM uap_alumni a 
        JOIN uap_academic_info ai ON a.id = ai.alumni_id 
        WHERE a.status = 'approved' AND a.alumni_no IS NULL;
    
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;
    
    OPEN cur;
    
    read_loop: LOOP
        FETCH cur INTO alumni_id, grad_year, degree_prog_id;
        
        IF done THEN
            LEAVE read_loop;
        END IF;
        
        -- Generate alumni number for this record
        CALL generate_alumni_no(alumni_id, degree_prog_id, grad_year);
    END LOOP;
    
    CLOSE cur;
END$$

DELIMITER ;
