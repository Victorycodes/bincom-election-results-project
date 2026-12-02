# Bincom Election Results Management System

A web-based Election Results Management System developed using PHP and MySQL as part of the Bincom Dev Center Tech Internship/Industrial Attachment assessment.

## Project Overview

The application provides a simple platform for viewing polling unit election results, calculating total votes by Local Government Area (LGA), and entering new polling unit results.

## Features

### 1. View Individual Polling Unit Results
- Search for an individual polling unit.
- Display announced results for each political party.
- Display the polling unit's Local Government Area (LGA).

### 2. View Total Results by LGA
- Select an LGA from a dropdown menu.
- Calculate the total votes recorded for each political party across polling units in the selected LGA.

### 3. Enter New Polling Unit Results
- Select a polling unit.
- Enter scores for different political parties.
- Save submitted results to the MySQL database.

## Technologies Used

- **PHP** – Server-side programming.
- **MySQL** – Database management.
- **HTML** – Web page structure.
- **CSS** – Styling and responsive layout.
- **XAMPP** – Local development environment.
- **InfinityFree** – Online hosting.

## Database

The application uses the `bincomphptest` database, which contains tables including:

- `polling_unit`
- `announced_pu_results`
- `lga`
- `party`

## Installation and Setup

1. Install XAMPP.
2. Copy the project folder into the `htdocs` directory.
3. Import the provided Bincom database into phpMyAdmin.
4. Configure your database connection in `db.php`.
5. Start Apache and MySQL from the XAMPP Control Panel.
6. Open the project in your browser:

   `http://localhost/bincom_project/`

## Live Project

[View Live Election Results Management System](https://victoryejimofor.42web.io/)

## Developer

Developed as part of the Bincom Dev Center PHP/MySQL Trainee Developer recruitment assessment.
