const articlesList = document.getElementById('articlesList');
const searchInput = document.getElementById('searchInput');
const message = document.getElementById('message');


function displayArticles(articles) {
    articlesList.replaceChildren();

    if (articles.length === 0) {
        articlesList.textContent = 'Статей не знайдено.';
        return;
    }

    articles.forEach(article => {
        const articleElement = document.createElement('article');

        const title = document.createElement('h3');
        title.textContent = article.title;

        const content = document.createElement('p');
        content.textContent = article.content;

        const author = document.createElement('p');
        author.textContent = `Автор: ${article.author}`;

        const date = document.createElement('p');
        date.textContent = article.published_at
            ? `Дата публікації: ${article.published_at}`
            : 'Статтю ще не опубліковано';

        articleElement.append(title, content, author, date);
        articlesList.appendChild(articleElement);
    });
}


async function loadArticles(query = '') {
    try {
        message.textContent = 'Завантаження...';

        const response = await fetch(
            `api.php?resource=articles&q=${encodeURIComponent(query)}`
        );

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.error || 'Помилка отримання даних.');
        }

        if (!Array.isArray(result.data)) {
            throw new Error('Некоректний формат списку статей.');
        }

        displayArticles(result.data);
        message.textContent = '';

    } catch (error) {
        message.textContent = error.message;
        articlesList.replaceChildren();
        console.error(error);
    }
}


loadArticles();


searchInput.addEventListener('input', () => {
    loadArticles(searchInput.value.trim());
});


const articleForm = document.getElementById('articleForm');

// Обробляємо відправлення форми
articleForm.addEventListener('submit', async (event) => {
    event.preventDefault();

    const formData = {
        title: document.getElementById('title').value.trim(),
        content: document.getElementById('content').value.trim(),
        author: document.getElementById('author').value.trim()
    };

    try {
        message.textContent = 'Додавання статті...';

        const response = await fetch('api.php?resource=articles', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(formData)
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
        throw new Error(result.error || 'Помилка додавання статті.');
        }

        message.textContent = 'Статтю успішно додано!';

        // Очищаємо форму після успішного додавання
        articleForm.reset();

        // Оновлюємо список статей без перезавантаження сторінки
        await loadArticles(searchInput.value.trim());

    } catch (error) {
        message.textContent = error.message;
        console.error(error);
    }
});