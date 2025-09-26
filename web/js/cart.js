$(document).ready(function() {
    // Обработка добавления в корзину
    $('.add-to-cart-form').on('submit', function(e) {
        e.preventDefault();
        
        const form = $(this);
        const productId = form.find('input[name="productId"]').val();
        
        $.ajax({
            url: '/cart/add',
            method: 'POST',
            data: {productId: productId},
            success: function(response) {
                if (response.success) {
                    // Обновляем счетчик корзины в навигации
                    $('.navbar-nav .nav-link[href="/cart/index"]')
                        .text('Корзина (' + response.cartCount + ')');
                    
                    // Показываем уведомление
                    showAlert(response.message, 'success');
                } else {
                    showAlert(response.message, 'danger');
                }
            },
            error: function() {
                showAlert('Ошибка при добавлении в корзину', 'danger');
            }
        });
    });
});

function showAlert(message, type) {
    // Удаляем все существующие алерты
    const existingAlerts = document.querySelectorAll('.custom-alert');
    existingAlerts.forEach(alert => alert.remove());
    
    const alertId = 'alert-' + Date.now();
    const alertHtml = `
        <div id="${alertId}" class="alert alert-${type} alert-dismissible fade show custom-alert" role="alert">
            ${message}
            <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
        </div>
    `;
    
    // Добавляем в начало контейнера
    const container = document.querySelector('.container');
    container.insertAdjacentHTML('afterbegin', alertHtml);
    
    // Автоматическое удаление через 3 секунды
    setTimeout(() => {
        const alertElement = document.getElementById(alertId);
        if (alertElement) {
            alertElement.remove();
        }
    }, 3000);
}