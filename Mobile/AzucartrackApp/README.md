# Azucartrack Mobile

React Native / Expo test client for the Laravel farm worker API.

This project is separate from `AzucartrackWeb`.

## Test Account

- Username: `worker`
- Phone: `09987654321`
- Password: `worker123`

## Expo Go API URL

Edit `src/config.js` when needed:

- Expo Go on your phone: `http://192.168.1.6:8000/api`
- Android emulator: `http://10.0.2.2:8000/api`
- iOS simulator: `http://127.0.0.1:8000/api`
- Physical phone: `http://YOUR_COMPUTER_LAN_IP:8000/api`

For Expo Go on your phone, start Laravel from `AzucartrackWeb` with:

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

## Run

```bash
npm install
npm start
```

Then scan the QR code using Expo Go.

For an Android emulator:

```bash
npm run android
```
