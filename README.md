# AuditLogger

Librería PHP para insertar logs en la base de datos `audit_db` usando batch y cron.

## Instalación via Composer

```bash
composer require tuusuario/auditloggerapi

# Audit Logger

![PHP](https://img.shields.io/badge/php-%3E%3D8.0-blue)
![License](https://img.shields.io/badge/license-MIT-green)
![Version](https://img.shields.io/github/v/release/tuusuario/audit-logger)

Lightweight **PHP Audit Logging library** designed for high-performance logging using MySQL queues.

Perfect for microservices, SaaS platforms, and audit trails.

## Features

- Queue based logging
- Batch insert for high performance
- MySQL compatible
- Works on shared hosting / cPanel
- No Redis required
- Composer installable
- Auto flush at request shutdown

---

# Installation

```bash
composer require tuusuario/audit-loggerapi