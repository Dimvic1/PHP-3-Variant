<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Практична робота 5 </title>
    <script src="script.js" defer></script>
</head>
<body>
    <h1>Список статей</h1>

    <section>
        <h2>Пошук статей</h2>
        <input
            type="text"
            id="searchInput"
            placeholder="Введіть назву статті..."
        >
    </section>

    <section>
        <h2>Додавання статті</h2>

        <form id="articleForm">
            <div>
                <label for="title">Назва:</label>
                <input type="text" id="title" name="title" required>
            </div>

            <div>
                <label for="content">Зміст:</label>
                <textarea id="content" name="content" required></textarea>
            </div>

            <div>
                <label for="author">Автор:</label>
                <input type="text" id="author" name="author" required>
            </div>

            <button type="submit">Додати статтю</button>
        </form>
    </section>

    <p id="message"></p>

    <section>
        <h2>Результати</h2>
        <div id="articlesList"></div>
    </section>
</body>
</html>