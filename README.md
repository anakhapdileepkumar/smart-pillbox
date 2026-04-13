# 💊 Smart Medicine Reminder and Pillbox System Using ESP32, Web App and Load Cells

## 🎥 Demo Video

[![Watch Demo](https://img.youtube.com/vi/D-QWhhWcBqQ/0.jpg)](https://youtube.com/shorts/D-QWhhWcBqQ)

---

## 📌 Overview

The Smart Medicine Reminder and Automatic Pillbox System is an IoT-based solution designed to assist users in taking their medication on time. The system integrates an ESP32 microcontroller with a web application to provide real-time monitoring and alerts

---

## 🚀 Features

* ⏰ Time-based medicine reminders using RTC (DS3231)
* 🌐 Web-based scheduling of medicines (PHP & MySQL)
* 🔔 Buzzer and LED alerts until medicine is taken
* 🤖 Automatic pillbox opening using servo motor
* ⚖️ Medicine intake detection using Load Cell (HX711)
* 📊 Real-time status update (Taken/Pending) on web dashboard

---

## 🛠️ Technologies Used

### 💻 Software

* Arduino IDE (ESP32 programming)
* HTML, CSS, PHP
* MySQL Database

### 🔌 Hardware

* ESP32 Microcontroller
* RTC DS3231
* Servo Motor
* Load Cell + HX711 Module
* Buzzer & LED

---

## ⚙️ Working Principle

1. User sets medicine schedule through the web application.
2. ESP32 fetches the scheduled time from the server using HTTP.
3. RTC keeps track of real-time.
4. At the scheduled time:

   * Buzzer and LED start alerting.
   * Servo motor opens the pillbox.
5. Load cell detects whether the medicine is taken.
6. Once detected:

   * Alert stops
   * Servo closes
   * Status updates to "Taken" in database

---

## 🔌 Hardware Connections

| Component  | ESP32 Pin |
| ---------- | --------- |
| RTC SDA    | GPIO 21   |
| RTC SCL    | GPIO 22   |
| Servo      | GPIO 5    |
| Buzzer     | GPIO 4    |
| LED        | GPIO 2    |
| HX711 DOUT | GPIO 32   |
| HX711 CLK  | GPIO 33   |

---

## 🔐 Note

Sensitive information such as WiFi credentials has been removed for security purposes.

---

## 🎯 Future Improvements

* Mobile app integration
* Multiple user support
* Notification via SMS/Email
* Cloud-based database

---

## 🙌 Acknowledgement

This project was developed as part of an academic mini project to explore IoT-based healthcare solutions.

---

## 👥 Team Members
This project was developed as a group project by:

- Anakha P Dileepkumar
- Amritha A K
- Amritha Sanil
- Thrishna G
