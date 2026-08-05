# Nexus Academy — Enterprise Multi-Tenant School ERP

[![Developer](https://img.shields.io/badge/Developer-Hsini%20Mohamed-green.svg)](https://hsini.dev)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)
[![Live](https://img.shields.io/badge/Live-sms.hsini.dev-blue.svg)](https://sms.hsini.dev)

> **Live URL**: [https://sms.hsini.dev](https://sms.hsini.dev)
> **Repository**: [https://github.com/hsinidev/Nexus-Academy-School-ERP](https://github.com/hsinidev/Nexus-Academy-School-ERP)

---

## Description

Nexus Academy is a comprehensive enterprise-grade Multi-Tenant Educational ERP platform designed for schools and academies in Morocco and beyond. It features GDPR/FERPA/CNDP compliance, database-per-tenant isolation, an AI-powered timetable generator, IoT RFID attendance, double-entry billing, and Massar integration.

---

## Key Features

- Database-per-tenant isolation with automated K8s Job provisioning (DB creation, migrations, SSL cert generation)
- IoT RFID/NFC hardware integration with MQTT Broker for real-time attendance tracking
- AI-powered timetable generator using Genetic Optimization Algorithm (Go microservice via gRPC)
- Double-entry GAAP-compliant billing ledger with Stripe, PayPal & CMI Morocco payment gateway integration
- Bi-directional Massar (Moroccan Ministry of Education) synchronization engine with circuit breaker pattern
- Real-time grade computation engine with PDF report card generation via headless Chrome cluster
- Hybrid RBAC + ABAC authorization with Laravel Passport OAuth2 and MFA enforcement
- ELK Stack logging with OpenTelemetry APM distributed tracing

---

## Tech Stack

- **Laravel 12 (PHP 8.4)**
- **PostgreSQL 17 + Citus**
- **Redis Enterprise**
- **Meilisearch**
- **Apache Kafka**
- **TailwindCSS v4**
- **Alpine.js**
- **Livewire v3**
- **Kubernetes (EKS/GKE)**
- **Prometheus + Grafana**

---

## Developer

| Field | Info |
|---|---|
| **Name** | Hsini Mohamed |
| **Website** | [https://hsini.dev](https://hsini.dev) |
| **Email** | [contact@hsini.dev](mailto:contact@hsini.dev) |
| **GitHub** | [https://github.com/hsinidev](https://github.com/hsinidev) |

---

## License

This project is licensed under the **MIT License**.
