TITLU PROIECT: Landing Practica (PHP + MySQL + Tailwind)
AUTOR: Rusu Cătălin

-----------------------------------------------------------
DESCRIERE:
Acesta este un proiect Full Stack de tip Landing Page.
Vizitatorii pot trimite mesaje printr-un formular de contact, datele fiind salvate în MySQL.
Administratorul poate vizualiza mesajele într-un panou de control protejat prin parolă.

-----------------------------------------------------------
TEHNOLOGII:
- Frontend: HTML5, TailwindCSS (CDN)
- Backend: PHP (Sesiuni, MySQLi)
- Database: MySQL (XAMPP)

-----------------------------------------------------------
DATE DE ACCES (PENTRU ADMIN):
Accesul se face direct prin URL, iar pagina necesită autentificare.

URL Admin: http://localhost/landing-practica/admin.php
Parola:    admin123

-----------------------------------------------------------
INSTALARE (Pas cu Pas):

1. Copiați folderul "landing-practica" în directorul "htdocs" al XAMPP.
2. Porniți modulele Apache și MySQL din XAMPP Control Panel.
3. Deschideți browserul la adresa: http://localhost/phpmyadmin
4. Creați o bază de date nouă cu numele: landing_practica
5. Selectați baza de date creată.
6. Mergeți la tab-ul "Import" din meniul de sus.
7. Apăsați "Choose File" și selectați fișierul "landing_practica.sql" din folderul acestui proiect.
8. Apăsați butonul "Import" (sau Go) de jos.

GATA! Structura bazei de date a fost creată automat.

9. Accesați proiectul în browser: http://localhost/landing-practica/

-----------------------------------------------------------
STRUCTURA FIȘIERELOR:
- index.php  -> Pagina principală (Landing page + Formular).
- db.php     -> Fișierul de conectare la baza de date.
- send.php   -> Scriptul care preia datele din formular și le salvează în MySQL.
- admin.php  -> Panou de administrare securizat (Login/Logout).
- landing_practica.sql -> Fișierul de export al bazei de date.

-----------------------------------------------------------
CARACTERISTICI:
- Design complet responsive (Mobil/Tabletă/Desktop).
- Sistem de autentificare pentru Admin (bazat pe Sesiuni PHP).
- Protecție împotriva SQL Injection (mysqli real_escape_string) și XSS.
- Link-ul de Admin este ascuns vizitatorilor obișnuiți.