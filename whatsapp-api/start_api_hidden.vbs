Set WshShell = CreateObject("WScript.Shell")
WshShell.Run "cmd /c cd /d C:\xampp\htdocs\Gym\whatsapp-api && node server.js", 0, False
