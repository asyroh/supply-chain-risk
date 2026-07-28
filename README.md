# 🌍 Global Supply Chain Risk Intelligence Platform

A web-based application developed using **Laravel 12** to monitor, analyze, and visualize global supply chain risks through integrated country information, weather conditions, currency exchange rates, international news, seaport data, and risk analysis.

This project was developed as the **Final Examination (UAS)** project for the **Web Programming** course.

---

# 📖 Overview

Global supply chains are increasingly affected by various external factors such as weather conditions, economic changes, currency fluctuations, logistics disruptions, and international events. This application provides a centralized platform to monitor these factors and assist users in identifying potential risks across multiple countries.

The system combines data visualization, interactive maps, comparative analysis, and monitoring features into a modern web application.

---

# ✨ Features

## 📊 Dashboard

- Overview of supply chain information
- Summary statistics
- Quick access to all modules

## 🌎 Countries

- List of countries
- Detailed country information
- Geographic information
- Economic indicators
- Risk overview

## 🌦 Weather Monitoring

- Temperature
- Rainfall
- Wind speed
- Weather status

## 💱 Currency Monitoring

- Exchange rate information
- Currency comparison
- Latest exchange data

## 📰 Global News

- International news by country
- News source information
- Publication date

## ⚠ Risk Analysis

- Risk score calculation
- Risk level classification
- AI-based recommendation
- Risk visualization

## 🚢 Port Monitoring

- Interactive map
- Port locations
- Port status
- Google Maps integration

## 📈 Country Comparison

- Compare multiple countries
- Comparative charts
- Economic and risk comparison

## ⭐ Favorite Countries

- Save favorite countries
- Quick access management

---

# 🛠 Technology Stack

### Backend

- Laravel 12
- PHP 8.2+
- MySQL

### Frontend

- Bootstrap 5
- Blade Template Engine
- JavaScript

### Libraries

- Leaflet.js
- Chart.js
- Bootstrap Icons

---

# 🗄 Database

Main database tables:

- countries
- weather_logs
- exchange_rates
- news
- ports
- risk_scores
- favorites

---

# 📂 Project Structure

```
app/
bootstrap/
config/
database/
public/
resources/
routes/
storage/
```

---

# ⚙ Installation

Clone the repository

```bash
git clone https://github.com/asyroh/supply-chain-risk.git
```

Move to the project directory

```bash
cd supply-chain-risk
```

Install dependencies

```bash
composer install
npm install
```

Copy environment file

```bash
cp .env.example .env
```

Generate application key

```bash
php artisan key:generate
```

Configure database connection inside the `.env` file.

Run database migration

```bash
php artisan migrate
```

Create storage link

```bash
php artisan storage:link
```

Run the application

```bash
php artisan serve
```

---

# 🌐 Data Sources

This application integrates data from several external sources, including:

- REST Countries API
- Weather Data API
- Exchange Rate API
- GNews API

> Some modules may use locally stored datasets for demonstration purposes.

---

# 🎯 Project Objectives

- Monitor supply chain conditions across multiple countries.
- Visualize important indicators affecting logistics and international trade.
- Support decision making through integrated risk analysis.
- Provide an interactive and user-friendly monitoring platform.

---

# 👨‍💻 Author

**Asyroh Karangbaru**

Final Examination (UAS)

Web Programming Course

Universitas Bina Sarana Informatika

---

# 📄 License

This project was developed for educational purposes as part of the Final Examination (UAS) and is not intended for commercial use.
