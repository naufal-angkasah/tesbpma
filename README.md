
# BPMA Exam Platform

An online examination platform built with **Laravel** and **Vue.js** for BPMA.

## Features
- Modern SPA with Vue 3 and TypeScript
- Secure authentication (Laravel Sanctum)
- Dynamic admin panel (categories, news, users)
- Responsive UI with Tailwind CSS
- SweetAlert2 notifications & Lucide icons

## Requirements
- PHP 8.3+
- Composer
- Node.js & npm using node v22+ (npm v10.8+)
- SQLite/MySQL/PostgreSQL

## Installation

1. **Clone the repository**
	```bash
	git clone <your-repo-url>
	cd exam-test-bpma
	```
2. **Install PHP dependencies**
	```bash
	composer install
	```
3. **Install JavaScript dependencies**
	```bash
	npm install
	```
4. **Copy environment file**
	```bash
	cp .env.example .env
	```
5. **Generate application key**
	```bash
	php artisan key:generate
	```

6. **Run database migrations**
	```bash
	php artisan migrate
	```


7. **Link storage**
	```bash
	php artisan storage:link
	```
   

8. **Run development server**
	```bash
	composer run dev
	```

## Usage
- Access the app at [http://127.0.0.1:8000](http://127.0.0.1:8000) after running the server.
- Login/register to access the dashboard and exam features.

## Contributing
Pull requests are welcome! For major changes, please open an issue first to discuss what you would like to change.

## License
This project is licensed under the MIT License.
