# 💬 PHP Social Messenger

![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?style=flat-square&logo=mysql&logoColor=white)
![jQuery](https://img.shields.io/badge/jQuery-3.6-0769AD?style=flat-square&logo=jquery&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-4-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![No Composer](https://img.shields.io/badge/composer-not_needed-lightgrey?style=flat-square)
![License](https://img.shields.io/badge/license-MIT-green?style=flat-square)

**PHP Social Messenger** is a one-to-one **chat web app** written in plain **PHP**, **MySQL** and **jQuery/AJAX**. Users sign up, find each other with a live search, chat in a near real-time conversation view, edit or delete their messages, block people and manage their own profile. Every action goes through a small **JSON API** (`api/`) that comes with its own browsable **API documentation page**. No framework, no Composer, no build step — a clear reference project for learning classic PHP + AJAX architecture.

![Chat conversation](./screenshots/chat.jpg)

## 📑 Table of Contents

- [Features](#-features)
- [Screenshots](#-screenshots)
- [How to Use](#-how-to-use)
- [Getting Started](#-getting-started)
- [API](#-api)
- [Project Structure](#-project-structure)
- [Tech Stack](#-tech-stack)
- [Contributing](#-contributing)
- [License](#-license)
- [Connect with Me](#-connect-with-me)

## ✨ Features

- 🔐 **Sign up & log in** — live "already taken" checks for email and username, password show/hide toggle, passwords stored with `password_hash()` (bcrypt).
- 👥 **Contact list** — every other user, sorted by the latest conversation, with an **unread-message badge** per contact; refreshes every second.
- 🔍 **Live search** — filter contacts by full name or username, matches highlighted as you type.
- ⚡ **Near real-time chat** — the conversation polls the API every second; opening a chat marks incoming messages as read.
- ✏️ **Message actions** — **copy** any message, **edit** or **delete** your own, delete messages you received, or **clear** the whole conversation.
- 🚫 **Block / unblock** — a blocked user sees a "You are blocked!" banner and the server refuses their messages.
- 👤 **Profiles** — view the other person's profile (avatar, email, username, join date) and edit your own name, avatar and password.
- 🖼️ **Avatar upload** — JPG / PNG / GIF, checked to be a real image, the old file is removed on change.
- 📖 **Built-in API docs** — `api/doc.php` documents every endpoint with parameters and example responses.
- 🛡️ **Safe by default** — prepared statements everywhere, escaped output in the UI, users can only delete messages from their own conversations.
- 📱 **Responsive** — the same layout works on phones and desktops.

## 📸 Screenshots

| Login | Sign up |
| :---: | :---: |
| ![Login](./screenshots/login.jpg) | ![Sign up](./screenshots/signup.jpg) |
| **Wrong password** | **Username already taken** |
| ![Login error](./screenshots/login-error.jpg) | ![Username taken](./screenshots/signup-taken.jpg) |
| **Contacts with unread badge** | **Live search** |
| ![Contacts](./screenshots/contacts.jpg) | ![Live search](./screenshots/search.jpg) |
| **Conversation** | **Message menu (copy / edit / delete)** |
| ![Conversation](./screenshots/chat.jpg) | ![Message menu](./screenshots/message-menu.jpg) |
| **Chat menu (profile / clear / block)** | **Contact profile** |
| ![Chat menu](./screenshots/chat-menu.jpg) | ![Contact profile](./screenshots/view-profile.jpg) |
| **Edit your profile** | **Blocked by the other user** |
| ![Edit profile](./screenshots/profile.jpg) | ![Blocked](./screenshots/blocked.jpg) |
| **Logout confirmation** | **API documentation** |
| ![Logout](./screenshots/logout.jpg) | ![API documentation](./screenshots/api-docs.jpg) |

### 📱 Mobile

| Login | Sign up | Contacts | Conversation |
| :---: | :---: | :---: | :---: |
| <img src="./screenshots/mobile-login.jpg" alt="Mobile login" width="180"> | <img src="./screenshots/mobile-signup.jpg" alt="Mobile sign up" width="180"> | <img src="./screenshots/mobile-contacts.jpg" alt="Mobile contacts" width="180"> | <img src="./screenshots/mobile-chat.jpg" alt="Mobile conversation" width="180"> |
| **Message menu** | **Contact profile** | **Edit profile** | **Blocked** |
| <img src="./screenshots/mobile-message-menu.jpg" alt="Mobile message menu" width="180"> | <img src="./screenshots/mobile-view-profile.jpg" alt="Mobile contact profile" width="180"> | <img src="./screenshots/mobile-profile.jpg" alt="Mobile edit profile" width="180"> | <img src="./screenshots/mobile-blocked.jpg" alt="Mobile blocked" width="180"> |
| **Wrong password** | **Username taken** | **Live search** | **API docs** |
| <img src="./screenshots/mobile-login-error.jpg" alt="Mobile login error" width="180"> | <img src="./screenshots/mobile-signup-taken.jpg" alt="Mobile username taken" width="180"> | <img src="./screenshots/mobile-search.jpg" alt="Mobile live search" width="180"> | <img src="./screenshots/mobile-api-docs.jpg" alt="Mobile API docs" width="180"> |

## 🧭 How to Use

1. **Log in** with a demo account (below) or **sign up** for a new one.
2. The **contacts** page lists everyone else. A yellow badge shows how many unread messages a contact has sent you. Type in the search box to filter by name or username.
3. Click a contact to open the **conversation**. Type a message and press the send button.
4. Click the **⋮** next to a message to **copy**, **edit** (your own) or **delete** it.
5. Click the **⋮** in the chat header to **view the profile**, **clear** the conversation, or **block / unblock** the user.
6. On the contacts page, the **☰** button opens **Edit Profile** (name, avatar, new password) and the **⇥** button logs you out.

### Demo accounts

`database.sql` seeds seven users that share the password **`IQBOLSHOH`**, plus a sample conversation between `iqbolshoh` and `client`.

| Username | Password |
| --- | --- |
| `iqbolshoh` | `IQBOLSHOH` |
| `client` | `IQBOLSHOH` |
| `user_3` … `user_7` | `IQBOLSHOH` |

> Change or remove these accounts before putting the app online.

## 🚀 Getting Started

### Requirements

- PHP **7.4+** (PHP 8.x recommended) with the **mysqli** extension
- MySQL **5.7+** or MariaDB **10.3+**
- Any web server (Apache, Nginx, XAMPP/WAMP/MAMP) or PHP's built-in server
- An internet connection — Bootstrap, Font Awesome, jQuery and SweetAlert2 load from CDNs on the main pages

### 1️⃣ Clone the repository

```bash
git clone https://github.com/Iqbolshoh/php-social-messenger.git
cd php-social-messenger
```

### 2️⃣ Create the database

`database.sql` creates a database named `social_messenger_db` (only if it does not exist yet — an existing database is never dropped) with the `users`, `messages` and `block_users` tables and the demo data:

```bash
mysql -u root -p < database.sql
```

### 3️⃣ Configure the connection

Edit the four constants at the top of `config.php`, or set them as environment variables:

| Constant / env var | Default |
| --- | --- |
| `DB_SERVER` | `localhost` |
| `DB_USERNAME` | `root` |
| `DB_PASSWORD` | *(empty)* |
| `DB_NAME` | `social_messenger_db` |

### 4️⃣ Run it

```bash
php -S localhost:8000
```

Or copy the folder into your server's web root (`htdocs`, `www`, …).

### 5️⃣ Open it in your browser

<http://localhost:8000> — you will be redirected to the login page.

## 🔌 API

All endpoints live in `api/`, answer with JSON (`status`, `message`, `data`) and use the PHP session for authentication. Open **`/api/doc.php`** in the browser for the full documentation with examples.

| Endpoint | Method | Purpose |
| --- | --- | --- |
| `auth/login.php` | POST | Log in with `username` + `password` |
| `auth/signup.php` | POST | Create an account (`full_name`, `email`, `username`, `password`) |
| `auth/logout.php` | GET | Destroy the session |
| `auth/check_availability.php` | POST | Is this `email` / `username` already taken? |
| `auth/check_login.php`, `auth/user_status.php` | GET | Current session user |
| `fetch_contacts.php` | GET | Contacts with unread counts, optional `search` |
| `fetch_messages.php` | POST | Conversation with user `id` (marks it read) |
| `send_message.php` | POST | Send `content` to `receiver_id` |
| `edit_message.php` | POST | Change your message `message_id` to `new_message` |
| `delete_message.php` | POST | Delete message `message_id` from your conversation |
| `clear_messages.php` | POST | Delete the whole conversation with `receiver_id` |
| `change_user_status.php` | POST | `block` / `unblock` user `user_id` |
| `check_user_status.php` | GET | Has `receiver_id` blocked you? |
| `fetch_profile.php` | GET / POST | Read or update your profile (name, avatar, password) |

## 🗂 Project Structure

```
php-social-messenger/
├── index.php                 # Contacts page: live search, unread badges, edit-profile modal, logout
├── chat.php                  # Conversation page: messages, message/chat menus, block banner
├── config.php                # DB settings + Database class (prepared-statement helpers, password hashing)
├── database.sql              # Schema (users, messages, block_users) and demo data
├── login/index.php           # Login form
├── signup/index.php          # Sign-up form with live availability checks
├── logout/index.php          # Ends the session and redirects to login
├── api/
│   ├── doc.php               # Browsable API documentation
│   ├── auth/                 # login, signup, logout, check_availability, check_login, user_status
│   └── *.php                 # contacts, messages, block status and profile endpoints
├── src/
│   ├── css/                  # style.css, login_signup.css, profile-modal.css, sweetalert2.css
│   ├── js/                   # jquery.min.js, sweetalert2.js (used by login and sign-up)
│   └── images/profile-picture/   # Uploaded avatars + default.png
├── screenshots/              # Images used in this README
├── favicon.ico
└── LICENSE
```

## 🛠 Tech Stack

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![jQuery](https://img.shields.io/badge/jQuery-0769AD?style=for-the-badge&logo=jquery&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![Font Awesome](https://img.shields.io/badge/Font_Awesome-528DD7?style=for-the-badge&logo=fontawesome&logoColor=white)
![SweetAlert2](https://img.shields.io/badge/SweetAlert2-7066E0?style=for-the-badge)

## 🤝 Contributing

Contributions are welcome! Some ideas:

- real-time delivery with WebSockets or Server-Sent Events instead of 1-second polling;
- "typing…" and online / last-seen indicators;
- image and file attachments (the paperclip button is still a placeholder);
- group chats;
- CSRF tokens and login rate limiting;
- read receipts (✓✓) in the conversation view.

1. Fork the repository.
2. Create a branch: `git checkout -b feature/my-idea`.
3. Commit your changes: `git commit -m "Add my idea"`.
4. Push the branch and open a pull request.

## 📄 License

This project is open-source and available under the [MIT License](./LICENSE).

## 📬 Connect with Me

💬 I love meeting new people and discussing tech, business, and creative ideas. Let's connect! You can reach me on these platforms:

<div align="center">

[![Website](https://img.shields.io/badge/Website-4285F4?style=for-the-badge&logo=googlechrome&logoColor=white)](https://iqbolshoh.uz)
[![Gmail](https://img.shields.io/badge/Gmail-EA4335?style=for-the-badge&logo=gmail&logoColor=white)](mailto:iilhomjonov777@gmail.com)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/iqbolshoh)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://linkedin.com/in/iqbolshoh)
[![Telegram](https://img.shields.io/badge/Telegram-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/+998997799333)
[![WhatsApp](https://img.shields.io/badge/WhatsApp-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)](https://wa.me/998997799333)
[![Instagram](https://img.shields.io/badge/Instagram-E4405F?style=for-the-badge&logo=instagram&logoColor=white)](https://instagram.com/iqbolshoh.dev)
[![X](https://img.shields.io/badge/X-000000?style=for-the-badge&logo=x&logoColor=white)](https://x.com/iqbolshoh_dev)
[![YouTube](https://img.shields.io/badge/YouTube-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/@iqbolshoh_dev)

</div>
