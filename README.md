# Vitto - AI-Native Digital Credit Infrastructure

Vitto is an enterprise-grade lending platform designed specifically for Banks, NBFCs, and MFIs. Unlike traditional systems that retrofit AI onto legacy architectures, Vitto is built from the ground up as a unified, AI-first infrastructure where intelligence is embedded at every layer of the lending lifecycle.

## 🚀 Key Offerings

- **AI-First Risk Engine**: PD prediction, EMI bounce probability, early warning signals, and fraud intelligence embedded directly into underwriting workflows.
- **Full Lending Lifecycle Automation**: A unified stack covering customer acquisition, underwriting, disbursement, servicing, collections, and reporting.
- **Collection Intelligence**: Predictive propensity-to-pay models and prioritized recovery queues to optimize recovery strategies proactively.
- **Modular API Infrastructure**: Flexible integration options allow institutions to adopt the full stack or integrate specific layers into their existing systems.

## 📂 Project Structure

The codebase is structured to provide a clean separation between core platform modules and shared resources:

```text
vitto_website/
├── assets/             # Frontend assets (CSS, JS, Images)
├── docs/               # Detailed feature documentation
├── includes/           # Shared PHP components (header, footer)
├── index.php           # Landing Page
├── about.php           # Company Overview
├── ai-platform.php     # AI Platform details
├── agentic-ai.php      # Agentic AI capabilities
├── lifecycle.php       # Automation details
├── collections.php     # Collection module
├── api.php             # API Infrastructure
├── contact.php         # Inquiry & Demo
└── signup.php          # Institutional signup
```

## 📚 Documentation

Detailed feature and platform documentation can be found in the `docs/` directory:
- [Platform Overview](docs/platform-overview.md) — Comprehensive guide to Vitto's mission, offerings, and advantages.
- [Agentic AI](docs/agentic-ai.md) — Overview of domain-trained intelligence and agent roles.

## 🛠 Technology Stack

- **Backend**: PHP
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Deployment**: Docker, Docker Compose

## 🏁 Getting Started

### Prerequisites
- PHP 8.0+ (for local development)
- Docker & Docker Compose (for containerized deployment)

### Running with Docker
1. Clone the repository to your local machine.
2. Run the following command in the project root:
   ```bash
   docker-compose up -d
   ```
3. Access the website at `http://localhost:8080`.

### Local Development
If you have PHP installed locally, you can start a development server:
```bash
php -S localhost:8000
```
Then navigate to `http://localhost:8000` in your browser.

---
© 2026 Vitto Enterprise. All rights reserved.
