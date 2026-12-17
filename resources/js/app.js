 document.addEventListener('DOMContentLoaded', function () {
    const novinkiBtn = document.getElementById('novinkiLink');

    if (!novinkiBtn) return;

    novinkiBtn.addEventListener('click', function (event) {
        // Отменяем стандартный переход по ссылке с перезагрузкой страницы
        event.preventDefault();
        
        const url = novinkiBtn.getAttribute('href');

        fetch(url)
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('Ошибка сети при загрузке страницы');
                }
                return response.text();
            })
            .then(function (htmlText) {
                // Преобразуем полученный текст в DOM-структуру
                const parser = new DOMParser();
                const doc = parser.parseFromString(htmlText, 'text/html');

                // Обновляем заголовок вкладки браузера (<title>)
                document.title = doc.title;

                // Проверяем наличие контейнера #app-content
                const newContent = doc.getElementById('app-content');
                const currentContent = document.getElementById('app-content');

                if (newContent && currentContent) {
                    currentContent.innerHTML = newContent.innerHTML;
                } else {
                    // Если контейнера нет, заменяем содержимое всего <body> (включая шапку)
                    document.body.innerHTML = doc.body.innerHTML;
                }

                // Меняем URL в адресной строке браузера без перезагрузки
                window.history.pushState({}, '', url);
            })
            .catch(function (error) {
                console.error('Ошибка при переходе без перезагрузки:', error);
                // Резервный обычный переход, если что-то пошло не так
                window.location.href = url;
            });
    });
});
