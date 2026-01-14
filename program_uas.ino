#include <Wire.h>
#include <HX711.h>
#include <RTClib.h>
#include <Adafruit_GFX.h>
#include <Adafruit_SSD1306.h>
#include <WiFi.h>
#include <PubSubClient.h>

/* ================= WIFI & MQTT ================= */
const char* ap_ssid = "SmartPill_AP";
const char* ap_password = "12345678";
const char* mqtt_server = "192.168.4.2";

WiFiClient espClient;
PubSubClient client(espClient);

/* ================= PIN ================= */
#define HX_DT 18
#define HX_SCK 19
#define BUZZER 5

/* ================= OLED ================= */
#define SCREEN_WIDTH 128
#define SCREEN_HEIGHT 64
#define OLED_ADDRESS 0x3D
Adafruit_SSD1306 display(SCREEN_WIDTH, SCREEN_HEIGHT, &Wire, -1);

/* ================= OBJECT ================= */
HX711 scale;
RTC_DS3231 rtc;

/* ================= SYSTEM ================= */
float calibrationFactor = -7050.0;
float baselineWeight = 0;
float currentWeight = 0;

/* ================= MEDICINE CONFIG ================= */
String medicineName = "Paracetamol";
int dosePerDay = 3;
int alarmHour[3]   = {6, 14, 22};
int alarmMinute[3] = {0, 0, 0};
float targetWeight = 120.0;
float tolerance    = 5.0;

/* ================= STATUS ================= */
bool medicineTaken[3] = {false, false, false};
int activeAlarmIndex = -1;
bool alarmActive = false;
unsigned long alarmStartTime = 0;

/* ================= SCREEN ================= */
enum ScreenMode { SCREEN_MAIN, SCREEN_ALARM };
ScreenMode screenMode = SCREEN_MAIN;
unsigned long screenTimer = 0;
unsigned long lastPublish = 0;

/* ================= SETUP ================= */
void setup() {
  Serial.begin(115200);
  pinMode(BUZZER, OUTPUT);
  digitalWrite(BUZZER, LOW);

  Wire.begin();

  if (!display.begin(SSD1306_SWITCHCAPVCC, OLED_ADDRESS)) {
    Serial.println("SSD1306 allocation failed");
    while(1);
  }
  display.clearDisplay();
  display.setTextSize(1);
  display.setTextColor(SSD1306_WHITE);

  scale.begin(HX_DT, HX_SCK);
  scale.set_scale(calibrationFactor);
  scale.tare();
  delay(500);
  baselineWeight = scale.get_units(20);

  if (!rtc.begin()) {
    Serial.println("RTC NOT FOUND!");
    while(1);
  }
  Serial.println("RTC OK");

  WiFi.softAP(ap_ssid, ap_password);

  client.setServer(mqtt_server, 1883);
  delay(500);
}

/* ================= LOOP ================= */
void loop() {
  if (!client.connected()) mqttReconnect();
  client.loop();

  DateTime now = rtc.now();
  currentWeight = scale.get_units(10);

  checkAlarm(now);
  updateScreen(now);

  if (millis() - lastPublish > 1000) {
    lastPublish = millis();
    publishObat(currentWeight, now);
  }

  delay(200);
}

/* ================= ALARM LOGIC ================= */
void checkAlarm(DateTime now) {
  if (!alarmActive) {
    for (int i = 0; i < dosePerDay; i++) {
      if (!medicineTaken[i]) {
        if (now.hour() == alarmHour[i] &&
            now.minute() == alarmMinute[i] &&
            now.second() == 0) {
          activeAlarmIndex = i;
          screenMode = SCREEN_ALARM;
          alarmStartTime = millis();
          digitalWrite(BUZZER, HIGH);
          alarmActive = true;
          Serial.println("ALARM STARTED!");
          return;
        }
      }
    }
  } else {
    if (millis() - alarmStartTime >= 5000) {
      digitalWrite(BUZZER, LOW);
      medicineTaken[activeAlarmIndex] = true;
      alarmActive = false;
      screenMode = SCREEN_MAIN;
      Serial.println("ALARM STOPPED!");
    }
  }
}

/* ================= PUBLISH MQTT ================= */
void publishObat(float berat, DateTime now) {
  if (!client.connected()) return;

  char msg[128];
  String payload = "{";
  payload += "\"obat_id\":1,";
  payload += "\"berat\":" + String(berat,1) + ",";
  payload += "\"status\":\"SENSOR\",";
  payload += "\"waktu\":\"" + String(now.unixtime()) + "\"";
  payload += "}";
  payload.toCharArray(msg, sizeof(msg));
  client.publish("smartpill/data", msg);
  Serial.print("MQTT Published: "); Serial.println(msg);
}

/* ================= MQTT RECONNECT ================= */
void mqttReconnect() {
  while (!client.connected()) {
    Serial.print("MQTT Connecting...");
    if (client.connect("ESP32_SmartPill")) {
      Serial.println("OK");
      client.publish("smartpill/test", "ESP32 Connected!");
    } else {
      Serial.print("Failed, rc=");
      Serial.print(client.state());
      Serial.println(" Retry in 2s");
      delay(2000);
    }
  }
}

/* ================= SCREEN HANDLER ================= */
void updateScreen(DateTime now) {
  display.clearDisplay();

  display.setCursor(0, 0);
  display.setTextSize(2);
  display.println("SMARTPILL");

  display.setTextSize(1);
  display.println("---------------------");

  display.setCursor(0, 25);
  display.print("Berat : ");
  display.print(currentWeight, 1);
  display.println(" g");

  display.setCursor(0, 40);
  display.print("Waktu : ");
  
  if (now.hour() < 10) display.print("0");
  display.print(now.hour());
  display.print(":");
  
  if (now.minute() < 10) display.print("0");
  display.print(now.minute());
  display.print(":");

  if (now.second() < 10) display.print("0");
  display.print(now.second());

  if (screenMode == SCREEN_ALARM) {
    display.setCursor(0, 55);
    display.print("! MINUM OBAT !");
  }

  display.display();

  if (screenMode == SCREEN_ALARM && millis() - alarmStartTime >= 1000 && !alarmActive) {
    screenMode = SCREEN_MAIN;
  }
}

/* ================= NEXT ALARM ================= */
int getNextAlarmIndex(DateTime now) {
  for (int i = 0; i < dosePerDay; i++) if (!medicineTaken[i]) return i;
  return 0;
}

int getRemainingMinutes(DateTime now, int alarmIndex) {
  int currentTotalMin = now.hour() * 60 + now.minute();
  int alarmTotalMin   = alarmHour[alarmIndex] * 60 + alarmMinute[alarmIndex];
  int diff = alarmTotalMin - currentTotalMin;
  if (diff < 0) diff += 24*60;
  return diff;
}