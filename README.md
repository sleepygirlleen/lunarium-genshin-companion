# 🌙 Lunarium — Genshin Impact Companion

**Explore Teyvat, Play, and Discover.**

Lunarium is a fan-made Genshin Impact companion website designed to help players explore character information and enjoy casual mini-games inspired by the world of Teyvat.

## ✨ Overview

Lunarium aims to provide a simple and enjoyable platform for Genshin Impact players. It combines a character database with interactive gaming experiences in one place.

## 🎮 Features

### Character Database
- Browse Genshin Impact characters.
- View character details and information.
- Explore characters based on their attributes, such as element, nation, weapon, and rarity.

### Casual Mini-Games
*Planned and under development.*

- **Who's That Character?** — Guess the character based on images or clues.
- **Element Quiz** — Test your knowledge of character elements.
- **Character Memory** — Challenge your memory by matching character cards.

### User Account
*Planned and under development.*

- User registration and authentication.
- Personal game statistics.
- Game history and leaderboard.

## 🛠️ Tech Stack

Lunarium is developed using:

- **Backend:** Laravel (PHP)
- **Database:** MySQL
- **Frontend:** Blade Templates, Tailwind CSS
- **Interactivity:** JavaScript

## 🚀 Installation

Follow these steps to run Lunarium locally.

### Prerequisites

Make sure you have installed:

- PHP
- Composer
- Node.js and npm
- MySQL
- Git

### Setup

1. Clone the repository:

   ```bash
   git clone https://github.com/sleepygirlleen/lunarium-genshin-companion.git
   ```

2. Navigate to the project directory:

   ```bash
   cd lunarium-genshin-companion
   ```

3. Install PHP dependencies:

   ```bash
   composer install
   ```

4. Create your environment file:

   ```bash
   cp .env.example .env
   ```

5. Generate the application key:

   ```bash
   php artisan key:generate
   ```

6. Configure your database credentials in the `.env` file.

7. Run database migrations:

   ```bash
   php artisan migrate
   ```

8. Install frontend dependencies:

   ```bash
   npm install
   ```

9. Start the frontend development server:

   ```bash
   npm run dev
   ```

10. Start the Laravel development server:

    ```bash
    php artisan serve
    ```

Open `http://127.0.0.1:8000` in your browser.

## 📌 Project Status

Lunarium is currently under development. New features and improvements will be added progressively.

## ⚠️ Disclaimer

Lunarium is an unofficial, fan-made project and is not affiliated with, endorsed by, or associated with HoYoverse.

Genshin Impact and all related characters, names, and assets belong to their respective owners. This project is created for educational and entertainment purposes.

---

Made with 🌙 by [sleepygirlleen](https://github.com/sleepygirlleen)
