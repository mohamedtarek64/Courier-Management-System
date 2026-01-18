# 🚀 SwiftFlow - Enterprise Courier Management System

![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Livewire](https://img.shields.io/badge/Livewire-4.0-FB70A9?style=for-the-badge&logo=livewire&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)

A modern, full-featured courier and logistics management system built with Laravel 11, featuring real-time tracking, digital signatures, automated billing, and comprehensive reporting.

## ✨ Key Features

### 📦 Shipment Management
- **Real-time Tracking**: Public tracking interface with live status updates
- **Barcode Generation**: Automatic CODE-128 barcode creation for each shipment
- **Smart Routing**: Zone-based pricing and automatic courier assignment
- **Bulk Operations**: Excel import/export for shipments

### ✍️ Digital Proof of Delivery
- **Signature Capture**: HTML5 canvas-based signature pad for delivery confirmation
- **Photo Evidence**: Support for delivery photos (planned)
- **Timestamp Verification**: Automatic GPS coordinates and timestamp logging

### 💰 Financial Management
- **Automated Invoicing**: Monthly corporate client billing with PDF export
- **COD Tracking**: Cash-on-delivery collection and settlement management
- **Multi-currency Support**: Flexible pricing with zone-based calculations
- **Settlement Reports**: Courier commission and COD settlement tracking

### 👥 User Management
- **Role-based Access Control**: Admin, Branch Manager, Courier roles via Spatie Permissions
- **Multi-branch Support**: Hierarchical branch management
- **Courier Performance**: Real-time delivery rate and performance metrics

### 📊 Analytics & Reporting
- **Interactive Dashboards**: Chart.js powered analytics
- **Export Capabilities**: PDF and Excel report generation
- **Audit Logs**: Complete activity tracking for compliance
- **Custom Reports**: Filterable date ranges and status-based reports

### 🔍 Advanced Search
- **Livewire Integration**: Real-time search without page reloads
- **Multi-field Filtering**: Search by tracking number, customer, recipient, status
- **Pagination**: Efficient data loading with Laravel pagination

## 🛠️ Tech Stack

- **Backend**: Laravel 11.x
- **Frontend**: Blade Templates + Alpine.js + Livewire
- **Styling**: TailwindCSS 3.x
- **Database**: MySQL 8.0+
- **PDF Generation**: DomPDF
- **Excel**: Maatwebsite Excel
- **Barcode**: Picqer PHP Barcode Generator
- **Permissions**: Spatie Laravel Permission

## 📋 Requirements

- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL >= 8.0
- Apache/Nginx

## 🚀 Installation

### 1. Clone the Repository
```bash
git clone https://github.com/yourusername/swiftflow.git
cd swiftflow
```

### 2. Install Dependencies
```bash
composer install
npm install
npm run build
```

### 3. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure Database
Edit `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=courier_cms
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Run Migrations & Seeders
```bash
php artisan migrate --seed
```

### 6. Storage Link
```bash
php artisan storage:link
```

### 7. Start Development Server
```bash
php artisan serve
```

Visit: `http://localhost:8000`

## 👤 Default Credentials

### Admin
- Email: `admin@swiftflow.com`
- Password: `password`

### Courier
- Email: `courier@swiftflow.com`
- Password: `password`

## 📁 Project Structure

```
├── app/
│   ├── Http/Controllers/
│   │   ├── ShipmentController.php
│   │   ├── CourierController.php
│   │   ├── InvoiceController.php
│   │   └── ...
│   ├── Models/
│   │   ├── Shipment.php
│   │   ├── DeliveryAttempt.php
│   │   └── ...
│   └── Exports/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── views/
│   │   ├── admin/
│   │   ├── courier/
│   │   └── tracking/
│   └── js/
└── routes/
    └── web.php
```

## 🔐 Security Features

- CSRF Protection
- SQL Injection Prevention
- XSS Protection
- Role-based Authorization
- Activity Logging
- Secure Password Hashing

## 📸 Screenshots

### Admin Dashboard
![Dashboard](docs/screenshots/dashboard.png)

### Shipment Tracking
![Tracking](docs/screenshots/tracking.png)

### Digital Signature
![Signature](docs/screenshots/signature.png)

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 👨‍💻 Author

**Your Name**
- GitHub: [@yourusername](https://github.com/yourusername)
- Email: your.email@example.com

## 🙏 Acknowledgments

- Laravel Community
- Livewire Team
- TailwindCSS Team
- All contributors

---

Made with ❤️ using Laravel
