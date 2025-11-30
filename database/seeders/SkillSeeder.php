<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            [
                'name' => 'PHP',
                'category' => 'Technical',
                'proficiency_level' => 5,
                'is_active' => true,
                'description' => '# PHP Development

Expert-level PHP development with 8+ years of experience. Proficient in:
- Object-oriented programming
- Design patterns (MVC, Repository, Factory)
- Modern PHP 8.x features
- Performance optimization',
                'tags' => [
                    ['tag' => 'Backend'],
                    ['tag' => 'Server-side'],
                    ['tag' => 'OOP'],
                ],
                'notes' => 'Used extensively in Laravel, Symfony, and custom framework development.',
            ],
            [
                'name' => 'Laravel',
                'category' => 'Technical',
                'proficiency_level' => 5,
                'is_active' => true,
                'description' => '# Laravel Framework

Master-level Laravel development with comprehensive experience across all versions 8-11.

## Key Areas:
- Eloquent ORM and advanced queries
- Queue management and job processing
- Event-driven architecture
- API development with sanctum/passport
- Testing with PHPUnit and PEST',
                'tags' => [
                    ['tag' => 'Framework'],
                    ['tag' => 'Backend'],
                    ['tag' => 'PHP'],
                    ['tag' => 'MVC'],
                ],
                'notes' => 'Built 20+ production applications using Laravel framework.',
            ],
            [
                'name' => 'Filament',
                'category' => 'Technical',
                'proficiency_level' => 4,
                'is_active' => true,
                'description' => '# Filament Admin Panel

Advanced Filament v3/v4 development for rapid admin panel creation.

**Expertise includes:**
- Custom resources and pages
- Advanced form components
- Complex table filters and actions
- Widget development
- Custom themes',
                'tags' => [
                    ['tag' => 'Admin Panel'],
                    ['tag' => 'Laravel'],
                    ['tag' => 'TALL Stack'],
                ],
                'notes' => 'Recently completed a complex Skills Management system with Filament v4.',
            ],
            [
                'name' => 'MySQL',
                'category' => 'Technical',
                'proficiency_level' => 5,
                'is_active' => true,
                'description' => '# MySQL Database

Expert in MySQL database design, optimization, and administration.

- Schema design and normalization
- Complex queries and stored procedures
- Performance tuning and indexing
- Replication and clustering
- Backup and recovery strategies',
                'tags' => [
                    ['tag' => 'Database'],
                    ['tag' => 'SQL'],
                    ['tag' => 'Backend'],
                ],
                'notes' => 'Managed databases with 10M+ records and optimized query performance.',
            ],
            [
                'name' => 'PostgreSQL',
                'category' => 'Technical',
                'proficiency_level' => 4,
                'is_active' => true,
                'description' => '# PostgreSQL Database

Strong PostgreSQL experience with advanced features like JSONB, full-text search, and window functions.',
                'tags' => [
                    ['tag' => 'Database'],
                    ['tag' => 'SQL'],
                    ['tag' => 'Advanced'],
                ],
                'notes' => 'Used in enterprise-level applications requiring advanced database features.',
            ],
            [
                'name' => 'Redis',
                'category' => 'Technical',
                'proficiency_level' => 4,
                'is_active' => true,
                'description' => '# Redis Cache & Queue

Proficient in Redis for caching, session management, and queue systems.

- Cache strategies (write-through, write-behind)
- Pub/Sub messaging
- Rate limiting
- Session storage',
                'tags' => [
                    ['tag' => 'Caching'],
                    ['tag' => 'Queue'],
                    ['tag' => 'NoSQL'],
                ],
                'notes' => 'Implemented Redis to improve application performance by 70%.',
            ],
            [
                'name' => 'Docker',
                'category' => 'Technical',
                'proficiency_level' => 4,
                'is_active' => true,
                'description' => '# Docker Containerization

Experienced in containerizing applications with Docker and Docker Compose.

**Skills:**
- Writing optimized Dockerfiles
- Multi-stage builds
- Container orchestration
- Volume management
- Networking',
                'tags' => [
                    ['tag' => 'DevOps'],
                    ['tag' => 'Containers'],
                    ['tag' => 'Infrastructure'],
                ],
                'notes' => 'Set up Docker environments for 15+ projects with consistent deployment.',
            ],
            [
                'name' => 'Git',
                'category' => 'Technical',
                'proficiency_level' => 5,
                'is_active' => true,
                'description' => '# Git Version Control

Expert-level Git usage with advanced workflows.

- Branching strategies (Git Flow, GitHub Flow)
- Rebasing and cherry-picking
- Conflict resolution
- Git hooks and automation
- Code review practices',
                'tags' => [
                    ['tag' => 'Version Control'],
                    ['tag' => 'DevOps'],
                    ['tag' => 'Collaboration'],
                ],
                'notes' => 'Lead Git workflows across distributed teams with 20+ developers.',
            ],
            [
                'name' => 'RESTful API Design',
                'category' => 'Technical',
                'proficiency_level' => 5,
                'is_active' => true,
                'description' => '# RESTful API Development

Extensive experience designing and implementing RESTful APIs.

## Best Practices:
- Resource-based design
- Proper HTTP methods and status codes
- Versioning strategies
- Authentication (OAuth, JWT)
- Rate limiting and throttling
- API documentation with OpenAPI/Swagger',
                'tags' => [
                    ['tag' => 'API'],
                    ['tag' => 'REST'],
                    ['tag' => 'Backend'],
                    ['tag' => 'Integration'],
                ],
                'notes' => 'Built APIs serving 100K+ requests daily with 99.9% uptime.',
            ],
            [
                'name' => 'Vue.js',
                'category' => 'Technical',
                'proficiency_level' => 3,
                'is_active' => true,
                'description' => '# Vue.js Framework

Solid understanding of Vue.js 3 with Composition API.

- Component architecture
- State management (Pinia)
- Routing
- API integration',
                'tags' => [
                    ['tag' => 'Frontend'],
                    ['tag' => 'JavaScript'],
                    ['tag' => 'SPA'],
                ],
                'notes' => 'Used in several TALL stack projects with Livewire.',
            ],
            [
                'name' => 'TailwindCSS',
                'category' => 'Design',
                'proficiency_level' => 4,
                'is_active' => true,
                'description' => '# TailwindCSS

Expert in utility-first CSS with TailwindCSS for rapid UI development.

- Custom configurations
- Component extraction
- Responsive design
- Dark mode implementation',
                'tags' => [
                    ['tag' => 'CSS'],
                    ['tag' => 'Frontend'],
                    ['tag' => 'UI'],
                ],
                'notes' => 'All recent projects use TailwindCSS for consistent and maintainable styling.',
            ],
            [
                'name' => 'Testing (PHPUnit/PEST)',
                'category' => 'Technical',
                'proficiency_level' => 4,
                'is_active' => true,
                'description' => '# Automated Testing

Strong testing skills with PHPUnit and PEST frameworks.

**Testing Types:**
- Unit tests
- Feature tests
- Integration tests
- API tests
- Database tests

Committed to TDD principles and maintaining high test coverage.',
                'tags' => [
                    ['tag' => 'Testing'],
                    ['tag' => 'Quality'],
                    ['tag' => 'TDD'],
                ],
                'notes' => 'Maintain 80%+ code coverage across all major projects.',
            ],
            [
                'name' => 'AWS',
                'category' => 'Technical',
                'proficiency_level' => 3,
                'is_active' => true,
                'description' => '# Amazon Web Services

Working knowledge of core AWS services:

- EC2 for compute
- RDS for databases
- S3 for storage
- CloudFront for CDN
- Lambda for serverless
- CloudWatch for monitoring',
                'tags' => [
                    ['tag' => 'Cloud'],
                    ['tag' => 'DevOps'],
                    ['tag' => 'Infrastructure'],
                ],
                'notes' => 'Deployed and managed production applications on AWS infrastructure.',
            ],
            [
                'name' => 'Agile/Scrum',
                'category' => 'Management',
                'proficiency_level' => 4,
                'is_active' => true,
                'description' => '# Agile & Scrum Methodology

Experienced in Agile development practices and Scrum framework.

- Sprint planning and execution
- Daily standups
- Retrospectives
- Story estimation
- Backlog grooming',
                'tags' => [
                    ['tag' => 'Methodology'],
                    ['tag' => 'Project Management'],
                    ['tag' => 'Teamwork'],
                ],
                'notes' => 'Worked in Scrum teams for 5+ years across multiple organizations.',
            ],
            [
                'name' => 'Technical Documentation',
                'category' => 'Soft Skills',
                'proficiency_level' => null,
                'is_active' => true,
                'description' => '# Technical Documentation

Strong ability to create clear, comprehensive technical documentation including:

- API documentation
- Architecture diagrams
- User guides
- Code comments
- README files
- Wiki pages',
                'tags' => [
                    ['tag' => 'Documentation'],
                    ['tag' => 'Communication'],
                    ['tag' => 'Writing'],
                ],
                'notes' => 'Documentation helps onboard new developers and reduce knowledge silos.',
            ],
            [
                'name' => 'Code Review',
                'category' => 'Soft Skills',
                'proficiency_level' => null,
                'is_active' => true,
                'description' => '# Code Review & Mentoring

Experienced in conducting thorough code reviews focusing on:

- Code quality and standards
- Performance implications
- Security considerations
- Best practices
- Knowledge sharing',
                'tags' => [
                    ['tag' => 'Quality'],
                    ['tag' => 'Mentoring'],
                    ['tag' => 'Collaboration'],
                ],
                'notes' => 'Review 50+ pull requests monthly, providing constructive feedback.',
            ],
            [
                'name' => 'Problem Solving',
                'category' => 'Soft Skills',
                'proficiency_level' => null,
                'is_active' => true,
                'description' => '# Analytical Problem Solving

Strong analytical and problem-solving abilities with a systematic approach to debugging and optimization.',
                'tags' => [
                    ['tag' => 'Critical Thinking'],
                    ['tag' => 'Analysis'],
                    ['tag' => 'Debugging'],
                ],
                'notes' => 'Resolved complex production issues saving thousands in potential revenue loss.',
            ],
            [
                'name' => 'Team Collaboration',
                'category' => 'Soft Skills',
                'proficiency_level' => null,
                'is_active' => true,
                'description' => '# Team Collaboration

Excellent collaboration skills working with:

- Cross-functional teams
- Remote distributed teams
- Stakeholders and product owners
- Design and QA teams',
                'tags' => [
                    ['tag' => 'Teamwork'],
                    ['tag' => 'Communication'],
                    ['tag' => 'Remote'],
                ],
                'notes' => 'Successfully collaborated across 3 time zones in distributed teams.',
            ],
            [
                'name' => 'Elasticsearch',
                'category' => 'Technical',
                'proficiency_level' => 3,
                'is_active' => true,
                'description' => '# Elasticsearch

Good understanding of Elasticsearch for search and analytics.

- Full-text search
- Aggregations
- Index management
- Query DSL',
                'tags' => [
                    ['tag' => 'Search'],
                    ['tag' => 'NoSQL'],
                    ['tag' => 'Analytics'],
                ],
                'notes' => 'Implemented search functionality for e-commerce platform with 50K+ products.',
            ],
            [
                'name' => 'GraphQL',
                'category' => 'Technical',
                'proficiency_level' => 3,
                'is_active' => false,
                'description' => '# GraphQL API

Basic to intermediate GraphQL knowledge.

- Schema design
- Resolvers
- Queries and mutations
- N+1 problem solutions',
                'tags' => [
                    ['tag' => 'API'],
                    ['tag' => 'Query Language'],
                    ['tag' => 'Backend'],
                ],
                'notes' => 'Currently not using, but maintained skills through side projects. Archived for now.',
            ],
        ];

        foreach ($skills as $skillData) {
            Skill::create($skillData);
        }
    }
}
