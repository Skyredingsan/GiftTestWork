(function(){
    // Находим элементы
    var btn = document.getElementById('gift-spin');
    var resultBlock = document.getElementById('gift-result');
    var giftMessage = document.getElementById('gift-message');
    var emailForm = document.getElementById('gift-email-form');

    // Кнопка получить подарок
    btn.addEventListener('click', function(){
        btn.disabled = true;
        btn.textContent = 'Крутим...';

        // AJAX запрос к action=getProduct
        var url = window.location.pathname + '?plugin=giftforu&action=getProduct';
        // Если Webasyst размещён иначе, URL может отличаться — в шаблоне мы подключаем plugin_url для корректных путей.
        fetch(url, {
            credentials: 'same-origin'
        })
            .then(function(r){ return r.json(); })
            .then(function(json){
                btn.disabled = false;
                btn.textContent = 'Получить подарок';
                if (json.errors) {
                    alert(json.errors.error || JSON.stringify(json.errors));
                    return;
                }
                var product = json.response.product;
                // Заполняем карточку
                var nameEl = document.getElementById('gift-product-name');
                var priceEl = document.getElementById('gift-product-price');
                var imgEl = document.getElementById('gift-product-image');
                var linkEl = document.getElementById('gift-product-link');
                var hiddenId = emailForm.querySelector('input[name="product_id"]');

                if (nameEl) nameEl.textContent = product.name || '';
                if (priceEl) priceEl.textContent = product.price || '';
                if (imgEl) {
                    if (product.image) {
                        imgEl.src = product.image;
                        imgEl.style.display = '';
                    } else {
                        imgEl.style.display = 'none';
                    }
                }
                if (linkEl) linkEl.href = product.url || '#';
                if (hiddenId) hiddenId.value = product.id || '';

                resultBlock.style.display = '';
                giftMessage.style.display = 'none';
            })
            .catch(function(e){
                btn.disabled = false;
                btn.textContent = 'Получить подарок';
                alert('Ошибка запроса: ' + e);
            });
    });

    // Отправка email
    if (emailForm) {
        emailForm.addEventListener('submit', function(e){
            e.preventDefault();
            var fd = new FormData(emailForm);
            var url = window.location.pathname + '?plugin=giftforu&action=sendEmail';
            fetch(url, {
                method: 'POST',
                body: fd,
                credentials: 'same-origin'
            })
                .then(function(r){ return r.json(); })
                .then(function(json){
                    if (json.errors) {
                        giftMessage.style.display = '';
                        giftMessage.textContent = json.errors.email || json.errors.mail || JSON.stringify(json.errors);
                        return;
                    }
                    giftMessage.style.display = '';
                    giftMessage.textContent = 'Письмо отправлено — проверьте почту.';
                })
                .catch(function(e){
                    giftMessage.style.display = '';
                    giftMessage.textContent = 'Ошибка при отправке: ' + e;
                });
        });
    }
})();
