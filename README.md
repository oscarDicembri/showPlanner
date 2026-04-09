# 🎭 showPlanner Pro
> **High-Performance Live Show Control & Backstage Automation.**

[![Version](https://img.shields.io/badge/version-1.1.0-blue.svg)]()
[![Developer](https://img.shields.io/badge/Developed_by-Oscar-red.svg)]()
[![Platform](https://img.shields.io/badge/focus-Live_Events-orange.svg)]()

**showPlanner Pro** is a mission-critical web ecosystem developed to centralize technical production and cast management in live entertainment environments. 

Created by a Sound Engineer for the stage, this system replaces outdated paper setlists with a real-time, data-driven backbone.

---

## 💡 The Problem vs. The Solution

**The Problem:** Inconsistent communication between the booth and backstage, performers forgetting props, and the Sound Engineer (Oscar) having no visibility on cast readiness until the music starts.

**The Solution:** A centralized hub where the Artistic Director plans, the performers check their gear via Telegram, and the Engineer monitors everything from a single "God-view" screen.

---

## 🚀 Key Modules

### 📡 Technical Monitoring (`regia.php`)
The heart of the system for the Sound Engineer.
- **Real-time Status:** Cast members toggle their status. The booth sees instant color-coded updates (Red: Preparing / Green: Ready).
- **Asynchronous Updates:** Powered by `assets/js/regia.js` using Fetch API polling to ensure zero manual refreshes.

### 🤖 Telegram Dispatcher (`api/sendTelegram.php`)
- **Automated Briefing:** Sends personalized call-sheets to every performer.
- **Master Technical Copy:** Oscar receives a full-show breakdown automatically, including audio cues and notes, regardless of the cast's individual settings.

### 📱 Performer Interface (`animatore.php`)
- **Token-Based Access:** Secure, passwordless entry via unique links.
- **Interactive Checklists:** Linked directly to the `sp_props` database for inventory tracking.

---

## 🛠 Technical Breakdown

### **Backend Architecture**
- **Architecture:** Procedural PHP with PDO (PHP Data Objects) for secure, prepared SQL statements.
- **Database:** MySQL relational schema (Events ↔ Assignments ↔ Sketches ↔ Roles ↔ Props).
- **Automation:** Telegram Bot API integration via Webhooks and cURL.

### **Frontend & UI**
- **Modular JS:** Specialized scripts (`admin.js`, `regia.js`, `animatore.js`) for focused functionality.
- **Dark-Mode UI:** Designed with CSS custom variables to ensure visibility in low-light technical booths.

---

## 📂 Project Structure

```text
├── animatore.php           # Performer's Checklist Mobile UI
├── api/                    # RESTful Endpoints (Telegram, Status, DB)
├── assets/                 # Custom JS engines & Modern CSS
├── config/                 # Security & DB credentials
├── dashboard.php           # Main Show Management Hub
├── magazzino.php           # Inventory & Props Logic
├── nuovo_spettacolo.php    # Technical Scene Creator
├── regia.php               # Technical Director's Live Monitor
└── stampa_scaletta.php     # High-fidelity PDF Generation