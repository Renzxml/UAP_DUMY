# Partner System Requirements

## Introduction

The Partner System allows external companies and organizations to register as partners, get approved by admins, and post job opportunities for alumni. Partners have limited posting capabilities (3 jobs per month) and their own dedicated portal.

## Glossary

- **Partner**: An external company or organization that posts job opportunities
- **Job Posting**: A job opportunity posted by a partner
- **Monthly Quota**: Maximum number of job postings allowed per partner per month (3)
- **Partner Portal**: Dedicated interface for partners to manage their job postings
- **Admin**: System administrator who approves/rejects partner applications

## Requirements

### Requirement 1: Partner Registration

**User Story:** As a company representative, I want to apply as a partner so that I can post job opportunities for alumni.

#### Acceptance Criteria

1. WHEN a guest visits the careers page, THE System SHALL display an "Apply as Partner" option
2. WHEN a guest clicks "Apply as Partner", THE System SHALL display a registration form
3. THE Partner Registration Form SHALL require company name, email, contact person, phone number, company type, industry, and message
4. WHEN a guest submits the partner application, THE System SHALL create a pending partner account with status 'pending'
5. WHEN a partner application is submitted, THE System SHALL send a confirmation email to the applicant

### Requirement 2: Partner Approval Workflow

**User Story:** As an admin, I want to review and approve partner applications so that only legitimate companies can post jobs.

#### Acceptance Criteria

1. WHEN an admin views the partner management page, THE System SHALL display all pending partner applications
2. THE Admin Interface SHALL show partner details including company name, contact info, and application date
3. WHEN an admin approves a partner, THE System SHALL update partner status to 'approved'
4. WHEN an admin approves a partner, THE System SHALL generate login credentials for the partner
5. WHEN a partner is approved, THE System SHALL send an approval email with login credentials
6. WHEN an admin rejects a partner, THE System SHALL update partner status to 'rejected'
7. WHEN a partner is rejected, THE System SHALL send a rejection email with reason

### Requirement 3: Partner Authentication

**User Story:** As an approved partner, I want to log in to my partner portal so that I can manage my job postings.

#### Acceptance Criteria

1. WHEN a partner visits the login page, THE System SHALL provide a partner login option
2. WHEN a partner enters valid credentials, THE System SHALL authenticate and redirect to partner dashboard
3. THE System SHALL create a session with role 'partner' for authenticated partners
4. WHEN a partner logs in, THE System SHALL display their remaining monthly job posting quota
5. IF a partner account is not approved, THE System SHALL deny login with appropriate message

### Requirement 4: Job Posting Management

**User Story:** As a partner, I want to post job opportunities so that alumni can apply for positions at my company.

#### Acceptance Criteria

1. WHEN a partner accesses their dashboard, THE System SHALL display current job postings count and monthly quota
2. THE Partner Dashboard SHALL show "Add Job Posting" button IF monthly quota is not exceeded
3. WHEN a partner clicks "Add Job Posting", THE System SHALL display job posting form
4. THE Job Posting Form SHALL require job title, description, requirements, salary range, location, and employment type
5. WHEN a partner submits a job posting, THE System SHALL validate against monthly quota
6. IF monthly quota is exceeded, THE System SHALL reject the posting with error message
7. IF quota is available, THE System SHALL create the job posting with status 'active'
8. WHEN a job posting is created, THE System SHALL increment the partner's monthly posting count

### Requirement 5: Monthly Quota Management

**User Story:** As a system, I want to enforce monthly posting limits so that partners don't spam job postings.

#### Acceptance Criteria

1. THE System SHALL limit each partner to 3 job postings per calendar month
2. WHEN a new month begins, THE System SHALL reset all partners' monthly posting counts to zero
3. THE Partner Dashboard SHALL display remaining quota as "X of 3 jobs remaining this month"
4. WHEN a partner reaches their quota, THE System SHALL disable the "Add Job Posting" button
5. THE System SHALL track posting count per partner per month in database

### Requirement 6: Partner Job Management

**User Story:** As a partner, I want to manage my posted jobs so that I can update or remove outdated positions.

#### Acceptance Criteria

1. THE Partner Dashboard SHALL display all job postings created by the partner
2. WHEN a partner views their jobs, THE System SHALL show job title, status, posted date, and view count
3. THE Partner SHALL be able to edit their own job postings
4. THE Partner SHALL be able to deactivate their own job postings
5. THE Partner SHALL NOT be able to delete job postings (only deactivate)
6. WHEN a partner edits a job, THE System SHALL update the job without affecting quota

### Requirement 7: Partner Profile Management

**User Story:** As a partner, I want to update my company profile so that alumni see current information.

#### Acceptance Criteria

1. THE Partner Portal SHALL provide a profile management page
2. THE Partner SHALL be able to update company name, contact person, phone, and company description
3. THE Partner SHALL NOT be able to change email address (requires admin approval)
4. WHEN a partner updates their profile, THE System SHALL save changes immediately
5. THE System SHALL display updated information on all active job postings

### Requirement 8: Email Notifications

**User Story:** As a partner, I want to receive email notifications so that I stay informed about my application and account status.

#### Acceptance Criteria

1. WHEN a partner submits an application, THE System SHALL send a confirmation email
2. WHEN an admin approves a partner, THE System SHALL send an approval email with login credentials
3. WHEN an admin rejects a partner, THE System SHALL send a rejection email
4. WHEN a partner's monthly quota resets, THE System SHALL send a notification email
5. ALL partner emails SHALL use professional templates from email_templates folder

### Requirement 9: Admin Partner Management

**User Story:** As an admin, I want to manage partners so that I can maintain quality control.

#### Acceptance Criteria

1. THE Admin Panel SHALL display all partners with their status (pending, approved, rejected, suspended)
2. THE Admin SHALL be able to suspend an approved partner
3. WHEN a partner is suspended, THE System SHALL deactivate all their job postings
4. THE Admin SHALL be able to reactivate a suspended partner
5. THE Admin SHALL be able to view partner statistics (total jobs posted, active jobs, etc.)
6. THE Admin SHALL be able to adjust a partner's monthly quota if needed

### Requirement 10: Public Job Display

**User Story:** As an alumni or guest, I want to view partner job postings so that I can find employment opportunities.

#### Acceptance Criteria

1. THE Careers Page SHALL display all active job postings from approved partners
2. EACH job posting SHALL show company name, job title, location, and posted date
3. WHEN a user clicks a job posting, THE System SHALL display full job details
4. THE Job Details Page SHALL show company profile and contact information
5. THE System SHALL track view counts for each job posting
6. ONLY jobs from approved partners with status 'active' SHALL be displayed publicly
