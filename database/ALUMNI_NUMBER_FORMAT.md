# Alumni Number Format Documentation

## New Format: YEAR + DEGREE_ID + INCREMENT

### Format Structure
```
YYYYDDIIII
```

Where:
- **YYYY** = 4-digit graduation year (e.g., 2021, 2022, 2023)
- **DD** = 2-digit degree program ID (padded with leading zero)
- **IIII** = 4-digit incremental counter (padded with leading zeros)

### Examples

| Year | Degree | Degree ID | Counter | Alumni Number |
|------|--------|-----------|---------|---------------|
| 2021 | BSIT | 2 | 1 | **202102000**1 |
| 2021 | BSIT | 2 | 2 | **202102000**2 |
| 2021 | BSCS | 1 | 1 | **202101000**1 |
| 2022 | BSBA | 4 | 1 | **202204000**1 |
| 2023 | BSN | 8 | 15 | **202308001**5 |
| 2024 | BSCRIM | 10 | 100 | **202410010**0 |

## Degree Program IDs

| ID | Code | Program Name |
|----|------|--------------|
| 1 | BSCS | Bachelor of Science in Computer Science |
| 2 | BSIT | Bachelor of Science in Information Technology |
| 3 | BSB | Bachelor of Science in Business |
| 4 | BSBA | Bachelor of Science in Business Administration |
| 5 | BSED | Bachelor of Secondary Education |
| 6 | BEED | Bachelor of Elementary Education |
| 7 | BSENG | Bachelor of Science in Engineering |
| 8 | BSN | Bachelor of Science in Nursing |
| 9 | BSPSYCH | Bachelor of Science in Psychology |
| 10 | BSCRIM | Bachelor of Science in Criminology |
| 11 | BSACC | Bachelor of Science in Accountancy |
| 12 | BSHM | Bachelor of Science in Hospitality Management |
| 13 | BSTM | Bachelor of Science in Tourism Management |
| 14 | AB | Bachelor of Arts |
| 15 | LLB | Bachelor of Laws |

## How It Works

### 1. Alumni Registration
```
Student registers with:
- Year Graduated: 2021
- Degree Program: BSIT (ID: 2)
```

### 2. Admin Approval
```
Admin approves alumni
Status: pending → approved
```

### 3. Trigger Fires
```sql
TRIGGER: assign_alumni_no_on_approval
↓
Calls: generate_alumni_no(alumni_id, degree_program_id, year_graduated)
```

### 4. Number Generation
```
1. Check counter for year=2021, degree_id=2
2. If not exists, create with counter=0
3. Increment counter: 0 → 1
4. Generate number: 2021 + 02 + 0001 = 202102000**1**
5. Update alumni record
```

### 5. Result
```
Alumni Number: 202102000**1**
```

## Database Tables

### uap_degree_programs
Stores all available degree programs
```sql
CREATE TABLE uap_degree_programs (
  id INT PRIMARY KEY,
  program_code VARCHAR(10),
  program_name VARCHAR(255),
  college VARCHAR(255),
  is_active TINYINT(1)
);
```

### uap_academic_info
Links alumni to degree program
```sql
CREATE TABLE uap_academic_info (
  id INT PRIMARY KEY,
  alumni_id INT,
  degree_program_id INT,  -- FK to uap_degree_programs
  year_graduated YEAR,
  campus ENUM(...)
);
```

### uap_alumni_no_counter
Tracks sequence numbers
```sql
CREATE TABLE uap_alumni_no_counter (
  id INT PRIMARY KEY,
  year_graduated YEAR,
  degree_program_id INT,  -- FK to uap_degree_programs
  counter INT,
  UNIQUE KEY (year_graduated, degree_program_id)
);
```

## Stored Procedure

```sql
PROCEDURE generate_alumni_no(
  p_alumni_id INT,
  p_degree_program_id INT,
  p_year_graduated INT
)
BEGIN
  -- Check/create counter
  -- Increment counter
  -- Generate: YEAR + DEGREE_ID + COUNTER
  -- Update alumni record
END
```

## Advantages of New Format

### 1. **Shorter Numbers**
- Old: `2021-BSIT-0001` (14 characters)
- New: `202102000**1**` (10 digits)

### 2. **Numeric Only**
- Easier to store as BIGINT
- Faster database indexing
- Better for sorting

### 3. **No String Matching**
- Old system used LIKE queries for course codes
- New system uses direct ID lookup

### 4. **Scalable**
- Supports up to 99 degree programs
- Supports up to 9,999 alumni per year per program

### 5. **Unique & Sequential**
- Guaranteed unique per year + degree combination
- Sequential numbering within each group

## Migration from Old Format

If you have existing alumni with old format (`2021-BSIT-0001`):

```sql
-- Parse old format and convert
UPDATE uap_alumni a
JOIN uap_academic_info ai ON a.id = ai.alumni_id
SET a.alumni_no = CONCAT(
  ai.year_graduated,
  LPAD(ai.degree_program_id, 2, '0'),
  LPAD(SUBSTRING_INDEX(a.alumni_no, '-', -1), 4, '0')
)
WHERE a.alumni_no LIKE '____-____-____';
```

## Validation

### Check if alumni number is valid:
```sql
SELECT 
  alumni_no,
  LENGTH(alumni_no) = 10 AS is_valid_length,
  alumni_no REGEXP '^[0-9]{10}$' AS is_numeric,
  SUBSTRING(alumni_no, 1, 4) AS year,
  SUBSTRING(alumni_no, 5, 2) AS degree_id,
  SUBSTRING(alumni_no, 7, 4) AS sequence
FROM uap_alumni
WHERE alumni_no IS NOT NULL;
```

## Queries

### Get alumni by year and degree:
```sql
SELECT a.*, dp.program_name
FROM uap_alumni a
JOIN uap_academic_info ai ON a.id = ai.alumni_id
JOIN uap_degree_programs dp ON ai.degree_program_id = dp.id
WHERE ai.year_graduated = 2021
  AND ai.degree_program_id = 2
ORDER BY a.alumni_no;
```

### Count alumni per degree per year:
```sql
SELECT 
  ai.year_graduated,
  dp.program_code,
  dp.program_name,
  COUNT(*) as total_alumni,
  MAX(CAST(SUBSTRING(a.alumni_no, 7, 4) AS UNSIGNED)) as last_sequence
FROM uap_alumni a
JOIN uap_academic_info ai ON a.id = ai.alumni_id
JOIN uap_degree_programs dp ON ai.degree_program_id = dp.id
WHERE a.alumni_no IS NOT NULL
GROUP BY ai.year_graduated, dp.id
ORDER BY ai.year_graduated DESC, dp.program_code;
```

## Notes

1. **Alumni number is auto-generated** - Never manually insert
2. **Format is fixed** - Always 10 digits
3. **Degree programs must exist** - Add to uap_degree_programs first
4. **Counter is per year+degree** - Each combination has its own sequence
5. **Numbers are permanent** - Once assigned, never change
