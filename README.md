# SpeedGo

A ride-sharing app for Lebanon, built as a final year university project. It has a customer app, a driver app and a backend that connects them.

## Features

**Customer app**
- Register and log in with a phone number and password
- Choose pickup, drop-off and extra stops on Google Maps
- See the route and get a fare estimate
- Book a ride now or schedule it for later
- View ride history, edit the profile and manage emergency contacts

**Driver app**
- See ride requests and accept or reject them
- Update the status of current rides
- Send the driver's location to the backend, by GPS or manually

**Backend**
- REST API with token login (Laravel Sanctum)
- Fare estimates based on the route distance from the Google Directions API

## Built with

| Part | Technology |
|---|---|
| Mobile apps | Flutter, Dart |
| State management | BLoC (customer app) |
| Backend | PHP 8.2, Laravel 12, Sanctum |
| Database | MySQL |
| Maps | Google Maps, Places and Directions APIs |

## Project structure

```
speedgo_customer_app/   Flutter app for customers
speedgo_driver_app/     Flutter app for drivers
speedgo-backend/        Laravel API
```

## Setup

You need Flutter, PHP 8.2 or newer, Composer, MySQL and your own Google Maps API key. **Never commit your key.**

### 1. Backend

```bash
cd speedgo-backend
composer install
cp .env.example .env
php artisan key:generate
```

Set your database details and `GOOGLE_MAPS_API_KEY` in `.env`, then run:

```bash
php artisan migrate --seed
php artisan serve --host=0.0.0.0
```

The seeder adds test accounts with fake phone numbers. See [RUN_SEEDER_GUIDE.md](RUN_SEEDER_GUIDE.md).

### 2. Backend address in the apps

The apps use a fixed local address (`http://192.168.10.60:8000`). Search for `192.168.10` in both `lib` folders and replace it with your computer's address.

### 3. Customer app

- **Android:** add `GOOGLE_MAPS_API_KEY=your_key` to `speedgo_customer_app/android/local.properties`
- **iOS:** create `speedgo_customer_app/ios/Flutter/Secrets.xcconfig` with the line `GOOGLE_MAPS_API_KEY=your_key`

```bash
cd speedgo_customer_app
flutter pub get
flutter run --dart-define=GOOGLE_MAPS_API_KEY=your_key
```

### 4. Driver app

```bash
cd speedgo_driver_app
flutter pub get
flutter run
```

## Known limitations

- On a new database, the migrations need reordering: one changes the `rides` table before it is created.
- Phone verification codes are created, but not sent by SMS.
- Ride ratings are not finished in the customer app.
