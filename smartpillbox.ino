#include <WiFi.h>
#include <HTTPClient.h>
#include <Wire.h>
#include "RTClib.h"
#include <ESP32Servo.h>
#include "HX711.h"

const char* ssid = "YOUR_WIFI";
const char* password = "YOUR_PASSWORD";

const char* timeURL = "http://192.168.110.242/smart_pillbox/get_time.php";
const int compartmentNo = 1;   // change this if your medicine is in another compartment

const int servoPin = 5;
const int buzzerPin = 4;
const int ledPin = 2;

#define DOUT 32
#define CLK 33

RTC_DS3231 rtc;
Servo myServo;
HX711 scale;

String webTime = "";

// Alarm variables
int alarmHour = 0;
int alarmMinute = 0;
int alarmSecond = 0;
bool triggered = false;

// Load cell variables
long baseWeight = 0;
bool medicineTaken = false;
bool baselineCaptured = false;

long removalThreshold = 60;

long getAverageReading(int n = 15) {
  long sum = 0;
  for (int i = 0; i < n; i++) {
    sum += scale.read();
    delay(30);
  }
  return sum / n;
}

// Fetch only alarm time from web
void fetchAlarmTimeFromWeb() {
  if (WiFi.status() == WL_CONNECTED) {
    HTTPClient http;
    http.begin(timeURL);

    int httpResponseCode = http.GET();

    Serial.print("HTTP Response Code (time): ");
    Serial.println(httpResponseCode);

    if (httpResponseCode > 0) {
      webTime = http.getString();
      webTime.trim();

      Serial.print("Payload = '");
      Serial.print(webTime);
      Serial.println("'");

      if (webTime.length() >= 8) {
        alarmHour = webTime.substring(0, 2).toInt();
        alarmMinute = webTime.substring(3, 5).toInt();
        alarmSecond = webTime.substring(6, 8).toInt();

        Serial.print("Alarm Time Set: ");
        Serial.print(alarmHour);
        Serial.print(":");
        Serial.print(alarmMinute);
        Serial.print(":");
        Serial.println(alarmSecond);
      } else {
        Serial.println("Invalid time format from web");
      }
    } else {
      Serial.println("GET failed");
    }

    http.end();
  } else {
    Serial.println("WiFi not connected");
  }
}

// Update webpage/database status as Taken using compartment number
void updateStatusTaken() {
  if (WiFi.status() == WL_CONNECTED) {
    HTTPClient http;

    String statusURL = "http://192.168.110.242/smart_pillbox/update_status.php?compartment=" + String(compartmentNo);

    Serial.print("Calling status URL: ");
    Serial.println(statusURL);

    http.begin(statusURL);

    int httpResponseCode = http.GET();

    Serial.print("HTTP Response Code (status): ");
    Serial.println(httpResponseCode);

    if (httpResponseCode > 0) {
      String response = http.getString();
      response.trim();

      Serial.print("Server Response: ");
      Serial.println(response);
    } else {
      Serial.println("Failed to update status");
    }

    http.end();
  } else {
    Serial.println("WiFi not connected");
  }
}

void setup() {
  Serial.begin(115200);

  pinMode(buzzerPin, OUTPUT);
  pinMode(ledPin, OUTPUT);
  pinMode(servoPin, OUTPUT);

  digitalWrite(buzzerPin, LOW);
  digitalWrite(ledPin, LOW);
  digitalWrite(servoPin, LOW);   // keep servo signal low at startup

  WiFi.begin(ssid, password);
  Serial.println("Connecting to WiFi...");

  while (WiFi.status() != WL_CONNECTED) {
    delay(1000);
    Serial.println("Connecting...");
  }

  Serial.println("WiFi Connected!");
  Serial.print("ESP32 IP: ");
  Serial.println(WiFi.localIP());

  Wire.begin(21, 22);
  if (!rtc.begin()) {
    Serial.println("RTC not found");
    while (1);
  }

  // Set RTC to current compile/upload time
  rtc.adjust(DateTime(F(__DATE__), F(__TIME__)));
  Serial.println("RTC set to compile/upload time");

  scale.begin(DOUT, CLK);

  delay(1000);

  fetchAlarmTimeFromWeb();
}

void loop() {
  DateTime now = rtc.now();

  Serial.print("RTC Time: ");
  Serial.print(now.hour());
  Serial.print(":");
  Serial.print(now.minute());
  Serial.print(":");
  Serial.println(now.second());

  Serial.print("Alarm Time: ");
  Serial.print(alarmHour);
  Serial.print(":");
  Serial.print(alarmMinute);
  Serial.print(":");
  Serial.println(alarmSecond);

  if (now.hour() == alarmHour &&
      now.minute() == alarmMinute &&
      !triggered) {

    Serial.println("Medicine Time! Trigger Action");

    triggered = true;
    medicineTaken = false;
    baselineCaptured = false;

    // Attach servo only when needed
    myServo.attach(servoPin);
    delay(300);
    myServo.write(90);
    delay(2000);

    if (scale.is_ready()) {
      baseWeight = getAverageReading();
      baselineCaptured = true;

      Serial.print("Baseline captured: ");
      Serial.println(baseWeight);
    } else {
      Serial.println("HX711 not ready for baseline capture");
    }

    while (!medicineTaken) {
      digitalWrite(buzzerPin, HIGH);
      digitalWrite(ledPin, HIGH);
      delay(500);

      digitalWrite(buzzerPin, LOW);
      digitalWrite(ledPin, LOW);
      delay(500);

      if (scale.is_ready() && baselineCaptured) {
        long reading = getAverageReading();
        long diff = reading - baseWeight;

        Serial.print("Reading: ");
        Serial.print(reading);
        Serial.print(" | Diff: ");
        Serial.println(diff);

        if (diff > removalThreshold) {
          Serial.println("MEDICINE REMOVED CONFIRMED");
          medicineTaken = true;

          // Update web page/database
          updateStatusTaken();
        } else {
          Serial.println("Medicine/Object still present");
        }
      } else {
        Serial.println("HX711 not ready");
      }
    }

    digitalWrite(buzzerPin, LOW);
    digitalWrite(ledPin, LOW);

    // Close servo and detach
    myServo.write(0);
    delay(1000);
    myServo.detach();
    pinMode(servoPin, OUTPUT);
    digitalWrite(servoPin, LOW);

    Serial.println("Servo closed. Alert stopped.");
  }

  if (now.minute() != alarmMinute) {
    triggered = false;
  }

  delay(1000);
}