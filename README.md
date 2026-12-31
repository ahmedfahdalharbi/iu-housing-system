<div align="center">

# 🏠 IU Housing System · نظام الإسكان الجامعي

**A web system for managing student housing at the Islamic University of Madinah**
<br>Graduation project · B.Sc. Information Technology · 2025

![PHP](https://img.shields.io/badge/PHP-8-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL%20%2F%20MariaDB-4479A1?logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?logo=javascript&logoColor=black)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?logo=css3&logoColor=white)

</div>

---

## 📌 Overview

**IU Housing System** brings the student housing journey online: students register, book a room, pay, get an electronic contract and send maintenance requests or complaints, while the housing administration manages users, units and requests from one dashboard.

The system was **officially adopted by the Islamic University of Madinah**.

## ✨ Features

**Students**
- 🔐 Register and log in (passwords stored with `password_hash`)
- 🏢 View housing units and available rooms, then book a room
- ❌ Cancel a booking
- 💳 Payment page and an **electronic rental contract**
- 🛠️ Submit a **maintenance request** with a photo
- 📝 Submit a **complaint** with an attachment
- 🔄 Contract renewal / evacuation (clearance) with term-based pricing
- 📍 Housing priority based on the student's home region (distance from Madinah)
- 📡 Track maintenance and complaint requests by request number
- 💬 AI chatbot (Chatbase) that answers housing questions

**Administration**
- 👥 User management (add, edit, delete)
- 📊 Admin dashboard for bookings and unit status
- 📥 Monitor maintenance requests and complaints

## 🖼️ Screenshots

| Login | Home |
|---|---|
| ![Login](docs/screenshots/01-login.jpg) | ![Home](docs/screenshots/03-home.jpg) |
| **Services** | **Room booking** |
| ![Services](docs/screenshots/04-services.jpg) | ![Room booking](docs/screenshots/05-room-booking.jpg) |
| **Payment** | **Electronic contract** |
| ![Payment](docs/screenshots/06-payment.jpg) | ![Contract](docs/screenshots/07-e-contract.jpg) |
| **Maintenance request** | **Complaint** |
| ![Maintenance](docs/screenshots/08-maintenance-request.jpg) | ![Complaint](docs/screenshots/09-complaint.jpg) |
| **Contract renewal** | **Track requests** |
| ![Renewal](docs/screenshots/11-contract-renewal.jpg) | ![Track requests](docs/screenshots/13-track-requests.jpg) |
| **Admin: housing units** | **AI chatbot** |
| ![Admin units](docs/screenshots/14-admin-housing-units.jpg) | ![Chatbot](docs/screenshots/16-chatbot.jpg) |

More screenshots are in [`docs/screenshots`](docs/screenshots).

## 🧱 Tech Stack

| Layer | Technology |
|---|---|
| Front end | HTML5, CSS3, JavaScript |
| Back end | PHP 8 (sessions, role-based pages) |
| Database | MySQL / MariaDB |
| Local server | XAMPP / WAMP, phpMyAdmin |
| Chatbot | Chatbase (JavaScript embed) |
| Methodology | Agile (5 sprints) |

## 📁 Project Structure

```
iu-housing-system/
├── src/                  # Application (PHP pages, styles, images)
│   ├── config.php        # Database settings (one place)
│   ├── index.php         # Home page
│   ├── login.php / Register.php
│   ├── service1.php      # Housing units & booking
│   ├── service2.php      # Maintenance requests
│   ├── service3.php      # Complaints
│   ├── admin_dashboard.php / user_management.php / monitor_requests.php
│   └── uploads/          # Uploaded files (not tracked)
├── database/
│   └── schema.sql        # Database structure + sample data
└── docs/screenshots/     # Screenshots
```

## 🚀 Run It Locally

1. Install **XAMPP** (Apache + MySQL).
2. Copy the `src` folder to `C:\xampp\htdocs\iu-housing` .
3. Open **phpMyAdmin**, create a database named `mywebsite`, then import `database/schema.sql`.
4. If your MySQL user is not `root` with an empty password, edit `src/config.php` (or set `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME` environment variables).
5. Open **http://localhost/iu-housing/** in your browser.

## 🛣️ Next Improvements

- Move every SQL query to prepared statements
- Add CSRF protection and stricter file-upload validation
- Merge duplicate pages and move shared code into includes
- Add screenshots and a short demo video

## 👥 Team

| Name | GitHub |
|---|---|
| Ahmed Fahad Al-Harbi | [@ahmedfahdalharbi](https://github.com/ahmedfahdalharbi) |
| Naif Ahmed Al-Sharif | [@naif-hawthan](https://github.com/naif-hawthan) |
| Mamdouh Salah Al-Badrani | |

**Supervisor:** Dr. Oussama Benrhouma · Information Technology Department, College of Computer, Islamic University of Madinah

---

<div align="center">

### نبذة بالعربي

نظام ويب لإدارة **السكن الجامعي** في الجامعة الإسلامية بالمدينة المنورة، وهو مشروع تخرج.
يسجّل الطالب ويحجز غرفته ويدفع ويستلم عقداً إلكترونياً، ويرفع طلبات الصيانة والشكاوى.
والإدارة تدير المستخدمين والوحدات والطلبات من لوحة تحكم وحدة.
**اعتمدت الجامعة النظام رسمياً.**

</div>
