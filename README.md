# Skills Management System

A comprehensive Skills Management module built with Laravel 11 and Filament v4, featuring clean architecture, domain-driven design, and extensive testing.

## Features

### Core Functionality

- **Skills CRUD Management** with advanced filtering, sorting, and grouping
- **Multi-step Wizard Form** for creating/editing skills
- **Custom Archive Action** with logging and notifications
- **Real-time Database Notifications** for skill create/update operations
- **Category Sync Service** to fetch categories from external API
- **Comprehensive Widgets** showing statistics and summaries
- **Rich Infolist View** with markdown rendering and file previews

### Technical Highlights

- Filament v4 with authentication scaffolding
- Clean architecture with domain-driven folder structure
- Custom Filament Cluster for Skills module
- PEST testing framework with 20+ tests
- Database notifications system
- External API integration
- File upload handling
- Markdown editor with preview
- Alpine.js character counter

## Installation

1. Clone the repository
2. Install dependencies:
```bash
composer install
npm install
```

3. Configure environment:
```bash
cp .env.example .env
php artisan key:generate
```

4. Run migrations:
```bash
php artisan migrate
```

5. Seed the database with test data:
```bash
php artisan db:seed
```

Or run migrations and seeding together:
```bash
php artisan migrate:fresh --seed
```

This will create:
- **5 users** (including admin@example.com and demo@example.com)
- **20 skills** across different categories (19 active, 1 inactive)
- **15 skill categories**

6. Start development server:
```bash
php artisan serve
```

7. Access Filament panel:
```
URL: http://localhost:8000/admin
Email: admin@example.com
Password: password
```

## Module Structure

### Skills Cluster
```
app/Filament/Clusters/Skills/
├── SkillsCluster.php
├── Resources/
│   ├── SkillResource.php
│   ├── Actions/
│   │   └── ArchiveSkillAction.php
│   ├── Pages/
│   │   ├── CreateSkill.php
│   │   ├── EditSkill.php
│   │   ├── ListSkills.php
│   │   ├── ViewSkill.php
│   │   └── ManageSkillCategories.php
│   ├── Schemas/
│   │   ├── SkillForm.php
│   │   └── SkillInfolist.php
│   └── Tables/
│       └── SkillsTable.php
└── Widgets/
    ├── TotalSkillsWidget.php
    └── AverageProficiencyWidget.php
```

### Models & Services
```
app/
├── Models/
│   └── Skill.php
├── Observers/
│   └── SkillObserver.php
└── Services/
    └── CategorySyncService.php
```

### Database
```
database/
├── migrations/
│   ├── create_skills_table.php
│   ├── create_skill_categories_table.php
│   └── create_notifications_table.php
└── factories/
    └── SkillFactory.php
```

## Skill Model Fields

- `name` (string, required, unique) - Skill name
- `category` (string, required) - Category (Technical, Soft Skills, Management, Design, Other)
- `proficiency_level` (integer, nullable, 1-5) - Skill proficiency level
- `is_active` (boolean, default true) - Active status
- `description` (markdown, nullable) - Rich text description
- `attachments` (json, nullable) - Multiple file uploads
- `tags` (json, nullable) - Skill tags
- `notes` (text, nullable) - Additional notes with character counter

## Features Breakdown

### 1. List Page
- Search by name and category
- Sort by any column
- Filter by category, proficiency level, and active status
- Group skills by category
- Toggle active/inactive status inline
- Custom archive action
- Tabs for All/Active/Inactive skills
- Badge colors for categories and proficiency levels

### 2. Form (Wizard)
- **Step 1: Basic Information**
  - Name (required, unique)
  - Category selection
  - Proficiency level (conditional - only for Technical category)
  - Active toggle

- **Step 2: Description & Details**
  - Markdown editor for description
  - Tags repeater (add multiple tags)

- **Step 3: Attachments & Notes**
  - Multiple file uploads (max 5)
  - Notes with Alpine.js character counter (max 1000 chars)

### 3. View Page (Infolist)
- Organized sections with collapsible panels
- Markdown-rendered description
- Tags displayed as badges
- Attachments with file previews
- Metadata section with timestamps
- Color-coded category badges
- Proficiency level badges

### 4. Custom Actions
- **ArchiveSkillAction**: Sets `is_active` to false with confirmation
  - Requires confirmation
  - Logs operation to Laravel log
  - Sends success notification
  - Only visible for active skills

### 5. Widgets
- **TotalSkillsWidget**: Shows total, active, and inactive skills count
- **AverageProficiencyWidget**: Shows average proficiency, technical skills count, and high proficiency count

### 6. Category Sync Service
- Fetches categories from https://api.publicapis.org/entries
- Inserts missing categories into `skill_categories` table
- Accessible via custom Filament page "Manage Categories"
- Shows sync results with inserted/existing counts
- Logs all operations

### 7. Database Notifications
- Automatic notifications on skill creation
- Automatic notifications on skill updates (when name, category, or status changes)
- Stored in database for persistence
- Visible in Filament notification panel

## Testing

Run all tests:
```bash
php artisan test
```

Run skill-specific tests:
```bash
php artisan test --filter=Skill
```

### Test Coverage

**SkillValidationTest** (8 tests):
- Name is required
- Name must be unique
- Category is required
- Proficiency level can be null
- Proficiency level accepts values 1-5
- is_active defaults to true
- Tags are stored as array
- Attachments are stored as array

**ArchiveSkillActionTest** (5 tests):
- Archive action sets is_active to false
- Archive action logs the operation
- Only active skills can be archived
- Archived skills are excluded from active filter
- Archive preserves other attributes

**SkillSummaryCalculationTest** (7 tests):
- Total skills count is accurate
- Average proficiency is calculated correctly
- Average proficiency excludes null values
- Skills can be grouped by category
- Active skills summary is accurate
- High proficiency skills count is accurate
- Category summary shows correct counts

## Seeded Data

The database seeders provide comprehensive test data:

### Users (5 total)
- **Admin User**: admin@example.com / password
- **Demo User**: demo@example.com / password
- **3 Random Users**: Generated with faker

### Skills (20 total)
Includes realistic skills across multiple categories:

**Technical Skills (15):**
- Backend: PHP (5/5), Laravel (5/5), Filament (4/5)
- Database: MySQL (5/5), PostgreSQL (4/5), Redis (4/5)
- DevOps: Docker (4/5), Git (5/5), AWS (3/5)
- API: RESTful API Design (5/5), GraphQL (3/5, archived)
- Frontend: Vue.js (3/5), TailwindCSS (4/5)
- Testing: PHPUnit/PEST (4/5)
- Search: Elasticsearch (3/5)

**Management Skills (1):**
- Agile/Scrum (4/5)

**Soft Skills (3):**
- Technical Documentation
- Code Review
- Problem Solving
- Team Collaboration

**Design Skills (1):**
- TailwindCSS (4/5)

### Skill Categories (15)
- Web Development
- Mobile Development
- Database
- DevOps
- Cloud Computing
- Machine Learning
- Data Science
- Cybersecurity
- UI/UX Design
- Project Management
- Quality Assurance
- Business Analysis
- Communication
- Leadership
- Problem Solving

### Features Demonstrated by Seed Data
- ✅ Skills with markdown descriptions (headers, lists, bold)
- ✅ Multiple tags per skill
- ✅ Various proficiency levels (1-5 and null)
- ✅ Both active and inactive skills
- ✅ Rich notes explaining skill usage
- ✅ Skills across all category types
- ✅ Realistic professional experience data

## Technologies Used

- Laravel 11
- Filament v4
- PHP 8.2+
- SQLite (development)
- PEST Testing Framework
- Alpine.js (for character counter)
- TailwindCSS (via Filament)

## API Integration

The CategorySyncService integrates with the Public APIs project:
- Endpoint: https://api.publicapis.org/entries
- Extracts unique category names
- Stores in local database
- Prevents duplicates

## License

MIT License
