# Degree Programs & Alumni Number Update

## Changes Made

### ✅ 1. Created Degree Programs Table
**File:** `database/migrations/002b_create_degree_programs_table.sql`

New reference table for all degree programs:
- **uap_degree_programs** - Stores all available degrees
- Pre-populated with 15 common programs
- Each program has unique ID and code

**Benefits:**
- Alumni select from dropdown (no typos)
- Consistent data across system
- Easy to add new programs
- Better reporting and analytics

### ✅ 2. Updated Alumni Number Format
**Old Format:** `2021-BSIT-0001` (14 characters with dashes)
**New Format:** `202102000**1**` (10 digits, numeric only)

**Format Breakdown:**
```
2021 02 000**1**
│    │  │
│    │  └─ Counter (4 digits): 0001, 0002, 0003...
│    └──── Degree ID (2 digits): 01, 02, 03...
└───────── Year (4 digits): 2021, 2022, 2023...
```

**Examples:**
- `202102000**1**` = 2021, BSIT (ID:2), 1st student
- `202101000**1**` = 2021, BSCS (ID:1), 1st student
- `202210015**0**` = 2022, BSCRIM (ID:10), 150th student

### ✅ 3. Updated Database Structure

#### uap_academic_info
**Before:**
```sql
degree_program VARCHAR(255)  -- Free text
```

**After:**
```sql
degree_program_id INT  -- FK to uap_degree_programs
```

#### uap_alumni_no_counter
**Before:**
```sql
year_graduated YEAR
course_code VARCHAR(10)  -- BSIT, BSCS, etc.
counter INT
```

**After:**
```sql
year_graduated YEAR
degree_program_id INT  -- FK to uap_degree_programs
counter INT
```

### ✅ 4. Updated Stored Procedures

#### generate_alumni_no()
**Before:**
```sql
PROCEDURE generate_alumni_no(
  alumni_id INT,
  degree_program VARCHAR(255),  -- Text input
  year_graduated INT
)
-- Generated: 2021-BSIT-0001
```

**After:**
```sql
PROCEDURE generate_alumni_no(
  alumni_id INT,
  degree_program_id INT,  -- Numeric ID
  year_graduated INT
)
-- Generates: 202102000**1**
```

### ✅ 5. Removed Course Code Function
**Deleted:** `generate_course_code()` function
- No longer needed
- Direct ID lookup is faster
- No string matching required

### ✅ 6. Updated Trigger
**File:** `database/migrations/007_create_alumni_trigger.sql`

Now fetches `degree_program_id` instead of `degree_program` text.

## Migration Order

```
001 → User Roles
002 → Alumni Table
002b → Degree Programs ← NEW
003 → Academic Info (now uses degree_program_id)
004 → Employment Tables
005 → Alumni Number System (updated format)
006 → Procedures (updated logic)
007 → Trigger (updated to use ID)
008-012 → Other tables
```

## Degree Programs Included

| ID | Code | Program Name | College |
|----|------|--------------|---------|
| 1 | BSCS | Computer Science | CLAS |
| 2 | BSIT | Information Technology | CLAS |
| 3 | BSB | Business | CBA |
| 4 | BSBA | Business Administration | CBA |
| 5 | BSED | Secondary Education | COE |
| 6 | BEED | Elementary Education | COE |
| 7 | BSENG | Engineering | COE |
| 8 | BSN | Nursing | CON |
| 9 | BSPSYCH | Psychology | CLAS |
| 10 | BSCRIM | Criminology | CCJE |
| 11 | BSACC | Accountancy | CBA |
| 12 | BSHM | Hospitality Management | CBA |
| 13 | BSTM | Tourism Management | CBA |
| 14 | AB | Arts | CLAS |
| 15 | LLB | Laws | COL |

## How to Add New Degree Programs

```sql
INSERT INTO uap_degree_programs 
(program_code, program_name, college, is_active) 
VALUES 
('BSCE', 'Bachelor of Science in Civil Engineering', 'College of Engineering', 1);
```

## Frontend Changes Needed

### Registration Form
**Before:**
```html
<input type="text" name="course" placeholder="Enter your degree program">
```

**After:**
```html
<select name="degree_program_id" required>
  <option value="">Select Degree Program</option>
  <?php foreach ($degreePrograms as $program): ?>
    <option value="<?= $program['id'] ?>">
      <?= $program['program_name'] ?>
    </option>
  <?php endforeach; ?>
</select>
```

### Controller
```php
// Get degree programs for dropdown
$stmt = $pdo->query("SELECT id, program_code, program_name 
                     FROM uap_degree_programs 
                     WHERE is_active = 1 
                     ORDER BY program_name");
$degreePrograms = $stmt->fetchAll();
```

## Database Queries

### Get alumni with degree info:
```sql
SELECT 
  a.alumni_no,
  a.first_name,
  a.last_name,
  dp.program_code,
  dp.program_name,
  ai.year_graduated
FROM uap_alumni a
JOIN uap_academic_info ai ON a.id = ai.alumni_id
JOIN uap_degree_programs dp ON ai.degree_program_id = dp.id
WHERE a.status = 'approved';
```

### Count by degree:
```sql
SELECT 
  dp.program_code,
  dp.program_name,
  COUNT(*) as total_alumni
FROM uap_alumni a
JOIN uap_academic_info ai ON a.id = ai.alumni_id
JOIN uap_degree_programs dp ON ai.degree_program_id = dp.id
WHERE a.status = 'approved'
GROUP BY dp.id
ORDER BY total_alumni DESC;
```

## Advantages

### 1. Data Consistency
- ✅ No typos in degree names
- ✅ Standardized program names
- ✅ Easy to update program names globally

### 2. Better Alumni Numbers
- ✅ Shorter (10 vs 14 characters)
- ✅ Numeric only (easier to store/index)
- ✅ Faster database operations
- ✅ Better sorting

### 3. Easier Reporting
- ✅ Direct joins (no LIKE queries)
- ✅ Faster aggregations
- ✅ Better analytics

### 4. Scalability
- ✅ Supports up to 99 degree programs
- ✅ Supports 9,999 alumni per year per program
- ✅ Easy to add new programs

## Testing

### Test Alumni Number Generation:
```sql
-- Insert test alumni
INSERT INTO uap_alumni (student_no, email, first_name, last_name, status, role_id)
VALUES ('TEST001', 'test@test.com', 'Test', 'User', 'pending', 3);

SET @alumni_id = LAST_INSERT_ID();

-- Insert academic info
INSERT INTO uap_academic_info (alumni_id, degree_program_id, year_graduated, campus)
VALUES (@alumni_id, 2, 2024, 'Biglang Awa Campus');

-- Approve alumni (trigger should fire)
UPDATE uap_alumni SET status = 'approved' WHERE id = @alumni_id;

-- Check alumni number
SELECT alumni_no FROM uap_alumni WHERE id = @alumni_id;
-- Expected: 202402000**1** (2024 + degree_id:2 + counter:1)
```

## Documentation

- **ALUMNI_NUMBER_FORMAT.md** - Detailed format documentation
- **SCHEMA.md** - Updated database schema
- **migrations/README.md** - Migration guide

## Notes

1. Alumni numbers are **10 digits** (numeric only)
2. Format: **YEAR(4) + DEGREE_ID(2) + COUNTER(4)**
3. Degree programs must be added to `uap_degree_programs` first
4. Alumni select from dropdown (no free text)
5. Numbers are auto-generated on approval
