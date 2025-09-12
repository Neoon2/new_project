@echo off
cd /d "c:\xampp\htdocs\new_project"
C:\xampp\mysql\bin\mysql.exe -u root j4win_massage < j4win_massage.sql
echo Database import completed!
pause
