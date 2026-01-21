# Linktree Clone

A Linktree clone built with Laravel 12, allowing users to create a personal page with multiple links that can be shared with a single URL.

## Features

- User authentication (Register/Login)
- Social login (Google, GitHub)
- Create, edit, and delete links
- Public profile page with shareable URL (`/{username}`)
- User dashboard
- Profile management

## Requirements

- PHP >= 8.2
- Composer
- Node.js & npm
- MySQL

## Installation

1. **Clone the repository**

   ```bash
   git clone <repository-url>
   cd linktree
   ```

2. **Install PHP dependencies**

   ```bash
   composer install
   ```

3. **Install Node.js dependencies**

   ```bash
   npm install
   ```

4. **Environment setup**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure the database**

   Update your `.env` file with your database credentials:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=linktree
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Configure Social Login (Optional)**

   To enable Google and GitHub login, add the following to your `.env` file:

   ```env
   GOOGLE_CLIENT_ID=your-google-client-id
   GOOGLE_CLIENT_SECRET=your-google-client-secret
   GOOGLE_REDIRECT_URI=http://localhost:8000/login/google/callback

   GITHUB_CLIENT_ID=your-github-client-id
   GITHUB_CLIENT_SECRET=your-github-client-secret
   GITHUB_REDIRECT_URI=http://localhost:8000/login/github/callback
   ```

7. **Run database migrations**

   ```bash
   php artisan migrate
   ```

8. **Seed the database (Optional)**

   ```bash
   php artisan db:seed
   ```

   This creates a test user:
   - Email: `test@example.com`

## Running the Application

**Development mode (recommended):**

```bash
composer dev
```

This starts the Laravel server, queue worker, and Vite dev server concurrently.

**Or run services separately:**

```bash
# Terminal 1 - Laravel server
php artisan serve

# Terminal 2 - Vite dev server
npm run dev

# Terminal 3 - Queue worker (if needed)
php artisan queue:listen
```

The application will be available at `http://localhost:8000`

## Building for Production

```bash
npm run build
```

## Running Tests

```bash
composer test
```

Or directly with Pest:

```bash
php artisan test
```

## Tech Stack

- **Backend:** Laravel 12
- **Frontend:** Blade templates with Tailwind CSS 4
- **Build Tool:** Vite
- **Testing:** Pest
- **Social Auth:** Laravel Socialite

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
