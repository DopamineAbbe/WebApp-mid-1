# BabyTrack (Laravel) setup on XAMPP + VS Code

1. Start **Apache** and **MySQL** in XAMPP. In phpMyAdmin create an empty database called `babytrack`.
2. In a terminal (PHP + Composer installed):
   ```
   composer create-project laravel/laravel babytrack
   ```
3. Copy everything from this zip into the `babytrack` folder and choose **Replace** when asked.
4. Open `babytrack/.env` and set:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=babytrack
   DB_USERNAME=root
   DB_PASSWORD=
   MAIL_MAILER=log
   ```
5. Run:
   ```
   php artisan migrate --seed
   php artisan serve
   ```
   Open http://127.0.0.1:8000 and create an account.
6. Reminders: `php artisan babytrack:remind` (emails go to `storage/logs/laravel.log` while MAIL_MAILER=log).
   To run daily, add this line to `routes/console.php` and run `php artisan schedule:work`:
   ```php
   use Illuminate\Support\Facades\Schedule;
   Schedule::command('babytrack:remind')->dailyAt('08:00');
   ```
7. Before real use: replace the sample vaccine schedule and sample clinics in `database/seeders/DatabaseSeeder.php`
   and the ID checklist in `app/Models/ChecklistItem.php` with your country's official information.
