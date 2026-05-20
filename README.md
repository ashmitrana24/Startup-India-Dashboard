~# Startup India Progress Dashboard 🚀

![Startup India Dashboard Banner](public/assets/img/readme-banner.png)

[![Laravel 12](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel)](https://laravel.com)
[![PHP 8.2+](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php)](https://php.net)
[![Tailwind CSS 4](https://img.shields.io/badge/Tailwind_CSS-4.0-38B2AC?style=for-the-badge&logo=tailwind-css)](https://tailwindcss.com)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg?style=for-the-badge)](LICENSE)

A production-grade, data-driven analytics platform designed to monitor and visualize Startup India's regional and sectoral growth. Built with a focus on high performance, premium aesthetics, and actionable insights.

---

## 🌟 Key Features

### 📊 Comprehensive Analytics

- **State-wise Distribution**: Heatmaps and bar charts showing startup density across 36 Indian states and UTs.
- **Sector Analytics**: Breakdown of startups by industry (FinTech, EdTech, AgriTech, etc.).
- **Funding Timeline**: Multi-year trend analysis of investment patterns.
- **Comparison Engine**: Side-by-side performance metrics for different regions or sectors.
- **AI Insights**: Automated highlights on growth drivers and emerging trends.

### 🔐 Robust Administration

- **Full CRUD Management**: Secure panel to manage startups, sectors, and regional data.
- **Bulk Data Operations**: CSV/Excel upload system for rapid data population.
- **Role-Based Access**: Strict separation between Admin and User capabilities.

### 💎 Premium UI/UX

- **Dual Mode Support**: Native Dark/Light mode with seamless transitions.
- **Glassmorphism Design**: Modern, semi-transparent interface elements.
- **Responsive Layout**: Optimized for Desktop, Tablet, and Mobile devices.
- **Real-time Search**: Global search functionality for instant startup lookups.

### 📄 Export & Reporting

- **PDF Reports**: Professional analytics summaries generated via `dompdf`.
- **Data Export**: Clean CSV exports for external analysis.

---

## 🛠️ Technology Stack

| Layer              | Technology                                   |
| :----------------- | :------------------------------------------- |
| **Backend**        | Laravel 12.x (PHP 8.2+)                      |
| **Frontend**       | Blade Templates, Tailwind CSS 4.0, Alpine.js |
| **Database**       | MySQL 8.0+                                   |
| **Charts**         | Chart.js 4.4                                 |
| **Authentication** | Laravel Breeze                               |
| **Exporting**      | Barryvdh Laravel DomPDF                      |
| **Build Tool**     | Vite                                         |

---

## 🏗️ Architecture & Working

### System Architecture

The project follows the Model-View-Controller (MVC) pattern provided by Laravel, leveraging Eloquent ORM for database interactions and Vite for optimized asset delivery.

```mermaid
graph TD
    User((User/Admin)) -->|Requests| WebServer[Nginx/Apache]
    WebServer -->|Routes| LaravelApp[Laravel 12 Engine]
    LaravelApp -->|Auth| Middleware[Auth/Admin Middleware]
    Middleware -->|Logic| Controllers[Controllers]
    Controllers -->|Queries| Models[Eloquent Models]
    Models -->|Data| MySQL[(MySQL Database)]
    Controllers -->|Renders| Views[Blade + Tailwind Views]
    Views -->|Interacts| JS[Alpine.js + Chart.js]
    Views -->|Output| User
```

### Database Schema

The core data structure is designed for high relational integrity and fast aggregation:

```mermaid
erDiagram
    STATE ||--o{ STARTUP : "hosts"
    SECTOR ||--o{ STARTUP : "categorizes"
    STARTUP ||--o{ FUNDING : "receives"
    USER ||--o{ LOGS : "generates"

    STARTUP {
        string name
        decimal funding_amount
        int founded_year
        string status
    }

    FUNDING {
        decimal amount
        date date
    }
```

---

## 🚀 Getting Started

### Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js & NPM
- MySQL 8.0

### Installation Steps

1. **Clone the Repository**

    ```bash
    git clone https://github.com/ashmitrana24/Startup-India-Dashboard.git
    cd Startup-India-Dashboard
    ```

2. **Install Dependencies**

    ```bash
    composer install
    npm install
    ```

3. **Environment Setup**

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

    _Update `.env` with your database credentials._

4. **Database Migration & Seeding**

    ```bash
    php artisan migrate --seed
    ```

    _The seeder populates the dashboard with real startup data for all 36 Indian states._

5. **Build Assets**

    ```bash
    npm run build
    ```

6. **Start the Server**
    ```bash
    php artisan serve
    ```

---

## 📖 Usage Guide

### Admin Access

- **Default Login**: Access the `/login` route.
- **Admin Panel**: Navigate to `/admin` to manage data and process CSV uploads.

### Generating Reports

- Click the **PDF** icon in the header to download the current view as a professional report.
- Click **CSV** to download raw data for the selected analytics segment.

---

## 🤝 Contributing

1. Fork the Project.
2. Create your Feature Branch (`git checkout -b feature/AmazingFeature`).
3. Commit your Changes (`git commit -m 'Add some AmazingFeature'`).
4. Push to the Branch (`git push origin feature/AmazingFeature`).
5. Open a Pull Request.

---

## 📜 License

Distributed under the MIT License. See `LICENSE` for more information.

---

Built with ❤️ for the Indian Startup Ecosystem.
