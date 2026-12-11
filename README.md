 
# 🛡️ IoT Security & Digital Forensics System

<p align="center">
  <strong>An Intelligent IoT Monitoring, Anomaly Detection & Digital Forensics Platform</strong>
</p>

<p align="center">
  A Laravel-based platform for monitoring IoT devices, collecting sensor readings, identifying abnormal behavior, tracking security incidents, and reviewing digital forensic events.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/Database-SQLite%20%7C%20MySQL-4479A1?style=for-the-badge&logo=sqlite&logoColor=white" alt="Database">
  <img src="https://img.shields.io/badge/Frontend-Blade%20%7C%20JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" alt="Frontend">
  <img src="https://img.shields.io/badge/Status-Development-orange?style=for-the-badge" alt="Development">
</p>

<p align="center">
  <a href="#-overview">Overview</a> •
  <a href="#-features">Features</a> •
  <a href="#-architecture">Architecture</a> •
  <a href="#-installation">Installation</a> •
  <a href="#-project-structure">Structure</a>
</p>

---

## 📌 Overview

The **IoT Security & Digital Forensics System** is a web-based monitoring and analysis platform built with Laravel.

The application focuses on collecting and monitoring IoT sensor readings, tracking connected devices, detecting abnormal readings through an external analysis service, and maintaining a timeline of events for digital forensic review.

It provides a centralized dashboard where users can monitor device activity, review sensor data, inspect security incidents, and view analytical reports.

### 🎯 Main Objectives

- Monitor connected IoT devices.
- Collect and store sensor readings.
- Identify abnormal sensor behavior.
- Integrate with an external analysis and prediction service.
- Generate and track security alerts.
- Maintain a chronological forensic event timeline.
- Present system statistics and reports through a web dashboard.

---

## ✨ Features

### 📊 1. Monitoring Dashboard

- Total registered devices.
- Total collected readings.
- Total detected incidents.
- Average temperature statistics.
- Normal versus anomalous reading statistics.
- Recent sensor readings visualization.
- Temperature prediction and risk information.
- Latest security incidents.

### 📡 2. Device Management

- Display registered IoT devices.
- Add new devices.
- View individual device information.
- Track device connection status.
- Update device activity and last-seen timestamps.
- Identify online and offline devices.

### 🌡️ 3. Sensor Readings

- Receive temperature readings.
- Receive power-related sensor values.
- Store readings in the database.
- Process submitted readings through the analysis service.
- Track reading statuses, including:
  - `Normal`
  - `Anomaly`
  - `Pending`
  - `AI Error`
  - `AI Offline`

### 🚨 4. Incident & Alert Management

- Automatically create alerts when an anomalous reading is detected.
- Associate alerts with readings and devices.
- Store incident messages and severity information.
- Browse and inspect recorded incidents.

### 🔍 5. Digital Forensics Timeline

- Collect recent reading events.
- Collect recent alert events.
- Combine events into one chronological timeline.
- Review system activity for forensic investigation.

### 🤖 6. AI Analysis & Prediction Integration

The Laravel application communicates with an external analysis service through HTTP requests.

The integration includes:

| Service | Purpose |
|---|---|
| `/analyze` | Analyze temperature and power readings |
| `/predict` | Predict temperature and calculate risk information |

The application handles unsuccessful responses and connection failures by recording appropriate reading statuses or using default dashboard prediction values.

> **Note:** The analysis and prediction service is external to the Laravel HTTP controllers. Its implementation, model architecture, and algorithms should be documented separately according to the actual service source code.

### 📈 7. Reports & Statistics

- Total readings.
- Normal readings.
- Anomalous readings.
- Total alerts.
- Anomaly percentage.
- Average temperature.
- Recent reading records.

---

## 🏗️ System Architecture

The following diagram illustrates the main application components and their relationships.

```mermaid
flowchart TD
    U["User"] --> B["Web Browser"]
    B --> L["Laravel Application"]

    L --> D["Dashboard"]
    L --> DM["Device Management"]
    L --> R["Readings Management"]
    L --> I["Incident Management"]
    L --> F["Digital Forensics"]
    L --> RP["Reports"]

    DM --> DB[("Database")]
    R --> DB
    I --> DB
    F --> DB
    RP --> DB
    D --> DB

    R --> AI["External AI Analysis Service"]
    D --> AI

    AI --> R
    AI --> D
```

## 🔄 Reading Analysis Workflow

This diagram represents the reading-processing flow implemented in the Laravel controller.

```mermaid
sequenceDiagram
    actor Device as IoT Device / Client
    participant Laravel
    participant DB as Database
    participant AI as Analysis Service
    participant Alerts as Alert System

    Device->>Laravel: Submit Temperature & Power
    Laravel->>DB: Save Reading as Pending
    DB-->>Laravel: Reading Created

    Laravel->>AI: POST /analyze

    alt Successful Analysis
        AI-->>Laravel: Status & Anomaly Probability
        Laravel->>DB: Update Reading
        alt Anomaly Detected
            Laravel->>Alerts: Create Security Alert
            Alerts->>DB: Store Alert
        end
    else Analysis Failed
        AI-->>Laravel: Error / No Response
        Laravel->>DB: Set AI Error or AI Offline
    end

    Laravel-->>Device: Processing Result
```

## 🔍 Digital Forensics Workflow

```mermaid
flowchart TD
    A["System Activity"] --> B["Sensor Readings"]
    A --> C["Security Alerts"]

    B --> D["Collect Recent Events"]
    C --> D

    D --> E["Merge Events"]
    E --> F["Sort by Timestamp"]
    F --> G["Forensic Timeline"]
    G --> H["Review & Investigation"]
```

## 🧰 Technology Stack

| Technology | Role |
|---|---|
| PHP 8.3+ | Backend Programming |
| Laravel 13 | Web Application Framework |
| Blade | Server-side View Templates |
| JavaScript | Client-side Functionality |
| CSS | Interface Styling |
| Vite | Frontend Asset Build Tool |
| SQLite / MySQL | Database Support |
| Composer | PHP Dependency Management |
| NPM | JavaScript Dependency Management |
| Git & GitHub | Version Control |

---

## 📂 Project Structure

```text
project_MAth301/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── DashboardController.php
│   │       ├── DeviceController.php
│   │       ├── ForensicController.php
│   │       ├── IncidentController.php
│   │       ├── ReadingController.php
│   │       └── ReportController.php
│   │
│   ├── Models/
│   │   ├── Alert.php
│   │   ├── Device.php
│   │   ├── Reading.php
│   │   └── User.php
│   │
│   └── Providers/
│       └── AppServiceProvider.php
│
├── bootstrap/
│
├── config/
│
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
│
├── public/
│   ├── css/
│   │   └── theme.css
│   ├── index.php
│   └── favicon.ico
│
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── auth/
│       ├── components/
│       ├── dashboard/
│       ├── devices/
│       ├── forensic/
│       ├── incidents/
│       ├── readings/
│       └── reports/
│
├── routes/
│   ├── web.php
│   └── console.php
│
├── storage/
├── tests/
│
├── .env.example
├── artisan
├── composer.json
├── composer.lock
├── package.json
├── vite.config.js
└── README.md
```

---

## ⚙️ Installation & Setup

Follow these steps to run the Laravel application locally.

### 1. Requirements

Make sure the following tools are installed:

- PHP 8.3 or newer.
- Composer.
- Node.js and NPM.
- MySQL or SQLite.
- Git.

### 2. Clone the Repository

```bash
git clone https://github.com/osaad8256-sketch/System_IOT_Security-.git
```

```bash
cd System_IOT_Security-
```

### 3. Install Dependencies

Install PHP dependencies:

```bash
composer install
```

Install frontend dependencies:

```bash
npm install
```

### 4. Configure Environment

Create your local environment file:

```bash
cp .env.example .env
```

On Windows, you can copy `.env.example` and rename the copy to `.env`.

Generate the Laravel application key:

```bash
php artisan key:generate
```

### 5. Database Configuration

Configure your database connection in `.env`.

For SQLite:

```env
DB_CONNECTION=sqlite
```

Make sure the SQLite database file exists locally.

For MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=iot_security
DB_USERNAME=root
DB_PASSWORD=
```

Run migrations:

```bash
php artisan migrate
```

### 6. Build Frontend Assets

```bash
npm run build
```

### 7. Start Laravel

```bash
php artisan serve
```

Open your browser:

```text
http://127.0.0.1:8000
```

---

## 🤖 External Analysis Service

The Laravel controllers currently use the following local service address:

```text
http://127.0.0.1:8001
```

The expected operations are:

| HTTP Method | Endpoint | Description |
|---|---|---|
| POST | `/analyze` | Analyze submitted sensor readings |
| POST | `/predict` | Generate temperature prediction and risk information |

The analysis service must be running and accessible from the Laravel application for these integrations to work.

**Important:** The current controller code uses a local address. For deployment, update the service URL to the actual reachable host and port. Do not assume `127.0.0.1` refers to another server or container.

---

## 🔐 Security Considerations

Security is essential in an IoT monitoring and forensic platform.

- Never upload `.env` files.
- Never commit database credentials or API secrets.
- Validate incoming sensor data.
- Restrict access to administrative operations.
- Keep Laravel and dependencies updated.
- Protect device communication endpoints.
- Use HTTPS in production.
- Apply suitable authentication and authorization controls.
- Preserve event timestamps and records for forensic review.
- Avoid exposing sensitive system information in error responses.

---

## 🧪 Testing

Run the Laravel test suite:

```bash
php artisan test
```

Clear application caches when troubleshooting:

```bash
php artisan optimize:clear
```

---

## 🖥️ Screenshots

Screenshots of the application can be added here.

Suggested screenshots:

| Screenshot | Description |
|---|---|
| Dashboard | System statistics and monitoring |
| Devices | Registered IoT devices |
| Readings | Sensor reading records |
| Incidents | Security alerts and incidents |
| Forensics | Chronological event timeline |
| Reports | Reading and anomaly statistics |

Example:

```markdown
![Dashboard](screenshots/dashboard.png)
```

---

## 🚀 Future Improvements

Potential improvements for future versions:

- Configurable analysis service URL.
- Enhanced device authentication.
- Real-time IoT monitoring.
- Advanced anomaly detection.
- Expanded forensic reporting.
- Exportable investigation reports.
- More comprehensive automated tests.
- Role-based access control.
- Improved API documentation.

---

## 🤝 Contributing

Contributions and suggestions are welcome.

1. Fork the repository.
2. Create a feature branch.
3. Implement your changes.
4. Commit your changes.
5. Open a Pull Request.

---

## 👨‍💻 Author

**Osama**

GitHub: [@osaad8256-sketch](https://github.com/osaad8256-sketch)

Project Repository:

[System IoT Security](https://github.com/osaad8256-sketch/System_IOT_Security-)

---

<p align="center">
  <strong>🛡️ IoT Security & Digital Forensics System</strong>
  <br>
  Built with Laravel, PHP, and modern web technologies.
  <br><br>
  <sub>Monitoring • Anomaly Detection • Incident Tracking • Digital Forensics</sub>
</p>
