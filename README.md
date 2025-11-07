# Frame Works 2.0 — Laravel + Filament Prototype

A comprehensive film distribution management system built with Laravel 11 and Filament 3, combining CRM, Rights Management, Sales/Aggregation, and Royalty tracking.

## 🎯 Features

### Core Modules

- **Film Catalog** - Complete film metadata management with versions, people, and assets
- **CRM** - Companies, contacts, leads, and activity tracking
- **Rights & Contracts** - Territory/media/window management with price tiers
- **Sales & Aggregation** - Avails generation, platform submissions, release calendars
- **Traffic/Deliverables** - Delivery orders, QC checklists, invoices
- **Royalty & Revenue** - Report import, allocation to rightsholders, statement generation
- **Rightsholder Portal** - Separate panel for rightsholders to view their films and statements
- **API Layer** - REST API with Sanctum authentication
- **AI Stubs** - Placeholders for future automation features

## 🚀 Quick Start

### Prerequisites

- PHP 8.2+
- Composer
- MySQL
- Redis (for queues)
- Node.js & NPM

### Installation

1. **Clone and install dependencies:**
   ```bash
   composer install
   npm install
   ```

2. **Set up environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Configure database in `.env`:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=frameworks
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

4. **Run migrations and seed:**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

5. **Link storage:**
   ```bash
   php artisan storage:link
   ```

6. **Build assets:**
   ```bash
   npm run build
   # or for development:
   npm run dev
   ```

7. **Start the server:**
   ```bash
   php artisan serve
   ```

8. **Start queue worker (in another terminal):**
   ```bash
   php artisan queue:work
   ```

### Default Login Credentials

- **Admin:** admin@example.com / password
- **Sales:** sales@example.com / password
- **Finance:** finance@example.com / password
- **Rightsholder:** rh@example.com / password

## 📁 Project Structure

```
app/
├── Filament/
│   ├── Resources/          # Filament resources
│   └── Pages/              # Custom pages
├── Models/                 # Eloquent models
├── Jobs/                   # Background jobs
├── Services/              # Business logic services
└── ...

database/
├── migrations/             # Database migrations
├── seeders/                # Database seeders
└── factories/              # Model factories
```

## 🗄️ Database Schema

### Core Entities

- **films** - Film catalog with metadata
- **film_versions** - Different cuts/editions
- **people** - Directors, cast, producers
- **assets** - Posters, stills, masters, subtitles

### CRM

- **companies** - Distributors, aggregators, platforms
- **contacts** - People at companies
- **leads** - Sales pipeline
- **activities** - Calls, emails, meetings

### Rights & Contracts

- **contracts** - Agreements with counterparties
- **rights_grants** - Territory/media/window grants
- **price_tiers** - Pricing rules

### Sales & Aggregation

- **platforms** - Distribution platforms
- **avails** - Availability reports
- **submissions** - Platform submissions
- **release_calendars** - Release planning
- **releases** - Actual releases

### Traffic

- **delivery_orders** - Deliverable tracking
- **invoices** - Billing

### Royalty & Revenue

- **rightsholders** - Revenue recipients
- **royalty_reports** - Platform reports
- **royalty_lines** - Individual revenue lines
- **allocations** - Rightsholder allocations
- **statements** - Rightsholder statements (PDFs)

## 👥 Roles & Permissions

The system uses Spatie Laravel Permission with the following roles:

- **Admin** - Full access
- **Sales** - Films (read), Leads (CRUD), Submissions, Avails
- **Rights** - Contracts, Rights Grants, Price Tiers
- **Traffic** - Delivery Orders, Assets
- **Finance** - Royalty Reports, Allocations, Statements
- **Rightsholder** - Limited portal access (own films & statements)

## 🔧 Key Workflows

### Generate Avails
1. Navigate to Films → Select a film
2. Use "Generate Avails" action
3. Choose territories, media types, price tier
4. System generates CSV/XLS file

### Royalty Import → Allocation
1. Upload royalty report CSV/XLS
2. System parses report (background job)
3. Creates royalty lines
4. Run allocation job to split by rightsholder shares
5. Generate statements (PDFs)

### Submission Workflow
1. Create submission for film + platform
2. Pre-fill from film metadata
3. Validate required fields
4. Export template or mark as submitted

## 📡 API Endpoints

API routes are prefixed with `/api/v1` and require Sanctum token authentication.

Key endpoints:
- `GET /api/v1/films` - List films
- `GET /api/v1/films/{id}` - Film details
- `GET /api/v1/films/{id}/rights` - Rights grants
- `POST /api/v1/royalties/reports` - Upload royalty report
- `GET /api/v1/rightsholders/{id}/statements` - Get statements

## 🎨 Filament Panels

### Admin Panel (`/admin`)
Full access panel for internal users with all resources.

### Rightsholder Portal (`/rightsholder`)
Limited access panel for rightsholders:
- View their films
- Download statements
- Update payment details

## 🔄 Background Jobs

- `ParseRoyaltyReportJob` - Parses uploaded royalty reports
- `AllocateRoyaltiesJob` - Allocates revenue to rightsholders
- `GenerateStatementJob` - Creates PDF statements

## 📅 Scheduled Tasks

Configured in `app/Console/Kernel.php`:
- Nightly: Upcoming rights expiries email
- Hourly: Stuck deliveries check
- Weekly: Regenerate analytics aggregates

## 🧪 Testing

```bash
php artisan test
```

## 📝 Development Notes

### Adding New Resources

1. Create migration: `php artisan make:migration create_xxx_table`
2. Create model: `php artisan make:model Xxx`
3. Create Filament resource: `php artisan make:filament-resource Xxx --generate`
4. Add to navigation in `AdminPanelProvider`

### Adding Relation Managers

```bash
php artisan make:filament-relation-manager FilmResource people name
```

## 🚧 TODO / Next Steps

- [ ] Complete all Filament resources with full forms
- [ ] Implement avails generation workflow
- [ ] Create royalty parsing jobs
- [ ] Build statement PDF templates
- [ ] Set up Rightsholder Portal panel
- [ ] Create custom pages (Sales Board, Rights Calendar, Analytics)
- [ ] Implement API endpoints
- [ ] Add factories and comprehensive seeders
- [ ] Set up scheduled tasks
- [ ] Add AI service stubs

## 📄 License

MIT

## 👤 Author

Frame Works Development Team
