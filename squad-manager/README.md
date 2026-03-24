# Squad Manager (XAMPP / PHP / MySQL)

A desktop-first football squad management system with:
- Main Team and Academy views
- Player create / edit / delete
- Player photos with drag & drop upload
- Promote / send to academy
- Player profile pages
- Bootstrap-based UI

## 1) Install
Copy this folder into:
`C:\xampp\htdocs\squad-manager`

## 2) Database
Create a MySQL database named `squad_manager`, then run:
`database/schema.sql`

## 3) Configure
Edit:
`includes/config.php`

If your project folder name is different, change:
`APP_BASE`

## 4) Open
`http://localhost/squad-manager/`

## Notes
- Place a fallback image at `assets/img/default-player.png`
- Uploaded player images go into `uploads/players/`
