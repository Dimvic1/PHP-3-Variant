Отримання списку статей
Метод: GET
URL: api.php?resource=articles
Успішна відповідь: 200 OK
Повертає список усіх статей.

Отримання однієї статті
Метод: GET
URL: api.php?resource=articles&id=1
Успішна відповідь: 200 OK
Якщо статтю не знайдено: 404 Not Found

Створення статті
Метод: POST
URL: api.php?resource=articles
Формат тіла запиту: JSON
Обов'язкові поля:
title — заголовок;
content — текст статті;
author — автор.
Успішна відповідь: 201 Created.
Якщо обов'язкові поля відсутні: 400 Bad Request.

Публікація статті
Метод: POST
URL: api.php?resource=articles&action=publish&id=1
Під час публікації поле published_at встановлюється в поточну дату й час.
Успішна відповідь: 200 OK
Якщо статтю не знайдено: 404 Not Found
Якщо параметр id некоректний: 400 Bad Request

Формат відповідей
Успішна відповідь:
{"success": true, "data": ...}
Відповідь із помилкою:
{"success": false, "error": "Опис помилки"}