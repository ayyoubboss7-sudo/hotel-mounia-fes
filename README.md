# Hôtel Mounia Fès — Hotel Website

A Laravel-based website for Hôtel Mounia in Fès, showcasing the hotel, accommodation options, services, and contact information through a responsive web experience.

## Overview

The website provides visitors with an overview of Hôtel Mounia, lets them explore room types and hotel services, and offers a contact form for inquiries. Room booking is directed to the hotel's external Booking.com page.

## Features

- Hotel homepage with visual presentation and featured content
- Hotel information and introduction page
- Rooms and suites listing, including:
    - Single Room
    - Double or Twin Room
    - Triple Room
    - Junior Suite
    - Senior Suite
    - Deluxe Suite
- Services page highlighting wellness and hammam, restaurant, evening venues, and practical hotel amenities
- Contact page with validated contact form
- Contact messages stored in the database
- Basic anti-spam honeypot and request throttling for the contact endpoint
- Responsive layouts and image fallbacks
- External booking link to Booking.com

## Pages

| Route       | Page            |
| ----------- | --------------- |
| `/`         | Home            |
| `/rooms`    | Rooms & Suites  |
| `/services` | Services        |
| `/hotel`    | About the Hotel |
| `/contact`  | Contact form    |

## Tech Stack

- PHP 8.2+
- Laravel 12
- Blade
- HTML, CSS, JavaScript
- Bootstrap 5
- Tailwind CSS 4
- Sass
- Vite
- MySQL or another Laravel-supported database configuration

## Installation & Setup

### Prerequisites

- PHP 8.2 or newer
- Composer
- Node.js and npm
- A database configured for Laravel

### 1. Clone the repository

```bash
git clone <repository-url>
cd <project-folder>
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` to configure your database and other environment settings.

### 4. Run database migrations

```bash
php artisan migrate
```

### 5. Install frontend dependencies and build assets

```bash
npm install
npm run build
```

### 6. Start the local server

```bash
php artisan serve
```

Open the local URL provided by Laravel in your browser.

For frontend development with Vite, run:

```bash
npm run dev
```

## Contact Form

The contact form validates submitted fields and saves messages to the application's database. The contact submission route includes request throttling and a honeypot field as basic spam protection.

## Images

The site supports local hotel and room images in the public images directories, with fallback images used where configured. Add project screenshots below if desired.

## License

This project is provided for portfolio and demonstration purposes. Add a license file if you intend to distribute it under a specific open-source license.

## 🖥️ Aperçu du projet

### Page d'accueil

![Homepage](screenshots/home.png)

### Services

![Services](screenshots/services.png)

### Galerie

![Contact](screenshots/contact.png)

### l'hotel

![Hotel](screenshots/hotel.png)

### Chambre

![Chambre](screenshots/chambre.png)
