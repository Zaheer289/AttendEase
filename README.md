# AttendEase

A smart, location-aware attendance tracking system that uses browser geolocation to verify check-ins, provides gamified leaderboards to boost engagement, and delivers interactive analytics for educators via Chart.js-powered dashboards. Designed and developed collaboratively by a team of four engineers.

---

## Team & My Role

- **Team:** 4 software engineers
- **Developer:** Zaheer Syed Ahmed (primary contributor for the items below)

My contributions (Full‑Stack Developer):

- **Geolocation Integration:** Integrated the browser Geolocation API to securely capture and validate user coordinates for location-based check-ins.
- **Frontend & Dashboard Design:** Led UI/UX for the student and staff dashboards; implemented interactive charts and visualizations using Chart.js and responsive CSS for accessibility.
- **Backend API Design:** Designed and implemented RESTful endpoints to process attendance, handle appeals, and serve real-time leaderboard data.

---

## Key Features

- **Location-Based Check-Ins:** Verify attendance automatically using browser geolocation and configurable distance thresholds.
- **Interactive Dashboards:** Attendance trends, per-course statistics, and historical views powered by Chart.js.
- **Gamified Leaderboards:** Real-time rankings to incentivize student engagement and attendance.
- **Appeals Workflow:** Users can submit, track, and resolve attendance disputes via a dedicated appeals API and UI.

---

## Architecture & Tech Stack

- **Frontend:** HTML5, CSS3, JavaScript, Chart.js, Web Geolocation API
- **Backend:** PHP (existing codebase; REST endpoints implemented in PHP) — can be adapted to Node.js / Spring Boot if re-platforming
- **Database:** MySQL / MariaDB
- **Dev & Build Tools:** Composer (PHP deps), npm (frontend packages), Bootstrap

---

## Getting Started (Local Development)

### Prerequisites

- PHP 8.0+ and the PHP PDO MySQL extension
- MySQL or MariaDB
- Composer (for PHP dependencies)
- Node.js (v18+) and npm (for optional frontend packages)

### Quick Setup

```bash
git clone [https://github.com/Zaheer289/AttendEase.git](https://github.com/Zaheer289/AttendEase.git)
cd AttendEase
```

**Install frontend packages** (optional, used for cropping/profile tools and cookies):
```bash
npm install
```

**Configure Environment Variables:**
For security purposes, database credentials are externalized. You will need to configure your local environment variables before running the application by locating the `.env.template` file, duplicating it to `.env`, and updating the variables with your local MySQL credentials (`DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`).

```bash
cp .env.template .env
```

**Initialize the database schema and seed data:** 
(Run provided SQL scripts or use your local dump)
```sql
# Example: use mysql client or GUI to run schema.sql
mysql -u root -p AttendEase < sql/schema.sql
```

**Start a local PHP server for development:**
```bash
php -S localhost:8000
# Then open http://localhost:8000/ in your browser
```

---

## Key Engineering Highlights

- Implemented robust, server-validated geolocation-based check-ins that compare reported coordinates against scheduled location coordinates and a configurable radius.
- Built a responsive analytics dashboard with Chart.js for instructors to monitor attendance patterns and course engagement.
- Designed RESTful APIs to support appeals submission, status tracking, and leaderboard queries; endpoints follow consistent request/response structure and use prepared statements server-side.
- Improved UX with client-side validations, accessibility-focused styles, and modular frontend components.

---
