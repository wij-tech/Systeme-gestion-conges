# Digital Leave Management System

A web-based information system designed to digitalize and optimize employee leave management processes within an organization.

## Project Overview

The **Digital Leave Management System** aims to improve the efficiency, transparency, and reliability of administrative leave management through a centralized information system.

The application replaces manual leave management procedures with a structured digital workflow, enabling employees, division managers, and administrators to manage and monitor leave requests.

## Key Features

- **Employee Management:** Centralized employee records and organizational division management.
- **Leave Request Management:** Submission and tracking of different leave categories.
- **Hierarchical Approval Workflow:** Multi-level validation involving division managers and administrators.
- **Annual Leave Balance:** Automated calculation of annual entitlements, consumed days, and previous-year carryover.
- **Dashboard & Reporting:** Statistical indicators and graphical representations of leave activities.
- **Notifications:** Updates regarding requests and administrative decisions.
- **Document Management:** Medical certificate submission in PDF format.

## Approval Workflow

1. Employees submit leave requests.
2. Division managers review and process requests.
3. Administrators perform the required final validation.
4. Employees can track their requests and receive notifications.

The workflow adapts to the employee's organizational role.

## Technology Stack

| Category | Technologies |
|---|---|
| Backend | PHP |
| Database | MySQL / MariaDB |
| Database Access | PDO |
| Frontend | HTML5, CSS3, JavaScript |
| Data Visualization | Chart.js |
| Development Tools | Git, GitHub |

## System Architecture

The application is organized into several functional modules:

- `admin/` – Administrative management and dashboards.
- `employe/` – Employee services and leave requests.
- `config/` – Database connection, authentication, and business logic.
- `assets/` – CSS, JavaScript, and visual resources.
- `cron/` – Automated annual leave balance updates.

## Project Objectives

- Digitalize administrative business processes.
- Improve workflow efficiency and traceability.
- Reduce manual processing and administrative errors.
- Centralize employee and leave-related information.
- Provide decision-support indicators through dashboards.

## Installation

1. Clone the repository.
2. Configure a local PHP and MySQL/MariaDB environment.
3. Create a dedicated database.
4. Import the sanitized database schema.
5. Configure the database connection locally.
6. Launch the application using a local PHP server.

**Security:** Never use production employee records or credentials in a public repository. Use fictional demonstration data.

## Project Context

Developed as part of an academic project focused on Information Systems Management and Digital Transformation.

**Focus Areas:** Business Process Digitalization · Information Systems · Workflow Management · Data Management · Decision Support

---

*Academic project – 2026*
